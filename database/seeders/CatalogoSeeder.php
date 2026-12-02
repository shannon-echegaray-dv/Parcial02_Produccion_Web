<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoSeeder extends Seeder
{
    private const CORREOS = [
        'abril.ventaluz@gmail.com',
        'bruno.claravento@gmail.com',
        'camila.solamera@gmail.com',
        'diego.lunamar@gmail.com',
        'elena.rocaflor@gmail.com',
        'mateo.riosenda@gmail.com',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            if (Categoria::exists() || Marca::exists() || Producto::exists() || Comentario::exists()) {
                $this->command?->warn('El catálogo ya contiene datos. Se omitió la carga de ejemplos.');

                return;
            }

            $datos = require __DIR__.'/data/catalogo.php';
            $categorias = collect($datos['categorias'])->whereNull('parent')->pluck('id', 'name');
            $subcategorias = collect($datos['categorias'])->whereNotNull('parent')->groupBy('parent');
            $marcas = collect($datos['marcas'])->pluck('id', 'name');

            foreach ($datos['categorias'] as $categoria) {
                Categoria::create([
                    'id' => $categoria['id'],
                    'nombre' => $categoria['name'],
                    'categoria_padre_id' => $categorias[$categoria['parent']] ?? null,
                    'activo' => $categoria['active'],
                ]);
            }

            foreach ($datos['marcas'] as $marca) {
                Marca::create(['id' => $marca['id'], 'nombre' => $marca['name'], 'activo' => $marca['active']]);
            }

            foreach ($datos['productos'] as $producto) {
                $categoria = $subcategorias[$producto['category']]->firstWhere('name', $producto['subcategory']);

                Producto::create([
                    'id' => $producto['id'],
                    'nombre' => $producto['name'],
                    'descripcion' => $producto['description'],
                    'modelo' => $producto['model'],
                    'precio' => $producto['price'],
                    'imagen' => $producto['image'],
                    'destacado' => $producto['featured'],
                    'activo' => ! in_array($producto['id'], [18, 20], true) && $producto['active'],
                    'categoria_id' => $categoria['id'],
                    'marca_id' => $marcas[$producto['brand']],
                ]);
            }

            $comentarios = array_merge($datos['comentarios'], $this->comentariosAdicionales($datos['productos']));
            foreach ($comentarios as $indice => $comentario) {
                $id = $indice + 1;
                Comentario::create([
                    'id' => $id,
                    'producto_id' => $comentario['productId'],
                    'email' => self::CORREOS[($id - 1) % count(self::CORREOS)],
                    'comentario' => $comentario['comment'],
                    'ranking' => $comentario['rating'],
                    'ip' => "192.0.2.{$id}",
                    'aprobado' => $comentario['approved'],
                    'created_at' => $comentario['date'].' 12:00:00',
                ]);
            }
        });
    }

    private function comentariosAdicionales(array $productos): array
    {
        $mensajes = [
            'El envase es práctico y el producto rinde bien.',
            'Llegó bien cerrado y coincide con la descripción.',
            'Lo compré hace unas semanas y lo volvería a elegir.',
            'Buena relación entre precio y cantidad.',
            'Cumplió con lo que esperaba al momento de comprarlo.',
            'El tamaño es cómodo para llevarlo de viaje.',
        ];

        $muestras = [...$productos, $productos[5], $productos[10], $productos[15]];
        $comentarios = [];
        foreach ($muestras as $indice => $producto) {
            $comentarios[] = [
                'comment' => $mensajes[$indice % count($mensajes)],
                'rating' => $producto['rating'],
                'date' => sprintf('2026-10-%02d', $indice + 1),
                'productId' => $producto['id'],
                'approved' => $indice % 4 !== 0,
            ];
        }

        return $comentarios;
    }
}
