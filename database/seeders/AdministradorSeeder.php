<?php

namespace Database\Seeders;

use App\Models\Perfil;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Cuentas de ejemplo para desarrollo y corrección, una por perfil.
 * Cambiá las contraseñas antes de publicar el sitio en un servidor real.
 */
class AdministradorSeeder extends Seeder
{
    public const EMAIL = 'admin@cityfarmac.com';

    public const PASSWORD = 'admin12345';

    /** Correo => [nombre visible, nombre del perfil]. */
    public const CUENTAS = [
        self::EMAIL => ['Administrador', 'Administrador'],
        'catalogo@cityfarmac.com' => ['Gestión de catálogo', 'Catálogo'],
        'moderador@cityfarmac.com' => ['Moderación', 'Moderador'],
    ];

    public function run(): void
    {
        $this->call(PerfilesSeeder::class);

        foreach (self::CUENTAS as $email => [$nombre, $perfil]) {
            if (User::where('email', $email)->exists()) {
                $this->command?->warn("La cuenta {$email} ya existe. No se modificó.");

                continue;
            }

            $usuario = new User(['name' => $nombre, 'email' => $email, 'password' => self::PASSWORD]);
            $usuario->perfil_id = Perfil::where('nombre', $perfil)->value('id');
            $usuario->save();
        }
    }
}
