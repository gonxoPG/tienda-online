<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $products = [
            [
                'category_slug' => 'canas',
                'name' => 'Vandoren Tradicional Saxofón Alto Nº 2.5 (Caja 10)',
                'slug' => 'vandoren-tradicional-saxofon-alto-25',
                'description' => 'Cañas de corte tradicional con excelente respuesta en todos los registros.',
                'price' => 29.90,
                'stock' => 35,
                'image' => 'images/products/vandoren-alto-25.jpg',
            ],
            [
                'category_slug' => 'canas',
                'name' => 'Légère Signature Clarinete Sib Nº 3',
                'slug' => 'legere-signature-clarinete-sib-3',
                'description' => 'Caña sintética duradera, lista para tocar sin humedecer.',
                'price' => 36.50,
                'stock' => 18,
                'image' => 'images/products/legere-clarinete-3.jpg',
            ],
            [
                'category_slug' => 'boquillas',
                'name' => 'Selmer S80 C* Saxofón Alto',
                'slug' => 'selmer-s80-c-star-saxofon-alto',
                'description' => 'Boquilla de ebonita con cámara cuadrada, referente para repertorio clásico.',
                'price' => 145.00,
                'stock' => 10,
                'image' => 'images/products/selmer-s80-alto.jpg',
            ],
            [
                'category_slug' => 'boquillas',
                'name' => 'Otto Link Tone Edge 7* Saxofón Tenor',
                'slug' => 'otto-link-tone-edge-7-star-tenor',
                'description' => 'Sonido cálido y con cuerpo ideal para jazz y música moderna.',
                'price' => 139.00,
                'stock' => 7,
                'image' => 'images/products/otto-link-tenor.jpg',
            ],
            [
                'category_slug' => 'partituras',
                'name' => 'The Real Book Vol. 1 (6ª Edición en Do)',
                'slug' => 'real-book-vol-1-do',
                'description' => 'Recopilación imprescindible de estándares de jazz con cifrado armónico.',
                'price' => 42.00,
                'stock' => 22,
                'image' => 'images/products/real-book-1.jpg',
            ],
            [
                'category_slug' => 'partituras',
                'name' => 'Klosé - Método Completo para Clarinete',
                'slug' => 'klose-metodo-completo-clarinete',
                'description' => 'Ejercicios técnicos diarios, escalas y estudios progresivos.',
                'price' => 28.50,
                'stock' => 14,
                'image' => 'images/products/klose-clarinete.jpg',
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Atril Plegable König & Meyer 100/1',
                'slug' => 'atril-plegable-km-100-1',
                'description' => 'Atril robusto de acero ligero con funda de transporte.',
                'price' => 24.95,
                'stock' => 25,
                'image' => 'images/products/atril-km.jpg',
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Arnés Neotech Soft Sax Strap',
                'slug' => 'arnes-neotech-soft-sax',
                'description' => 'Correa ergonómica de neopreno que reduce la fatiga en el cuello.',
                'price' => 26.00,
                'stock' => 30,
                'image' => 'images/products/neotech-strap.jpg',
            ],
        ];

        foreach ($products as $product) {
            $categoryId = $categories->get($product['category_slug']);

            if (! $categoryId) {
                continue;
            }

            Product::updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $product['name'],
                    'slug' => $product['slug'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image' => $product['image'],
                ]
            );
        }
    }
}
