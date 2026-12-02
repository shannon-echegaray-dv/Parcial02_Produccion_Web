<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Marca;
use App\Models\Perfil;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogoPersistenteTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = new User(['name' => 'Administración de prueba', 'email' => 'admin-prueba@ejemplo.test', 'password' => 'clave-de-prueba']);
        $admin->perfil_id = Perfil::administrador()->id;
        $admin->save();
        $this->actingAs($admin);
    }

    public function test_el_seeder_conserva_el_catalogo_anterior_y_no_sobrescribe_ediciones(): void
    {
        $anterior = require database_path('seeders/data/catalogo.php');

        $this->assertDatabaseCount('productos', 20);
        $this->assertDatabaseCount('marcas', 13);
        $this->assertDatabaseCount('categorias', 15);
        $this->assertDatabaseCount('comentarios', 30);
        $this->assertGreaterThanOrEqual(3, Categoria::principales()->has('hijas', '>=', 2)->count());
        $this->assertDatabaseHas('productos', ['id' => 18, 'activo' => false]);
        $this->assertDatabaseHas('productos', ['id' => 1, 'destacado' => true]);

        foreach ($anterior['productos'] as $producto) {
            $this->assertDatabaseHas('productos', ['id' => $producto['id'], 'nombre' => $producto['name'], 'imagen' => $producto['image']]);
        }

        $this->assertSame(6, Comentario::distinct('email')->count('email'));
        $this->assertSame(0, Comentario::where('email', 'not like', '%@gmail.com')->count());
        $this->assertGreaterThan(0, Comentario::where('aprobado', false)->count());
        $this->assertGreaterThan(0, Comentario::where('aprobado', true)->count());

        foreach ($anterior['comentarios'] as $comentario) {
            $this->assertDatabaseHas('comentarios', [
                'producto_id' => $comentario['productId'],
                'comentario' => $comentario['comment'],
                'ranking' => $comentario['rating'],
                'aprobado' => $comentario['approved'],
            ]);
        }

        Producto::findOrFail(1)->update(['nombre' => 'Nombre actualizado desde el panel']);
        $this->seed();
        $this->assertDatabaseHas('productos', ['id' => 1, 'nombre' => 'Nombre actualizado desde el panel']);
        $this->assertDatabaseCount('comentarios', 30);
    }

    public function test_el_alta_edicion_y_cambio_de_imagen_del_producto_se_guardan(): void
    {
        Storage::fake('public');
        $datos = $this->datosProducto();

        $this->post(route('admin.productos.store'), $datos + ['imagen' => UploadedFile::fake()->image('envase.jpg')])
            ->assertRedirect(route('admin.productos.index'))->assertSessionHas('success');

        $producto = Producto::where('nombre', $datos['nombre'])->firstOrFail();
        $this->assertEquals($datos['subcategoria_id'], $producto->categoria_id);
        Storage::disk('public')->assertExists($producto->imagen);
        $this->get(route('productos.imagen', $producto))->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->get(route('productos.show', $producto))->assertOk()->assertSee($datos['nombre'])->assertSee('Sin calificaciones');

        $imagenOriginal = $producto->imagen;
        $datos['nombre'] = 'Producto renombrado';
        $datos['precio'] = '2550.90';
        $datos['destacado'] = '0';
        $this->put(route('admin.productos.update', $producto), $datos)
            ->assertRedirect(route('admin.productos.index'));
        $this->assertSame($imagenOriginal, $producto->refresh()->imagen);
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => $datos['nombre'], 'destacado' => false]);
        $this->get(route('productos.show', $producto))->assertOk()->assertSee('2.550,90');
        $this->get(route('admin.productos.edit', $producto))->assertOk()->assertSee('Producto renombrado');

        $this->put(route('admin.productos.update', $producto), $datos + ['imagen' => UploadedFile::fake()->image('nuevo.png')])
            ->assertRedirect(route('admin.productos.index'));
        Storage::disk('public')->assertMissing($imagenOriginal);
        Storage::disk('public')->assertExists($producto->refresh()->imagen);
    }

    public function test_el_producto_rechaza_precio_relaciones_e_imagen_invalidos(): void
    {
        Storage::fake('public');
        $create = route('admin.productos.create');
        $this->get($create)->assertOk();
        $datos = array_replace($this->datosProducto(), [
            'precio' => 0,
            'marca_id' => 9999,
            'subcategoria_id' => Categoria::where('nombre', 'Shampoo')->value('id'),
            'imagen' => UploadedFile::fake()->create('archivo.pdf', 2500, 'application/pdf'),
        ]);
        $this->from($create)->post(route('admin.productos.store'), $datos)
            ->assertRedirect($create)->assertSessionHasErrors(['precio', 'subcategoria_id', 'marca_id', 'imagen'])
            ->assertSessionHasInput('nombre', $datos['nombre']);

        $archivoPesado = UploadedFile::fake()->image('grande.jpg')->size(2049);
        $this->from($create)->post(route('admin.productos.store'), $this->datosProducto() + ['imagen' => $archivoPesado])
            ->assertRedirect($create)->assertSessionHasErrors('imagen');
        $this->assertDatabaseCount('productos', 20);
    }

    public function test_la_visibilidad_depende_del_producto_marca_categoria_y_padre(): void
    {
        $producto = Producto::with(['marca', 'categoria.padre'])->findOrFail(1);
        $detalle = route('productos.show', $producto);
        $publico = route('productos.index');

        foreach ([
            'productos' => $producto,
            'marcas' => $producto->marca,
            'categorias' => $producto->categoria->padre,
        ] as $seccion => $registro) {
            $this->verificarVisibilidad($seccion, $registro->id, $detalle, $publico, $producto->nombre);
        }
        $this->verificarVisibilidad('categorias', $producto->categoria_id, $detalle, $publico, $producto->nombre);

        $this->put(route('admin.categorias.estado', $producto->categoria->padre), ['estado' => 0])->assertRedirect();
        $this->get($publico)->assertOk()->assertDontSee($producto->categoria->padre->nombre);
        $this->put(route('admin.categorias.estado', $producto->categoria->padre), ['estado' => 1])->assertRedirect();
        $this->put(route('admin.categorias.estado', $producto->categoria), ['estado' => 0])->assertRedirect();
        $this->get(route('productos.index', ['categoria' => $producto->categoria->padre->nombre]))
            ->assertOk()->assertDontSee($producto->categoria->nombre);

        $this->get(route('productos.show', 9999))->assertNotFound()->assertSee('El recurso solicitado no está disponible.');
    }

    public function test_categorias_y_marcas_se_guardan_y_validan_nombres_y_padres(): void
    {
        $formulario = route('admin.categorias.create');
        $listado = route('admin.categorias.index');
        $padre = Categoria::where('nombre', 'Solares')->firstOrFail();
        $otro = Categoria::where('nombre', 'Cuidado capilar')->firstOrFail();

        $this->from($formulario)->post(route('admin.categorias.store'), ['nombre' => 'Solares'])
            ->assertRedirect($formulario)->assertSessionHasErrors('nombre');

        foreach ([$padre, $otro] as $categoriaPrincipal) {
            $this->post(route('admin.categorias.store'), ['nombre' => 'Accesorios', 'categoria_padre_id' => $categoriaPrincipal->id])
                ->assertRedirect(route('admin.categorias.index', ['padre' => $categoriaPrincipal->nombre]));
        }
        $this->from($formulario)->post(route('admin.categorias.store'), ['nombre' => 'Accesorios', 'categoria_padre_id' => $padre->id])
            ->assertRedirect($formulario)->assertSessionHasErrors('nombre');
        $this->get(route('admin.categorias.index', ['padre' => $padre->nombre]))->assertOk()->assertSee('Accesorios');
        $hija = $padre->hijas()->where('nombre', 'Accesorios')->firstOrFail();
        $this->put(route('admin.categorias.update', $hija), ['nombre' => 'Accesorios solares', 'categoria_padre_id' => $padre->id])
            ->assertRedirect();
        $this->assertSame('Accesorios solares', $hija->refresh()->nombre);
        $this->from($listado)->put(route('admin.categorias.update', $padre), ['nombre' => 'Solares', 'categoria_padre_id' => $otro->id])
            ->assertRedirect($listado)->assertSessionHasErrors('categoria_padre_id');

        $marcaUrl = route('admin.marcas.create');
        $this->from($marcaUrl)->post(route('admin.marcas.store'), ['nombre' => 'Vichy'])
            ->assertRedirect($marcaUrl)->assertSessionHasErrors('nombre');
        $this->post(route('admin.marcas.store'), ['nombre' => 'Marca de prueba'])->assertRedirect();
        $marca = Marca::where('nombre', 'Marca de prueba')->firstOrFail();
        $this->put(route('admin.marcas.update', $marca), ['nombre' => 'Marca corregida'])->assertRedirect();
        $this->get(route('admin.marcas.index', ['buscar' => 'Marca corregida']))->assertOk()->assertSee('Marca corregida');
    }

    public function test_la_moderacion_cambia_los_comentarios_publicos_y_el_promedio(): void
    {
        $detalle = route('productos.show', 1);
        $pendiente = Comentario::findOrFail(7);
        $panel = route('admin.comentarios.index', ['producto' => 1, 'estado' => 'inactivos']);
        $this->get($panel)->assertOk()->assertSee($pendiente->comentario);
        $this->get($detalle)->assertOk()->assertSee('4,5 de 5')->assertDontSee($pendiente->comentario);

        $this->from($panel)->put(route('admin.comentarios.estado', $pendiente), ['estado' => 1])
            ->assertRedirect($panel)->assertSessionHas('success', 'Comentario aprobado.');
        $this->assertTrue($pendiente->refresh()->aprobado);
        $this->get($detalle)->assertOk()->assertSee($pendiente->comentario)->assertSee('4,0 de 5');
        $this->get($panel)->assertOk()->assertDontSee($pendiente->comentario);

        $this->put(route('admin.comentarios.estado', $pendiente), ['estado' => 0])->assertRedirect()->assertSessionHas('success', 'Comentario devuelto a pendiente.');
        $this->assertFalse($pendiente->refresh()->aprobado);
        $this->get($detalle)->assertOk()->assertDontSee($pendiente->comentario)->assertSee('4,5 de 5');
    }

    public function test_inicio_y_catalogo_aplican_los_filtros_y_ordenes_sobre_la_base(): void
    {
        $home = $this->get(route('home'))->assertOk()->viewData('products');
        $elegibles = Producto::visibles()->conRanking()->orderByDesc('ranking')->orderBy('id')->limit(10)->get()->modelKeys();
        $this->assertCount(6, $home);
        foreach ($home as $producto) {
            $this->assertTrue($producto->destacado || in_array($producto->id, $elegibles, true));
        }

        $params = ['categoria' => 'Solares', 'subcategoria' => 'Protección facial', 'marca' => 'Dermaglós'];
        $productos = $this->get(route('productos.index', $params))->assertOk()->viewData('filteredProducts');
        $this->assertSame([6, 8], $productos->modelKeys());
        $this->get(route('productos.index', array_replace($params, ['marca' => 'Rimmel'])))
            ->assertOk()->assertSee('No hay productos para mostrar');
        $panel = $this->get(route('admin.productos.index', ['categoria' => 'Solares', 'subcategoria' => 'Protección corporal']))
            ->assertOk()->viewData('filteredProducts');
        $this->assertSame([11], $panel->modelKeys());

        $destacados = $this->get(route('productos.index'))->viewData('filteredProducts')->take(6)->modelKeys();
        $this->assertSame([1, 2, 3, 4, 5, 6], $destacados);
        $ranking = $this->get(route('productos.index', ['orden' => 'ranking']))->viewData('filteredProducts')->pluck('ranking')->all();
        $this->assertSame(collect($ranking)->sortDesc()->values()->all(), $ranking);
        $asc = $this->get(route('productos.index', ['orden' => 'nombre-asc']))->viewData('filteredProducts')->modelKeys();
        $desc = $this->get(route('productos.index', ['orden' => 'nombre-desc']))->viewData('filteredProducts')->modelKeys();
        $this->assertSame(array_reverse($asc), $desc);
    }

    public function test_el_catalogo_busca_por_nombre_o_modelo_y_combina_filtros(): void
    {
        Producto::findOrFail(1)->update(['modelo' => 'SERIE_100% de prueba']);
        $catalogo = 'productos.index';

        $porNombre = $this->get(route($catalogo, ['buscar' => 'MINERAL 89', 'marca' => 'Vichy']))
            ->assertOk()->viewData('filteredProducts');
        $this->assertSame([1], $porNombre->modelKeys());

        $porModelo = $this->get(route($catalogo, ['buscar' => '_100%']))
            ->assertOk()->viewData('filteredProducts');
        $this->assertSame([1], $porModelo->modelKeys());

        $otraMarca = $this->get(route($catalogo, ['buscar' => '_100%', 'marca' => 'Dermaglós']))
            ->assertOk()->viewData('filteredProducts');
        $this->assertEmpty($otraMarca);
    }

    public function test_el_panel_pagina_productos_y_conserva_filtros_de_usuarios_y_marcas(): void
    {
        for ($numero = 1; $numero <= 12; $numero++) {
            User::create([
                'name' => sprintf('Persona %02d', $numero),
                'email' => "persona{$numero}@filtro.test",
            ]);
            Marca::create(['nombre' => sprintf('Marca filtro %02d', $numero), 'activo' => $numero !== 12]);
        }
        $inactivo = User::create(['name' => 'Persona 13', 'email' => 'persona13@filtro.test']);
        $inactivo->forceFill(['activo' => false])->save();
        $admin = User::create(['name' => 'Persona 14', 'email' => 'persona14@filtro.test']);
        $admin->forceFill(['perfil_id' => Perfil::administrador()->id])->save();

        $usuarios = ['buscar' => '@FILTRO.TEST', 'perfil' => 'sin', 'estado' => 'activos'];
        $respuesta = $this->get(route('admin.usuarios.index', $usuarios))->assertOk();
        $listado = $respuesta->viewData('users');
        $this->assertCount(10, $listado);
        $this->assertSame(12, $listado->total());
        parse_str(parse_url($listado->nextPageUrl(), PHP_URL_QUERY), $parametros);
        $this->assertEquals($usuarios + ['page' => 2], $parametros);
        $this->get($listado->nextPageUrl())->assertOk()->assertSee('Mostrando 11–12 de 12')
            ->assertSee('Persona 11')->assertDontSee('Persona 13')->assertDontSee('Persona 14');

        $marcas = $this->get(route('admin.marcas.index', ['buscar' => 'marca filtro', 'estado' => 'activas', 'page' => 2]))
            ->assertOk()->assertSee('Mostrando 11 de 11')->assertSee('Marca filtro 11')->assertDontSee('Marca filtro 12')
            ->viewData('brands');
        $this->assertSame(11, $marcas->total());
        $this->get(route('admin.marcas.index', ['buscar' => 'marca filtro', 'estado' => 'inactivas']))
            ->assertOk()->assertSee('Marca filtro 12')->assertDontSee('Marca filtro 11');

        $productos = $this->get(route('admin.productos.index', ['page' => 2]))
            ->assertOk()->assertSee('Mostrando 11–20 de 20')->viewData('filteredProducts');
        $this->assertSame(range(11, 20), $productos->modelKeys());
    }

    private function datosProducto(): array
    {
        return [
            'nombre' => 'Producto de prueba',
            'descripcion' => 'Descripción persistente.',
            'modelo' => 'Edición de prueba',
            'precio' => '1250.50',
            'categoria_id' => Categoria::where('nombre', 'Solares')->value('id'),
            'subcategoria_id' => Categoria::where('nombre', 'Protección facial')->value('id'),
            'marca_id' => Marca::where('nombre', 'Dermaglós')->value('id'),
            'destacado' => '1',
        ];
    }

    private function verificarVisibilidad(string $seccion, int $id, string $detalle, string $publico, string $nombre): void
    {
        $estado = route("admin.$seccion.estado", $id);
        $this->put($estado, ['estado' => 0])->assertRedirect();
        $this->get($detalle)->assertNotFound();
        $this->get($publico)->assertOk()->assertDontSee($nombre);
        $this->put($estado, ['estado' => 1])->assertRedirect();
        $this->get($detalle)->assertOk()->assertSee($nombre);
    }
}
