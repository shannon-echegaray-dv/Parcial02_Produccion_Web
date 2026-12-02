<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Seccion extends Model
{
    protected $table = 'secciones';

    protected $fillable = ['clave', 'nombre'];

    public function perfiles(): BelongsToMany
    {
        return $this->belongsToMany(Perfil::class, 'perfil_seccion');
    }

    /** Secciones asignables a un perfil, como clave => nombre. */
    public static function opciones(): array
    {
        return self::orderBy('id')->pluck('nombre', 'clave')->all();
    }
}
