<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('secciones', function (Blueprint $table): void {
            $table->id();
            $table->string('clave', 50)->unique();
            $table->string('nombre', 80);
            $table->timestamps();
        });

        // Datos de referencia: las secciones del panel que se pueden asignar a un perfil (el inicio es libre).
        foreach (collect(config('panel.secciones'))->except('home') as $clave => $nombre) {
            DB::table('secciones')->insert(['clave' => $clave, 'nombre' => $nombre, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('secciones');
    }
};
