<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'categoria_padre_id', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(self::class, 'categoria_padre_id');
    }

    public function hijas(): HasMany
    {
        return $this->hasMany(self::class, 'categoria_padre_id');
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }

    public function productosDeHijas(): HasManyThrough
    {
        return $this->hasManyThrough(Producto::class, self::class, 'categoria_padre_id', 'categoria_id');
    }

    #[Scope]
    protected function principales(Builder $query): void
    {
        $query->whereNull('categoria_padre_id');
    }

    #[Scope]
    protected function visibles(Builder $query): void
    {
        $query->where('activo', true)->where(fn (Builder $categorias) => $categorias
            ->whereNull('categoria_padre_id')
            ->orWhereHas('padre', fn (Builder $padre) => $padre->where('activo', true)));
    }
}
