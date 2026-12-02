<?php

namespace Tests\Feature;

use App\Enums\RolUsuario;
use App\Models\Comentario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccesoYComentariosTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_el_registro_publico_crea_un_usuario_normal_y_el_panel_exige_rol_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('registro.store'), [
            'nombre' => 'Cliente nuevo',
            'email' => 'CLIENTE@ejemplo.test',
            'password' => 'una-clave-de-prueba',
            'password_confirmation' => 'una-clave-de-prueba',
            'rol' => 'admin',
        ])->assertRedirect(route('home'));

        $usuario = User::where('email', 'cliente@ejemplo.test')->firstOrFail();
        $this->assertAuthenticatedAs($usuario);
        $this->assertSame(RolUsuario::Usuario, $usuario->rol);
        $this->assertTrue(Hash::check('una-clave-de-prueba', $usuario->password));
        $this->assertNotSame('una-clave-de-prueba', $usuario->password);
        $mensaje = 'Tu cuenta no tiene acceso al panel de administración.';
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('home'))->assertSessionHas('error', $mensaje);
        $this->get(route('home'))
            ->assertOk()->assertSee('class="toast toast--error"', false)->assertSee($mensaje);

        $this->getJson(route('admin.dashboard'))->assertForbidden();
        $this->put(route('admin.comentarios.estado', 7), ['estado' => 1])->assertForbidden();
        $this->assertDatabaseHas('comentarios', ['id' => 7, 'aprobado' => false]);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_el_administrador_del_seeder_puede_ingresar_al_panel(): void
    {
        $this->post(route('login.store'), [
            'email' => \Database\Seeders\AdministradorSeeder::EMAIL,
            'password' => \Database\Seeders\AdministradorSeeder::PASSWORD,
        ])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();

        $this->seed(\Database\Seeders\AdministradorSeeder::class);
        $this->assertSame(1, User::where('email', \Database\Seeders\AdministradorSeeder::EMAIL)->count());
    }

    public function test_el_login_del_administrador_entra_al_panel_y_las_cuentas_inactivas_se_rechazan(): void
    {
        $administrador = $this->cuenta('administracion@ejemplo.test', RolUsuario::Admin);
        $inactivo = $this->cuenta('inactivo@ejemplo.test', RolUsuario::Admin);
        $inactivo->activo = false;
        $inactivo->save();

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $inactivo->email,
            'password' => 'una-clave-de-prueba',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $administrador->email,
            'password' => 'clave-incorrecta',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => strtoupper($administrador->email),
            'password' => 'una-clave-de-prueba',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($administrador);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Salir');
        $this->get(route('admin.perfiles.index'))->assertOk()->assertSee('Administrador');
    }

    public function test_el_comentario_publico_queda_pendiente_con_email_e_ip_y_la_moderacion_lo_publica(): void
    {
        $admin = $this->cuenta('administracion@ejemplo.test', RolUsuario::Admin);
        $detalle = route('productos.show', 1);
        $contenido = 'Comentario enviado sin iniciar sesión.';
        $this->get($detalle)->assertOk()->assertSee('name="email"', false)->assertDontSee('para comentar');

        $this->post(route('productos.comentarios.store', 1), [
            'email' => 'Persona@Ejemplo.test',
            'comentario' => $contenido,
            'calificacion' => 2,
            'aprobado' => true,
        ])->assertRedirect($detalle)->assertSessionHas('success', 'Tu comentario quedó pendiente de moderación.');

        $comentario = Comentario::where('comentario', $contenido)->firstOrFail();
        $this->assertSame('persona@ejemplo.test', $comentario->email);
        $this->assertSame(2, $comentario->ranking);
        $this->assertNotEmpty($comentario->ip);
        $this->assertFalse($comentario->aprobado);
        $this->get($detalle)->assertOk()->assertDontSee($contenido);

        $this->from($detalle)->post(route('productos.comentarios.store', 1), [
            'email' => 'no-es-un-email', 'comentario' => 'x', 'calificacion' => 9,
        ])->assertRedirect($detalle)->assertSessionHasErrors(['email', 'calificacion']);

        $this->actingAs($admin)->put(route('admin.comentarios.estado', $comentario), ['estado' => 1])
            ->assertRedirect();
        $this->get($detalle)->assertOk()->assertSee($contenido)->assertSee('pe***@ejemplo.test')
            ->assertDontSee('persona@ejemplo.test');
        $this->get(route('admin.comentarios.index'))->assertOk()->assertSee('persona@ejemplo.test');
    }

    public function test_el_abm_de_perfiles_es_simulado_y_valida_las_secciones(): void
    {
        $this->actingAs($this->cuenta('administracion@ejemplo.test', RolUsuario::Admin));

        $this->get(route('admin.perfiles.index'))->assertOk()->assertSee('Moderador')->assertSee('Nuevo perfil');
        $this->get(route('admin.perfiles.create'))->assertOk()->assertSee('name="secciones[]"', false);
        $this->get(route('admin.perfiles.edit', 3))->assertOk()->assertSee('Moderador');
        $this->get(route('admin.perfiles.edit', 99))->assertNotFound();

        $this->post(route('admin.perfiles.store'), ['nombre' => 'Nuevo', 'secciones' => ['products']])
            ->assertRedirect(route('admin.perfiles.index'))->assertSessionHas('success');
        $this->put(route('admin.perfiles.update', 3), ['nombre' => 'Moderador', 'secciones' => ['comments']])
            ->assertRedirect(route('admin.perfiles.index'))->assertSessionHas('success');
        $this->put(route('admin.perfiles.estado', 3), ['estado' => 0])->assertRedirect()->assertSessionHas('success');

        $this->from(route('admin.perfiles.create'))->post(route('admin.perfiles.store'), ['nombre' => '', 'secciones' => ['inexistente']])
            ->assertSessionHasErrors(['nombre', 'secciones.0']);
    }

    public function test_el_administrador_puede_gestionar_roles_y_conserva_su_propio_acceso(): void
    {
        $admin = $this->cuenta('administracion@ejemplo.test', RolUsuario::Admin);
        $this->actingAs($admin)->post(route('admin.usuarios.store'), [
            'nombre' => 'Administración auxiliar',
            'email' => 'auxiliar@ejemplo.test',
            'rol' => 'admin',
            'password' => 'una-clave-de-prueba',
            'password_confirmation' => 'una-clave-de-prueba',
        ])->assertRedirect(route('admin.usuarios.index'));
        $auxiliar = User::where('email', 'auxiliar@ejemplo.test')->firstOrFail();
        $this->assertTrue($auxiliar->puedeAdministrar());

        $this->put(route('admin.usuarios.estado', $auxiliar), ['estado' => 0])->assertRedirect();
        $this->assertFalse($auxiliar->refresh()->puedeAdministrar());
        $this->from(route('admin.usuarios.index'))->put(route('admin.usuarios.estado', $admin), ['estado' => 0])
            ->assertRedirect(route('admin.usuarios.index'))->assertSessionHasErrors('estado');

        $edicion = route('admin.usuarios.edit', $admin);
        $this->from($edicion)->put(route('admin.usuarios.update', $admin), [
            'nombre' => $admin->name, 'email' => $admin->email, 'rol' => 'usuario',
        ])->assertRedirect($edicion)->assertSessionHasErrors('rol');
        $this->assertTrue($admin->refresh()->puedeAdministrar());
    }

    private function cuenta(string $correo, RolUsuario $rol = RolUsuario::Usuario, string $nombre = 'Cuenta de prueba'): User
    {
        $usuario = new User(['name' => $nombre, 'email' => $correo, 'password' => 'una-clave-de-prueba']);
        $usuario->rol = $rol;
        $usuario->save();

        return $usuario;
    }
}
