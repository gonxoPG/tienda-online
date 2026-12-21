<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_authenticated_user_can_add_products_to_cart(): void
    {
        $product = Product::factory()->create(['price' => 30.00, 'stock' => 5]);

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->assertSame(2, session('cart')[$product->id]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('60,00');

        $user = User::factory()->create();
        $otherProduct = Product::factory()->create(['price' => 15.00, 'stock' => 4]);

        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $otherProduct->id,
            'quantity' => 3,
        ])->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $otherProduct->id,
            'quantity' => 3,
        ]);
    }

    public function test_cannot_add_out_of_stock_product_or_exceed_available_stock(): void
    {
        $outOfStock = Product::factory()->create(['stock' => 0]);
        $limited = Product::factory()->create(['stock' => 3]);

        $this->from(route('products.show', $outOfStock))
            ->post(route('cart.store'), [
                'product_id' => $outOfStock->id,
                'quantity' => 1,
            ])
            ->assertSessionHasErrors('quantity');

        $this->post(route('cart.store'), [
            'product_id' => $limited->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->post(route('cart.store'), [
            'product_id' => $limited->id,
            'quantity' => 2,
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(2, session('cart')[$limited->id]);
    }

    public function test_user_can_update_remove_and_clear_cart_items(): void
    {
        $user = User::factory()->create();
        $productA = Product::factory()->create(['stock' => 10]);
        $productB = Product::factory()->create(['stock' => 10]);

        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $productA->id,
            'quantity' => 1,
        ]);
        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $productB->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)->patch(route('cart.update', $productA), [
            'quantity' => 4,
        ])->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $productA->id,
            'quantity' => 4,
        ]);

        $this->actingAs($user)->delete(route('cart.destroy', $productA))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseMissing('cart_items', [
            'product_id' => $productA->id,
        ]);

        $this->actingAs($user)->delete(route('cart.clear'))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_session_cart_merges_with_database_cart_on_login_without_exceeding_stock(): void
    {
        $user = User::factory()->create([
            'email' => 'musico@ejemplo.test',
            'password' => 'clave12345',
        ]);
        $product = Product::factory()->create(['stock' => 5]);

        $cart = Cart::create(['user_id' => $user->id]);
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 4,
        ]);

        $this->post('/login', [
            'email' => 'musico@ejemplo.test',
            'password' => 'clave12345',
        ])->assertRedirect(route('account.show'));

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);
        $this->assertNull(session('cart'));
    }

    public function test_guest_checkout_redirects_to_login(): void
    {
        $this->post(route('checkout.store'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_checkout_creates_pending_order_snapshots_decrements_stock_and_clears_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Boquilla Selmer S80 C*',
            'price' => 145.00,
            'stock' => 6,
        ]);

        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'));

        $order = Order::firstOrFail();

        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame('290.00', $order->total);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Boquilla Selmer S80 C*',
            'unit_price' => 145.00,
            'quantity' => 2,
        ]);

        $this->assertSame(4, $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);

        $product->update([
            'name' => 'Nombre Cambiado',
            'price' => 999.00,
        ]);

        $this->actingAs($user)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Boquilla Selmer S80 C*')
            ->assertSee('145,00');
    }

    public function test_checkout_rolls_back_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();
        $productA = Product::factory()->create(['price' => 20.00, 'stock' => 5]);
        $productB = Product::factory()->create(['price' => 50.00, 'stock' => 3]);

        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $productA->id,
            'quantity' => 2,
        ]);
        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $productB->id,
            'quantity' => 3,
        ]);

        // Stock drops before checkout completes
        $productB->update(['stock' => 1]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('checkout.store'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertSame(5, $productA->fresh()->stock);
        $this->assertSame(1, $productB->fresh()->stock);
    }

    public function test_cancelling_pending_order_restores_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 25.00, 'stock' => 10]);

        $this->actingAs($user)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);
        $this->actingAs($user)->post(route('checkout.store'));

        $order = Order::firstOrFail();
        $this->assertSame(7, $product->fresh()->stock);

        $this->actingAs($user)
            ->patch(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order));

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_user_cannot_view_or_cancel_another_users_order(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);

        $this->actingAs($owner)->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        $this->actingAs($owner)->post(route('checkout.store'));

        $order = Order::firstOrFail();

        $this->actingAs($intruder)
            ->get(route('orders.show', $order))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->patch(route('orders.cancel', $order))
            ->assertForbidden();
    }
}
