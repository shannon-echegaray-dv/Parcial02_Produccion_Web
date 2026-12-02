<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RolUsuario;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Busqueda;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $search = Busqueda::texto($request->query('buscar'));
        $pattern = Busqueda::patron($search);
        $role = $request->query('rol');
        $selectedRole = is_string($role) ? RolUsuario::tryFrom($role) : null;
        $status = $request->query('estado');
        $selectedStatus = in_array($status, ['activos', 'inactivos'], true) ? $status : '';

        $users = User::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($fields) => $fields
                ->whereRaw("LOWER(name) LIKE LOWER(?) ESCAPE '!'", [$pattern])
                ->orWhereRaw("LOWER(email) LIKE LOWER(?) ESCAPE '!'", [$pattern])))
            ->when($selectedRole, fn ($query) => $query->where('rol', $selectedRole->value))
            ->when($selectedStatus !== '', fn ($query) => $query->where('activo', $selectedStatus === 'activos'))
            ->orderBy('name')->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.users', compact('users', 'search', 'selectedRole', 'selectedStatus') + [
            'roles' => RolUsuario::cases(),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(string $id): View
    {
        return $this->form(User::findOrFail($id));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guardar($request, new User);

        return to_route('admin.usuarios.index')->with('success', 'Usuario creado.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $this->guardar($request, User::findOrFail($id));

        return to_route('admin.usuarios.index')->with('success', 'Usuario actualizado.');
    }

    public function estado(Request $request, string $id): RedirectResponse
    {
        $usuario = User::findOrFail($id);
        $request->validate(['estado' => ['required', 'boolean']]);
        $activo = $request->boolean('estado');
        $this->aplicarCambios($usuario, $request->user(), ['activo' => $activo]);

        return back()->with('success', $activo ? 'Usuario activado.' : 'Usuario inactivado.');
    }

    private function guardar(Request $request, User $usuario): void
    {
        $request->merge(['email' => User::normalizarCorreo($request->input('email'))]);
        $correoUnico = Rule::unique(User::class);
        if ($usuario->exists) {
            $correoUnico->ignore($usuario);
        }

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', $correoUnico],
            'rol' => ['required', Rule::enum(RolUsuario::class)],
            'password' => [$usuario->exists ? 'nullable' : 'required', 'string', 'max:72', 'confirmed', Password::min(8)],
        ]);
        $cambios = ['name' => $datos['nombre'], 'email' => $datos['email'], 'rol' => RolUsuario::from($datos['rol'])];
        if (isset($datos['password'])) {
            $cambios['password'] = $datos['password'];
        }

        try {
            $this->aplicarCambios($usuario, $request->user(), $cambios);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Ya existe una cuenta con ese correo.']);
        }
    }

    private function aplicarCambios(User $usuario, User $administrador, array $cambios): void
    {
        DB::transaction(function () use ($usuario, $administrador, $cambios): void {
            $ids = $usuario->exists ? [$administrador->id, $usuario->id] : [$administrador->id];
            $cuentas = User::whereKey($ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $actual = $cuentas->get($administrador->id);
            abort_unless($actual?->puedeAdministrar(), 403);

            $cuenta = $usuario->exists ? ($cuentas->get($usuario->id) ?? abort(404)) : $usuario;
            if ($cuenta->is($actual) && ($cambios['rol'] ?? RolUsuario::Admin) !== RolUsuario::Admin) {
                throw ValidationException::withMessages(['rol' => 'Tu cuenta debe conservar el rol de administrador.']);
            }
            if ($cuenta->is($actual) && ($cambios['activo'] ?? true) === false) {
                throw ValidationException::withMessages(['estado' => 'Tu cuenta de administrador debe seguir activa.']);
            }
            $cuenta->forceFill($cambios)->save();
        }, 3);
    }

    private function form(?User $formUser): View
    {
        return view('admin.user-form', ['formUser' => $formUser, 'roles' => RolUsuario::cases()]);
    }
}
