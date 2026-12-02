<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perfil extends Model
{
    protected $table = 'perfiles';

    protected $fillable = ['nombre', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'perfil_id');
    }

    public function secciones(): BelongsToMany
    {
        return $this->belongsToMany(Seccion::class, 'perfil_seccion')->orderBy('secciones.id');
    }

    public function tieneSeccion(string $clave): bool
    {
        return $this->secciones->contains('clave', $clave);
    }

    /** Reemplaza las secciones del perfil por las indicadas (claves). */
    public function sincronizarSecciones(array $claves): void
    {
        $this->secciones()->sync(Seccion::whereIn('clave', $claves)->pluck('id'));
        $this->unsetRelation('secciones');
    }

    /** Perfil con acceso a todas las secciones; se crea si todavía no existe. */
    public static function administrador(): self
    {
        $perfil = self::firstOrCreate(['nombre' => 'Administrador'], ['activo' => true]);

        if ($perfil->wasRecentlyCreated) {
            $perfil->sincronizarSecciones(array_keys(Seccion::opciones()));
        }

        return $perfil;
    }
}
