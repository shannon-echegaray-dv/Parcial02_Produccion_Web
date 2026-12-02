<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perfil extends Model
{
    protected $table = 'perfiles';

    protected $fillable = ['nombre', 'secciones', 'activo'];

    protected function casts(): array
    {
        return ['secciones' => 'array', 'activo' => 'boolean'];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'perfil_id');
    }

    public function tieneSeccion(string $seccion): bool
    {
        return in_array($seccion, $this->secciones ?? [], true);
    }

    /** Secciones del panel que se pueden asignar a un perfil (el inicio es de acceso libre). */
    public static function seccionesDisponibles(): array
    {
        return collect(config('panel.secciones'))->except('home')->all();
    }

    /** Perfil con acceso a todas las secciones; se crea si todavía no existe. */
    public static function administrador(): self
    {
        return self::firstOrCreate(
            ['nombre' => 'Administrador'],
            ['secciones' => array_keys(self::seccionesDisponibles()), 'activo' => true],
        );
    }
}
