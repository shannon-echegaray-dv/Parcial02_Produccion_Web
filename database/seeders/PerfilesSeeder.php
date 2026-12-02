<?php

namespace Database\Seeders;

use App\Models\Perfil;
use Illuminate\Database\Seeder;

/** Perfiles de ejemplo. Las secciones son las claves de config/panel.php. */
class PerfilesSeeder extends Seeder
{
    public function run(): void
    {
        Perfil::administrador();

        foreach ([
            'Catálogo' => ['products', 'categories', 'brands'],
            'Moderador' => ['comments'],
        ] as $nombre => $secciones) {
            $perfil = Perfil::firstOrCreate(['nombre' => $nombre], ['activo' => true]);

            if ($perfil->wasRecentlyCreated) {
                $perfil->sincronizarSecciones($secciones);
            }
        }
    }
}
