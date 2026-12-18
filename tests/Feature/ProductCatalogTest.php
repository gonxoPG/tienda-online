<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_loads_and_paginates_12_products_per_page(): void
    {
        $this->seed();

        $response = $this->get(route('products.index'));

        $response->assertOk()
            ->assertViewIs('products.index')
            ->assertSee('Catálogo para músicos')
            ->assertSee('Mostrando 12 de 26 productos');

        $pageThree = $this->get(route('products.index', ['page' => 3]));

        $pageThree->assertOk()
            ->assertSee('Mostrando 2 de 26 productos');
    }

    public function test_home_route_renders_the_catalog(): void
    {
        $this->seed();

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertViewIs('products.index')
            ->assertSee('Atelier Sonoro');
    }

    public function test_catalog_filters_by_category(): void
    {
        $canas = Category::factory()->create(['name' => 'Cañas', 'slug' => 'canas']);
        $boquillas = Category::factory()->create(['name' => 'Boquillas', 'slug' => 'boquillas']);

        $reed = Product::factory()->for($canas)->create(['name' => 'Caña Vandoren 2.5']);
        $mouthpiece = Product::factory()->for($boquillas)->create(['name' => 'Boquilla Selmer S80']);

        $response = $this->get(route('products.index', ['category' => 'canas']));

        $response->assertOk()
            ->assertSee($reed->name)
            ->assertDontSee($mouthpiece->name);
    }

    public function test_catalog_searches_products_by_name(): void
    {
        $category = Category::factory()->create(['name' => 'Boquillas', 'slug' => 'boquillas']);

        $matching = Product::factory()->for($category)->create(['name' => 'Boquilla Selmer S80 C*']);
        $other = Product::factory()->for($category)->create(['name' => 'Atril Plegable']);

        $response = $this->get(route('products.index', ['search' => 'Selmer']));

        $response->assertOk()
            ->assertSee($matching->name)
            ->assertDontSee($other->name);
    }

    public function test_catalog_validates_invalid_category_parameter(): void
    {
        $response = $this->get(route('products.index', ['category' => 'categoria-inexistente']));

        $response->assertSessionHasErrors('category');
    }

    public function test_product_detail_page_displays_product_resolved_by_slug(): void
    {
        $category = Category::factory()->create(['name' => 'Boquillas', 'slug' => 'boquillas']);
        $product = Product::factory()->for($category)->create([
            'name' => 'Selmer S80 C* Saxofón Alto',
            'slug' => 'selmer-s80-c-star-saxofon-alto',
            'description' => 'Boquilla de ebonita para repertorio clásico.',
            'price' => 145.00,
            'stock' => 4,
            'image' => null,
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk()
            ->assertViewIs('products.show')
            ->assertSee('Selmer S80 C* Saxofón Alto')
            ->assertSee('Boquilla de ebonita para repertorio clásico.')
            ->assertSee('145,00')
            ->assertSee('En stock (4 unidades disponibles)')
            ->assertSee('images/product-placeholder.svg');
    }

    public function test_product_detail_page_shows_out_of_stock_when_stock_is_zero(): void
    {
        $product = Product::factory()->create([
            'slug' => 'cana-agotada',
            'stock' => 0,
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk()
            ->assertSee('Agotado');
    }

    public function test_product_detail_returns_404_when_slug_does_not_exist(): void
    {
        $response = $this->get('/productos/producto-que-no-existe');

        $response->assertNotFound();
    }

    public function test_old_test_route_is_removed(): void
    {
        $response = $this->get('/test-productos');

        $response->assertNotFound();
    }
}
