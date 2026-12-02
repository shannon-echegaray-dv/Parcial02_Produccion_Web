<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    public $timestamps = false;

    protected $table = 'comentarios';

    protected $fillable = ['producto_id', 'autor', 'email', 'comentario', 'ranking', 'ip', 'aprobado', 'created_at'];

    protected function casts(): array
    {
        return ['aprobado' => 'boolean', 'created_at' => 'datetime'];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    #[Scope]
    protected function aprobados(Builder $query): void
    {
        $query->where('aprobado', true);
    }
}
