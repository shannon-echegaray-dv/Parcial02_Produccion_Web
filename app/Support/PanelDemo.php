<?php

namespace App\Support;

use Illuminate\Support\Collection;

class PanelDemo
{
    public function registros(string $entidad): Collection
    {
        return collect(config('panel.'.$entidad));
    }

    public function buscar(string $entidad, string $id): array
    {
        return $this->registros($entidad)->firstWhere('id', $id) ?? abort(404);
    }
}
