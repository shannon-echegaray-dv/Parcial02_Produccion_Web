<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    protected $table = 'usuarios';

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = [
        'activo' => true,
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function perfil(): BelongsTo
    {
        return $this->belongsTo(Perfil::class, 'perfil_id');
    }

    /** Puede entrar al panel: cuenta activa con un perfil activo que tenga al menos una sección. */
    public function puedeAdministrar(): bool
    {
        return $this->activo && $this->perfil?->activo === true && $this->perfil->secciones->isNotEmpty();
    }

    /** El inicio del panel es libre para quien puede administrar; el resto depende del perfil. */
    public function tieneSeccion(string $seccion): bool
    {
        if (! $this->puedeAdministrar()) {
            return false;
        }

        return $seccion === 'home' || $this->perfil->tieneSeccion($seccion);
    }

    public static function normalizarCorreo(mixed $correo): mixed
    {
        return is_string($correo) ? Str::lower(trim($correo)) : $correo;
    }
}
