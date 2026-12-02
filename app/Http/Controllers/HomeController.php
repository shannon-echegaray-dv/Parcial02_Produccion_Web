<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $mejorRanqueados = Producto::visibles()->conRanking()
            ->orderByDesc('ranking')
            ->orderBy('id')
            ->limit(10)
            ->get()
            ->modelKeys();

        $products = Producto::visibles()->conRanking()
            ->with(['categoria.padre', 'marca'])
            ->where(fn (Builder $query) => $query->where('destacado', true)->orWhereIn('id', $mejorRanqueados))
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('public.home', compact('products'));
    }
}
