<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComentarioController extends Controller
{
    public function index(Request $request, Catalogo $catalogo): View
    {
        $allProducts = $catalogo->productos();
        $productId = $request->query('producto');
        $product = is_string($productId) && ctype_digit($productId)
            ? $allProducts->firstWhere('id', (int) $productId)
            : null;
        $selectedProductId = $product['id'] ?? null;

        $status = $request->query('estado');
        $selectedStatus = in_array($status, ['activos', 'inactivos'], true) ? $status : '';
        $commentRows = $catalogo->comentarios()
            ->when($selectedProductId !== null, fn ($comments) => $comments->where('productId', $selectedProductId))
            ->when($selectedStatus !== '', fn ($comments) => $comments->where('approved', $selectedStatus === 'activos'));

        return view('admin.comments', compact('allProducts', 'commentRows', 'selectedProductId', 'selectedStatus'));
    }

    public function estado(Catalogo $catalogo, string $id): RedirectResponse
    {
        $comentario = $catalogo->buscar('comentarios', $id);
        $accion = $comentario['approved'] ? 'Desaprobación' : 'Aprobación';

        return back()->with('success', $accion.' de comentario simulada.');
    }
}
