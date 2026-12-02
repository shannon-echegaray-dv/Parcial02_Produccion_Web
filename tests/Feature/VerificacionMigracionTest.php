<?php

namespace Tests\Feature;

use Tests\TestCase;

class VerificacionMigracionTest extends TestCase
{
    public function test_las_vistas_publicas_y_del_panel_responden(): void
    {
        foreach (['home', 'productos.index', 'contacto', 'login', 'registro', 'admin.dashboard', 'admin.comentarios.index'] as $name) {
            $this->get(route($name))->assertOk();
        }

        $this->get(route('productos.show', 1))->assertOk()->assertSee('4,5 de 5')->assertDontSee('Julián A.');
        $this->get(route('productos.show', 999))->assertNotFound()->assertSee('El recurso solicitado no está disponible.');
        $this->get('/productos/999999999999999999999999')->assertNotFound();
        $this->get('/ruta-inexistente')->assertNotFound()->assertSee('Página no encontrada');
        $this->get(route('home'))->assertSee('4,5 de 5');
        $this->assertCount(6, $this->get(route('home'))->viewData('products'));

        foreach (['productos', 'categorias', 'marcas', 'usuarios', 'perfiles'] as $section) {
            $this->get(route("admin.$section.index"))->assertOk();
            $this->get(route("admin.$section.create"))->assertOk()->assertSee('name="_token"', false);
            $this->get(route("admin.$section.edit", 1))->assertOk()->assertSee('name="_method" value="PUT"', false);
            $this->get(route("admin.$section.edit", 999))->assertNotFound();
        }
    }

    public function test_los_filtros_y_el_orden_del_catalogo_funcionan(): void
    {
        $params = ['categoria' => 'Solares', 'subcategoria' => 'Protección facial', 'marca' => 'Dermaglós'];
        $response = $this->get(route('productos.index', $params))->assertOk();
        $this->assertSame([6, 8], $response->viewData('filteredProducts')->pluck('id')->all());
        $this->get(route('productos.index', $params + ['orden' => 'nombre-desc']))
            ->assertSeeInOrder(['Protector Solar Dermaglós Facial FPS', 'Protector Solar Dermaglós Facial Fluido Invisible']);
        $empty = array_replace($params, ['marca' => 'Rimmel']);
        $this->get(route('productos.index', $empty))->assertOk()->assertSee('No hay productos para mostrar');

        $featured = $this->get(route('productos.index'))->viewData('filteredProducts');
        $this->assertSame([1, 2, 3, 4, 5, 6], $featured->take(6)->pluck('id')->all());

        $ranking = $this->get(route('productos.index', ['orden' => 'ranking']))->viewData('filteredProducts')->pluck('rating')->all();
        $this->assertSame(collect($ranking)->sortDesc()->values()->all(), $ranking);

        $asc = $this->get(route('productos.index', ['orden' => 'nombre-asc']))->viewData('filteredProducts')->pluck('id')->all();
        $desc = $this->get(route('productos.index', ['orden' => 'nombre-desc']))->viewData('filteredProducts')->pluck('id')->all();
        $this->assertSame(array_reverse($asc), $desc);

        $this->get('/productos?categoria[]=Solares&marca[]=Dermagl%C3%B3s&orden[]=ranking')->assertOk();
    }

    public function test_los_filtros_del_panel_y_los_formularios_simulados_funcionan(): void
    {
        $this->get(route('admin.categorias.index', ['padre' => 'Solares']))
            ->assertOk()->assertSee('Subcategorías de Solares')->assertSee('Protección corporal');
        $this->get(route('admin.categorias.create', ['categoria_padre' => 'Solares']))
            ->assertOk()->assertSee('value="Solares" selected', false);
        $products = $this->get(route('admin.productos.index', ['categoria' => 'Solares', 'subcategoria' => 'Protección corporal']))
            ->assertOk()->viewData('filteredProducts')->pluck('id')->all();
        $this->assertSame([11], $products);
        $comments = $this->get(route('admin.comentarios.index', ['producto' => 1, 'estado' => 'inactivos']))
            ->assertOk()->viewData('commentRows')->pluck('id')->all();
        $this->assertSame([7], $comments);

        foreach (['productos', 'categorias', 'marcas', 'usuarios', 'perfiles'] as $section) {
            $create = route("admin.$section.create");
            $edit = route("admin.$section.edit", 1);
            $index = route("admin.$section.index");
            $this->from($create)->post(route("admin.$section.store"), ['nombre' => 'Ejemplo'])
                ->assertRedirect($create)->assertSessionHas('success');
            $this->from($edit)->post(route("admin.$section.update", 1), ['_method' => 'PUT', 'nombre' => 'Ejemplo'])
                ->assertRedirect($edit)->assertSessionHas('success');
            $this->from($index)->put(route("admin.$section.estado", 1))
                ->assertRedirect($index)->assertSessionHas('success');
        }

        $index = route('admin.comentarios.index');
        $this->from($index)->put(route('admin.comentarios.estado', 7))
            ->assertRedirect($index)->assertSessionHas('success', 'Aprobación de comentario simulada.');
        $this->get($index)->assertSee('Aprobación de comentario simulada.')->assertSee('Julián A.');
    }

    public function test_los_formularios_publicos_muestran_exito_o_error(): void
    {
        $contact = ['nombre' => 'Ana', 'email' => 'ana@example.com', 'telefono' => '1155555555', 'area' => 'Ventas', 'comentario' => 'Consulta'];
        $this->from(route('contacto'))->post(route('contacto.store'), $contact)
            ->assertRedirect(route('contacto'))->assertSessionHas('success');
        $this->get(route('contacto'))->assertSee('Envío de consulta simulado.');
        $this->from(route('contacto'))->post(route('contacto.store'), array_replace($contact, ['email' => 'inválido']))
            ->assertRedirect(route('contacto'))->assertSessionHasErrors('email');

        $this->from(route('registro'))->post(route('registro.store'), array_replace(
            $contact, ['password' => 'prueba123', 'password_confirmation' => 'diferente'],
        ))->assertRedirect(route('registro'))->assertSessionHasErrors('password')->assertSessionMissing('_old_input.password');
        $this->from(route('registro'))->post(route('registro.store'), $contact + [
            'password' => 'prueba123', 'password_confirmation' => 'prueba123',
        ])->assertRedirect(route('registro'))->assertSessionHas('success');
        $this->from(route('login'))->post(route('login.store'), $contact + ['password' => 'prueba123'])
            ->assertRedirect(route('login'))->assertSessionHas('success');
        $this->from(route('productos.show', 1))->post(route('productos.comentarios.store', 1), $contact + [
            'calificacion' => 4,
        ])->assertRedirect(route('productos.show', 1))->assertSessionHas('success');
    }
}
