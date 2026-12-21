<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Create a pending order from the user's database cart inside a transaction.
     */
    public function createFromCart(User $user): Order
    {
        return DB::transaction(function () use ($user): Order {
            $cart = Cart::query()
                ->with('items')
                ->where('user_id', $user->id)
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Tu carrito está vacío.',
                ]);
            }

            $productIds = $cart->items->pluck('product_id')->unique()->sort()->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0.0;
            $lineSnapshots = [];

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Uno de los productos de tu carrito ya no está disponible.',
                    ]);
                }

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stock insuficiente para {$product->name}. Disponibles: {$product->stock}.",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $total += round($unitPrice * $item->quantity, 2);

                $lineSnapshots[] = [
                    'product' => $product,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $item->quantity,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'status' => Order::STATUS_PENDING,
                'total' => round($total, 2),
            ]);

            foreach ($lineSnapshots as $line) {
                $order->items()->create([
                    'product_id' => $line['product_id'],
                    'product_name' => $line['product_name'],
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                ]);

                $line['product']->decrement('stock', $line['quantity']);
            }

            $cart->items()->delete();

            return $order;
        });
    }

    /**
     * Cancel a pending order and restore product stock inside a transaction.
     */
    public function cancel(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedOrder->canBeCancelled()) {
                throw ValidationException::withMessages([
                    'order' => 'Solo se pueden cancelar pedidos que estén pendientes.',
                ]);
            }

            $productIds = $lockedOrder->items
                ->pluck('product_id')
                ->filter()
                ->unique()
                ->sort()
                ->values();

            $products = $productIds->isNotEmpty()
                ? Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id')
                : collect();

            foreach ($lockedOrder->items as $item) {
                if (! $item->product_id) {
                    continue;
                }

                $product = $products->get($item->product_id);

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->status = Order::STATUS_CANCELLED;
            $lockedOrder->save();

            return $lockedOrder;
        });
    }
}
