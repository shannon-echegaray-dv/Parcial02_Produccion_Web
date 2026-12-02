<?php

namespace App\Support;

use Illuminate\Support\Collection;

class Catalogo
{
    public function registros(string $entidad): Collection
    {
        return collect(config('catalogo.'.$entidad));
    }

    public function buscar(string $entidad, string $id): array
    {
        return $this->registros($entidad)->firstWhere('id', $id) ?? abort(404);
    }

    public function categoriasPrincipales(): Collection
    {
        return $this->registros('categorias')->whereNull('parent');
    }

    public function subcategorias(string $categoria): Collection
    {
        return $this->registros('categorias')->where('parent', $categoria);
    }

    public function filtrosDeCategoria(mixed $categoria, mixed $subcategoria): array
    {
        $seleccionada = is_string($categoria) ? $this->categoriasPrincipales()->firstWhere('name', $categoria) : null;
        $hijas = $seleccionada ? $this->subcategorias($seleccionada['name']) : collect();
        $hija = is_string($subcategoria) ? $hijas->firstWhere('name', $subcategoria) : null;

        return [$seleccionada['name'] ?? '', $hija['name'] ?? ''];
    }

    public function productos(string $categoria = '', string $subcategoria = ''): Collection
    {
        return $this->registros('productos')
            ->when($categoria !== '', fn (Collection $productos) => $productos->where('category', $categoria))
            ->when($subcategoria !== '', fn (Collection $productos) => $productos->where('subcategory', $subcategoria));
    }

    public function productosConRanking(string $categoria = '', string $subcategoria = ''): Collection
    {
        $promedios = $this->registros('comentarios')->where('approved', true)
            ->groupBy('productId')->map(fn (Collection $comentarios) => $comentarios->avg('rating'));

        return $this->productos($categoria, $subcategoria)->map(function (array $producto) use ($promedios): array {
            $producto['rating'] = $promedios->get($producto['id'], $producto['rating']);

            return $producto;
        });
    }

    public function comentarios(): Collection
    {
        $productos = $this->registros('productos')->keyBy('id');

        return $this->registros('comentarios')->map(fn (array $comentario) => $comentario + [
            'productName' => $productos[$comentario['productId']]['name'],
            'displayDate' => date('d/m/Y', strtotime($comentario['date'])),
        ]);
    }
}
