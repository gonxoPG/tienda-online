<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_populate_categories_and_products_with_relationships(): void
    {
        $this->seed();

        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('products', 8);

        $canas = Category::where('slug', 'canas')->firstOrFail();
        $this->assertCount(2, $canas->products);

        $product = Product::where('slug', 'selmer-s80-c-star-saxofon-alto')->firstOrFail();
        $this->assertSame('Boquillas', $product->category->name);
    }

    public function test_factories_create_related_models(): void
    {
        $product = Product::factory()->create();

        $this->assertNotNull($product->category);
        $this->assertTrue($product->category->products->contains($product));
    }

    public function test_productos_route_returns_seeded_products_with_categories(): void
    {
        $this->seed();

        $response = $this->getJson('/test-productos');

        $response->assertOk()
            ->assertJsonCount(8)
            ->assertJsonFragment([
                'name' => 'Selmer S80 C* Saxofón Alto',
                'slug' => 'selmer-s80-c-star-saxofon-alto',
            ]);
    }
}
