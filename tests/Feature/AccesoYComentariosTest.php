<?php

namespace Tests\Feature;

use App\Models\Comentario;
use App\Models\Perfil;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccesoYComentariosTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_el_registro_publico_crea_un_usuario_normal_y_el_panel_exige_perfil_con_acceso(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('registro.store'), [
            'nombre' => 'Cliente nuevo',
            'email' => 'CLIENTE@ejemplo.test',
            'password' => 'una-clave-de-prueba',
            'password_confirmation' => 'una-clave-de-prueba',
            'perfil_id' => 1,
        ])->assertRedirect(route('home'));

        $usuario = User::where('email', 'cliente@ejemplo.test')->firstOrFail();
        $this->assertAuthenticatedAs($usuario);
        $this->assertNull($usuario->perfil_id);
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
        $administrador = $this->cuenta('administracion@ejemplo.test', true);
        $inactivo = $this->cuenta('inactivo@ejemplo.test', true);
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
        $admin = $this->cuenta('administracion@ejemplo.test', true);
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

    public function test_el_abm_de_perfiles_guarda_valida_y_protege_el_perfil_propio(): void
    {
        $admin = $this->cuenta('administracion@ejemplo.test', true);
        $this->actingAs($admin);
        $propio = $admin->perfil;

        $this->get(route('admin.perfiles.index'))->assertOk()->assertSee('Moderador')->assertSee('Nuevo perfil');
        $this->get(route('admin.perfiles.create'))->assertOk()->assertSee('name="secciones[]"', false);
        $this->get(route('admin.perfiles.edit', $propio))->assertOk()->assertSee('Administrador');
        $this->get(route('admin.perfiles.edit', 999))->assertNotFound();

        $this->post(route('admin.perfiles.store'), ['nombre' => 'Soporte', 'secciones' => ['products', 'products', 'comments']])
            ->assertRedirect(route('admin.perfiles.index'))->assertSessionHas('success', 'Perfil creado.');
        $soporte = Perfil::where('nombre', 'Soporte')->firstOrFail();
        $this->assertEqualsCanonicalizing(['products', 'comments'], $soporte->secciones->pluck('clave')->all());
        $this->assertTrue($soporte->activo);

        $this->put(route('admin.perfiles.update', $soporte), ['nombre' => 'Soporte', 'secciones' => ['brands']])->assertRedirect();
        $this->assertSame(['brands'], $soporte->refresh()->secciones->pluck('clave')->all());
        $this->assertDatabaseCount('perfil_seccion', Perfil::withCount('secciones')->get()->sum('secciones_count'));

        $this->from(route('admin.perfiles.create'))->post(route('admin.perfiles.store'), ['nombre' => 'Soporte', 'secciones' => ['inexistente']])
            ->assertSessionHasErrors(['nombre', 'secciones.0']);
        $this->post(route('admin.perfiles.store'), ['nombre' => '', 'secciones' => []])->assertSessionHasErrors('nombre');

        $this->from(route('admin.perfiles.edit', $propio))->put(route('admin.perfiles.update', $propio), ['nombre' => 'Administrador', 'secciones' => ['products']])
            ->assertSessionHasErrors('secciones');
        $this->from(route('admin.perfiles.index'))->put(route('admin.perfiles.estado', $propio), ['estado' => 0])
            ->assertSessionHasErrors('estado');
        $this->assertTrue($propio->refresh()->activo);

        $this->put(route('admin.perfiles.estado', $soporte), ['estado' => 0])->assertRedirect()->assertSessionHas('success', 'Perfil inactivado.');
        $this->assertFalse($soporte->refresh()->activo);
    }

    public function test_el_perfil_limita_las_secciones_del_panel_y_el_menu(): void
    {
        $moderador = $this->cuenta('moderador@ejemplo.test', false);
        $moderador->perfil_id = Perfil::where('nombre', 'Moderador')->value('id');
        $moderador->save();

        $this->actingAs($moderador)->get(route('admin.dashboard'))
            ->assertOk()->assertSee(route('admin.comentarios.index'), false)->assertDontSee(route('admin.productos.index'), false)
            ->assertDontSee(route('admin.usuarios.index'), false);
        $this->get(route('admin.comentarios.index'))->assertOk();
        $this->get(route('admin.productos.index'))->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error', 'Tu perfil no tiene acceso a esa sección.');
        $this->get(route('admin.perfiles.index'))->assertRedirect(route('admin.dashboard'));
        $this->post(route('admin.perfiles.store'), ['nombre' => 'Intruso'])->assertForbidden();
        $this->put(route('admin.marcas.estado', 1), ['estado' => 0])->assertForbidden();

        Perfil::where('nombre', 'Moderador')->update(['activo' => false]);
        $moderador->unsetRelation('perfil');
        $this->get(route('admin.comentarios.index'))->assertRedirect(route('home'));
    }

    public function test_el_administrador_asigna_perfiles_a_los_usuarios_y_conserva_el_propio(): void
    {
        $admin = $this->cuenta('administracion@ejemplo.test', true);
        $catalogo = Perfil::where('nombre', 'Catálogo')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.usuarios.store'), [
            'nombre' => 'Persona de catálogo',
            'email' => 'catalogo.persona@ejemplo.test',
            'perfil_id' => $catalogo->id,
            'password' => 'una-clave-de-prueba',
            'password_confirmation' => 'una-clave-de-prueba',
        ])->assertRedirect(route('admin.usuarios.index'));
        $auxiliar = User::where('email', 'catalogo.persona@ejemplo.test')->firstOrFail();
        $this->assertTrue($auxiliar->puedeAdministrar());
        $this->assertTrue($auxiliar->tieneSeccion('products'));
        $this->assertFalse($auxiliar->tieneSeccion('users'));
        $this->get(route('admin.usuarios.index', ['perfil' => $catalogo->id]))->assertOk()->assertSee('Persona de catálogo');

        $this->put(route('admin.usuarios.estado', $auxiliar), ['estado' => 0])->assertRedirect();
        $this->assertFalse($auxiliar->refresh()->puedeAdministrar());
        $this->from(route('admin.usuarios.index'))->put(route('admin.usuarios.estado', $admin), ['estado' => 0])
            ->assertRedirect(route('admin.usuarios.index'))->assertSessionHasErrors('estado');

        $edicion = route('admin.usuarios.edit', $admin);
        $this->from($edicion)->put(route('admin.usuarios.update', $admin), [
            'nombre' => $admin->name, 'email' => $admin->email, 'perfil_id' => '',
        ])->assertRedirect($edicion)->assertSessionHasErrors('perfil_id');
        $this->assertTrue($admin->refresh()->puedeAdministrar());

        $this->from($edicion)->put(route('admin.usuarios.update', $auxiliar), [
            'nombre' => 'Otra', 'email' => $auxiliar->email, 'perfil_id' => 999,
        ])->assertSessionHasErrors('perfil_id');
    }

    private function cuenta(string $correo, bool $admin = false, string $nombre = 'Cuenta de prueba'): User
    {
        $usuario = new User(['name' => $nombre, 'email' => $correo, 'password' => 'una-clave-de-prueba']);
        $usuario->perfil_id = $admin ? Perfil::administrador()->id : null;
        $usuario->save();

        return $usuario;
    }
}
