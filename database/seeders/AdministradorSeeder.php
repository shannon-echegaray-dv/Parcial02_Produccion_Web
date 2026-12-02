<?php

namespace Database\Seeders;

use App\Enums\RolUsuario;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Cuenta de administrador para desarrollo y corrección.
 * Cambiá la contraseña antes de publicar el sitio en un servidor real.
 */
class AdministradorSeeder extends Seeder
{
    public const EMAIL = 'admin@cityfarmac.com';

    public const PASSWORD = 'admin12345';

    public function run(): void
    {
        if (User::where('email', self::EMAIL)->exists()) {
            $this->command?->warn('El administrador de ejemplo ya existe. No se modificó.');

            return;
        }

        $admin = new User(['name' => 'Administrador', 'email' => self::EMAIL, 'password' => self::PASSWORD]);
        $admin->rol = RolUsuario::Admin;
        $admin->save();
    }
}
