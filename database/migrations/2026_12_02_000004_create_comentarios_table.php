<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comentarios', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->string('autor', 120)->nullable();
            $table->string('email');
            $table->text('comentario');
            $table->unsignedTinyInteger('ranking');
            $table->ipAddress('ip');
            $table->boolean('aprobado')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['producto_id', 'aprobado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comentarios');
    }
};
