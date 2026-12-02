<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComentarioController extends Controller
{
    public function index(Request $request): View
    {
        $allProducts = Producto::orderBy('nombre')->get(['id', 'nombre']);
        $productId = $request->query('producto');
        $product = is_string($productId) && ctype_digit($productId) ? $allProducts->find($productId) : null;
        $selectedProductId = $product?->id;

        $status = $request->query('estado');
        $selectedStatus = in_array($status, ['activos', 'inactivos'], true) ? $status : '';
        $commentRows = Comentario::with('producto')
            ->when($product, fn ($query) => $query->whereBelongsTo($product, 'producto'))
            ->when($selectedStatus !== '', fn ($query) => $query->where('aprobado', $selectedStatus === 'activos'))
            ->latest()->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.comments', compact('allProducts', 'commentRows', 'selectedProductId', 'selectedStatus'));
    }

    public function estado(Request $request, string $id): RedirectResponse
    {
        $comentario = Comentario::findOrFail($id);
        $datos = $request->validate(['estado' => ['required', 'boolean']]);
        $comentario->update(['aprobado' => $datos['estado']]);

        return back()->with('success', $comentario->aprobado ? 'Comentario aprobado.' : 'Comentario devuelto a pendiente.');
    }
}
