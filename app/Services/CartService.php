<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'cart';

    /**
     * Get all cart lines with product, category, quantity, and subtotal.
     *
     * @return Collection<int, object{product: Product, quantity: int, subtotal: float}>
     */
    public function items(): Collection
    {
        if (Auth::check()) {
            $cart = Cart::query()
                ->with(['items.product.category:id,name,slug'])
                ->where('user_id', Auth::id())
                ->first();

            if (! $cart) {
                return collect();
            }

            return $cart->items
                ->filter(fn (CartItem $item) => $item->product !== null)
                ->map(fn (CartItem $item) => (object) [
                    'product' => $item->product,
                    'quantity' => $item->quantity,
                    'subtotal' => round((float) $item->product->price * $item->quantity, 2),
                ])
                ->values();
        }

        $sessionCart = session(self::SESSION_KEY, []);

        if ($sessionCart === []) {
            return collect();
        }

        $products = Product::query()
            ->with('category:id,name,slug')
            ->whereIn('id', array_keys($sessionCart))
            ->get()
            ->keyBy('id');

        return collect($sessionCart)
            ->map(function (int $quantity, int|string $productId) use ($products) {
                $product = $products->get((int) $productId);

                if (! $product) {
                    return null;
                }

                return (object) [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => round((float) $product->price * $quantity, 2),
                ];
            })
            ->filter()
            ->values();
    }

    /**
     * Add a product quantity to the cart, respecting available stock.
     */
    public function add(Product $product, int $quantity): void
    {
        if ($product->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Este producto está agotado y no se puede añadir al carrito.',
            ]);
        }

        $currentQuantity = $this->currentQuantityFor($product);
        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Solo hay {$product->stock} unidades disponibles de {$product->name} (ya tienes {$currentQuantity} en tu carrito).",
            ]);
        }

        if (Auth::check()) {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

            $cart->items()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $newQuantity]
            );

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);
        $sessionCart[$product->id] = $newQuantity;
        session([self::SESSION_KEY => $sessionCart]);
    }

    /**
     * Update the exact quantity of a product already in the cart.
     */
    public function updateQuantity(Product $product, int $quantity): void
    {
        if ($product->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => "El producto {$product->name} está agotado.",
            ]);
        }

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Solo hay {$product->stock} unidades disponibles de {$product->name}.",
            ]);
        }

        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();

            if ($cart) {
                $cart->items()
                    ->where('product_id', $product->id)
                    ->update(['quantity' => $quantity]);
            }

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);

        if (array_key_exists($product->id, $sessionCart)) {
            $sessionCart[$product->id] = $quantity;
            session([self::SESSION_KEY => $sessionCart]);
        }
    }

    /**
     * Remove a product line from the cart.
     */
    public function remove(Product $product): void
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();

            if ($cart) {
                $cart->items()->where('product_id', $product->id)->delete();
            }

            return;
        }

        $sessionCart = session(self::SESSION_KEY, []);
        unset($sessionCart[$product->id]);
        session([self::SESSION_KEY => $sessionCart]);
    }

    /**
     * Empty the entire cart.
     */
    public function clear(): void
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();

            if ($cart) {
                $cart->items()->delete();
            }

            return;
        }

        session()->forget(self::SESSION_KEY);
    }

    /**
     * Calculate the total monetary amount of the cart.
     */
    public function total(): float
    {
        return round((float) $this->items()->sum('subtotal'), 2);
    }

    /**
     * Count the number of distinct product lines in the cart.
     */
    public function lineCount(): int
    {
        return $this->items()->count();
    }

    /**
     * Count the total number of units across all cart lines.
     */
    public function totalQuantity(): int
    {
        if (Auth::check()) {
            return (int) CartItem::query()
                ->whereHas('cart', fn ($query) => $query->where('user_id', Auth::id()))
                ->sum('quantity');
        }

        return (int) array_sum(session(self::SESSION_KEY, []));
    }

    /**
     * Merge guest session cart items into the authenticated user's database cart.
     */
    public function mergeSessionCartToDatabase(User $user): void
    {
        $sessionCart = session(self::SESSION_KEY, []);

        if ($sessionCart === []) {
            return;
        }

        DB::transaction(function () use ($user, $sessionCart): void {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            $products = Product::query()
                ->whereIn('id', array_keys($sessionCart))
                ->get()
                ->keyBy('id');

            $existingItems = $cart->items()->get()->keyBy('product_id');

            foreach ($sessionCart as $productId => $sessionQuantity) {
                $product = $products->get((int) $productId);

                if (! $product || $product->stock <= 0) {
                    continue;
                }

                $existingQuantity = $existingItems->get($product->id)?->quantity ?? 0;
                $mergedQuantity = min($existingQuantity + (int) $sessionQuantity, $product->stock);

                if ($mergedQuantity > 0) {
                    $cart->items()->updateOrCreate(
                        ['product_id' => $product->id],
                        ['quantity' => $mergedQuantity]
                    );
                }
            }
        });

        session()->forget(self::SESSION_KEY);
    }

    private function currentQuantityFor(Product $product): int
    {
        if (Auth::check()) {
            return (int) CartItem::query()
                ->whereHas('cart', fn ($query) => $query->where('user_id', Auth::id()))
                ->where('product_id', $product->id)
                ->value('quantity');
        }

        return (int) (session(self::SESSION_KEY, [])[$product->id] ?? 0);
    }
}
