<?php

namespace App\Http\Controllers;

use App\Support\Catalogo;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Catalogo $catalogo): View
    {
        return view('public.home', [
            'products' => $catalogo->productosConRanking()->where('featured', true)->take(6),
        ]);
    }
}
