<?php

namespace App\Support;

use App\Models\Categoria;
use Illuminate\Support\Collection;

class Catalogo
{
    public function categoriasPrincipales(bool $soloVisibles = false): Collection
    {
        return Categoria::principales()
            ->when($soloVisibles, fn ($categorias) => $categorias->visibles())
            ->with(['hijas' => fn ($hijas) => $hijas
                ->when($soloVisibles, fn ($categorias) => $categorias->visibles())
                ->orderBy('nombre')])
            ->orderBy('nombre')
            ->get();
    }

    public function filtrosDeCategoria(Collection $principales, mixed $categoria, mixed $subcategoria = null): array
    {
        $principal = is_string($categoria) ? $principales->firstWhere('nombre', $categoria) : null;
        $hija = is_string($subcategoria) ? $principal?->hijas->firstWhere('nombre', $subcategoria) : null;

        return [$principal, $hija];
    }
}
