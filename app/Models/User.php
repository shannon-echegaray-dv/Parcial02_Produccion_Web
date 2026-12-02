<?php

namespace App\Models;

use App\Enums\RolUsuario;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    protected $table = 'usuarios';

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = [
        'rol' => 'usuario',
        'activo' => true,
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'rol' => RolUsuario::class,
            'activo' => 'boolean',
        ];
    }

    public function puedeAdministrar(): bool
    {
        return $this->activo && $this->rol === RolUsuario::Admin;
    }

    public static function normalizarCorreo(mixed $correo): mixed
    {
        return is_string($correo) ? Str::lower(trim($correo)) : $correo;
    }
}
