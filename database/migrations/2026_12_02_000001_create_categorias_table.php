<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre', 120);
            $table->foreignId('categoria_padre_id')->nullable()->constrained('categorias')->restrictOnDelete();
            $table->boolean('activo')->default(true);
            $table->unsignedBigInteger('padre_unicidad')->virtualAs('coalesce(categoria_padre_id, 0)');
            $table->unique(['padre_unicidad', 'nombre']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::withoutForeignKeyConstraints(fn () => Schema::dropIfExists('categorias'));
    }
};
