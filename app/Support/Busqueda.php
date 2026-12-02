<?php

namespace App\Support;

use Illuminate\Support\Str;

class Busqueda
{
    public static function texto(mixed $valor): string
    {
        return is_string($valor) ? Str::substr(trim($valor), 0, 100) : '';
    }

    public static function patron(string $texto): string
    {
        return '%'.strtr($texto, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
    }
}
