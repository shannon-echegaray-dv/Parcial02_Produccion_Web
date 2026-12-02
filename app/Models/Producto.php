<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = ['nombre', 'descripcion', 'modelo', 'precio', 'imagen', 'destacado', 'activo', 'categoria_id', 'marca_id'];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'ranking' => 'float',
            'destacado' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }

    public function urlImagen(): string
    {
        return $this->imagenSubida() ? route('productos.imagen', $this) : asset($this->imagen);
    }

    public function imagenSubida(): bool
    {
        return str_starts_with($this->imagen, 'productos/');
    }

    #[Scope]
    protected function visibles(Builder $query): void
    {
        $query->where('activo', true)
            ->whereHas('marca', fn (Builder $marca) => $marca->where('activo', true))
            ->whereHas('categoria', fn (Builder $categoria) => $categoria->visibles());
    }

    #[Scope]
    protected function conRanking(Builder $query): void
    {
        $query->withAvg(['comentarios as ranking' => fn (Builder $comentarios) => $comentarios->aprobados()], 'ranking');
    }

    #[Scope]
    protected function enCategoria(Builder $query, ?Categoria $principal, ?Categoria $subcategoria): void
    {
        if ($subcategoria) {
            $query->whereBelongsTo($subcategoria, 'categoria');
        } elseif ($principal) {
            $query->where(fn (Builder $productos) => $productos
                ->whereBelongsTo($principal, 'categoria')
                ->orWhereHas('categoria', fn (Builder $categoria) => $categoria->whereBelongsTo($principal, 'padre')));
        }
    }
}
