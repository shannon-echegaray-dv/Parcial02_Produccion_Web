<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfil_seccion', function (Blueprint $table): void {
            $table->foreignId('perfil_id')->constrained('perfiles')->cascadeOnDelete();
            $table->foreignId('seccion_id')->constrained('secciones')->restrictOnDelete();
            $table->primary(['perfil_id', 'seccion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfil_seccion');
    }
};
