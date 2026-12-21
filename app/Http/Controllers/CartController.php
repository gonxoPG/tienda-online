<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService): View
    {
        return view('cart.index', [
            'items' => $cartService->items(),
            'total' => $cartService->total(),
            'lineCount' => $cartService->lineCount(),
        ]);
    }

    public function store(AddToCartRequest $request, CartService $cartService): RedirectResponse
    {
        $product = Product::findOrFail($request->validated('product_id'));

        $cartService->add($product, (int) $request->validated('quantity'));

        return back()->with('status', "{$product->name} añadido al carrito.");
    }

    public function update(UpdateCartItemRequest $request, Product $product, CartService $cartService): RedirectResponse
    {
        $cartService->updateQuantity($product, (int) $request->validated('quantity'));

        return redirect()
            ->route('cart.index')
            ->with('status', "Cantidad actualizada para {$product->name}.");
    }

    public function destroy(Product $product, CartService $cartService): RedirectResponse
    {
        $cartService->remove($product);

        return redirect()
            ->route('cart.index')
            ->with('status', "{$product->name} eliminado del carrito.");
    }

    public function clear(CartService $cartService): RedirectResponse
    {
        $cartService->clear();

        return redirect()
            ->route('cart.index')
            ->with('status', 'Has vaciado el carrito.');
    }
}
