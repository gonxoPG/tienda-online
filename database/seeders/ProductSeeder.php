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
            // Cañas (7)
            [
                'category_slug' => 'canas',
                'name' => 'Vandoren Tradicional Saxofón Alto Nº 2.5 (Caja 10)',
                'slug' => 'vandoren-tradicional-saxofon-alto-25',
                'description' => 'Cañas de corte tradicional con excelente respuesta en todos los registros.',
                'price' => 29.90,
                'stock' => 35,
                'image' => null,
            ],
            [
                'category_slug' => 'canas',
                'name' => 'Vandoren Java Red Saxofón Tenor Nº 3 (Caja 5)',
                'slug' => 'vandoren-java-red-saxofon-tenor-3',
                'description' => 'Corte limado flexible pensado para jazz, funk y música popular.',
                'price' => 24.50,
                'stock' => 19,
                'image' => null,
            ],
            [
                'category_slug' => 'canas',
                'name' => 'Vandoren V12 Clarinete Sib Nº 3.5 (Caja 10)',
                'slug' => 'vandoren-v12-clarinete-sib-35',
                'description' => 'Talón más grueso para un sonido cálido, redondo y con gran proyección.',
                'price' => 34.00,
                'stock' => 24,
                'image' => null,
            ],
            [
                'category_slug' => 'canas',
                'name' => 'Légère Signature Clarinete Sib Nº 3',
                'slug' => 'legere-signature-clarinete-sib-3',
                'description' => 'Caña sintética duradera, lista para tocar sin humedecer.',
                'price' => 36.50,
                'stock' => 18,
                'image' => null,
            ],
            [
                'category_slug' => 'canas',
                'name' => 'D’Addario Reserve Classic Saxofón Soprano Nº 3 (Caja 10)',
                'slug' => 'daddario-reserve-classic-soprano-3',
                'description' => 'Caña de corte clásico con gran estabilidad de afinación.',
                'price' => 27.80,
                'stock' => 12,
                'image' => null,
            ],
            [
                'category_slug' => 'canas',
                'name' => 'Rigotti Gold Jazz Saxofón Alto Nº 2.5 Medium (Caja 10)',
                'slug' => 'rigotti-gold-jazz-saxofon-alto-25m',
                'description' => 'Caña francesa seleccionada a mano, muy brillante y reactiva.',
                'price' => 32.00,
                'stock' => 0,
                'image' => null,
            ],
            [
                'category_slug' => 'canas',
                'name' => 'González Regular Cut Clarinete Bajo Nº 2.5 (Caja 5)',
                'slug' => 'gonzalez-regular-cut-clarinete-bajo-25',
                'description' => 'Caña argentina cultivada sin pesticidas con respuesta equilibrada.',
                'price' => 22.40,
                'stock' => 9,
                'image' => null,
            ],

            // Boquillas (6)
            [
                'category_slug' => 'boquillas',
                'name' => 'Selmer S80 C* Saxofón Alto',
                'slug' => 'selmer-s80-c-star-saxofon-alto',
                'description' => 'Boquilla de ebonita con cámara cuadrada, referente para repertorio clásico.',
                'price' => 145.00,
                'stock' => 10,
                'image' => null,
            ],
            [
                'category_slug' => 'boquillas',
                'name' => 'Otto Link Tone Edge 7* Saxofón Tenor',
                'slug' => 'otto-link-tone-edge-7-star-tenor',
                'description' => 'Sonido cálido y con cuerpo ideal para jazz y música moderna.',
                'price' => 139.00,
                'stock' => 7,
                'image' => null,
            ],
            [
                'category_slug' => 'boquillas',
                'name' => 'Vandoren B40 Clarinete Sib (Tradicional)',
                'slug' => 'vandoren-b40-clarinete-sib',
                'description' => 'Sonido compacto y centrado con facilidad de emisión en todo el registro.',
                'price' => 112.00,
                'stock' => 15,
                'image' => null,
            ],
            [
                'category_slug' => 'boquillas',
                'name' => 'Meyer 5M Ebonita Saxofón Alto',
                'slug' => 'meyer-5m-ebonita-saxofon-alto',
                'description' => 'Clásico versátil para jazz, big band y combos acústicos.',
                'price' => 158.00,
                'stock' => 5,
                'image' => null,
            ],
            [
                'category_slug' => 'boquillas',
                'name' => 'Yamaha 4C Saxofón Tenor',
                'slug' => 'yamaha-4c-saxofon-tenor',
                'description' => 'Boquilla de resina fenólica ideal para estudiantes y nivel inicial.',
                'price' => 38.00,
                'stock' => 26,
                'image' => null,
            ],
            [
                'category_slug' => 'boquillas',
                'name' => 'Bach 3C Trompeta Plateada',
                'slug' => 'bach-3c-trompeta-plateada',
                'description' => 'Copa mediana versátil para orquesta, banda y repertorio solista.',
                'price' => 74.50,
                'stock' => 11,
                'image' => null,
            ],

            // Partituras (6)
            [
                'category_slug' => 'partituras',
                'name' => 'The Real Book Vol. 1 (6ª Edición en Do)',
                'slug' => 'real-book-vol-1-do',
                'description' => 'Recopilación imprescindible de estándares de jazz con cifrado armónico.',
                'price' => 42.00,
                'stock' => 22,
                'image' => null,
            ],
            [
                'category_slug' => 'partituras',
                'name' => 'Klosé - Método Completo para Clarinete',
                'slug' => 'klose-metodo-completo-clarinete',
                'description' => 'Ejercicios técnicos diarios, escalas y estudios progresivos.',
                'price' => 28.50,
                'stock' => 14,
                'image' => null,
            ],
            [
                'category_slug' => 'partituras',
                'name' => 'Marcel Mule - 48 Estudios según Ferling (Saxofón)',
                'slug' => 'marcel-mule-48-estudios-ferling',
                'description' => 'Estudios clásicos de técnica, fraseo y afinación para saxofón.',
                'price' => 26.90,
                'stock' => 16,
                'image' => null,
            ],
            [
                'category_slug' => 'partituras',
                'name' => 'Arban - Método Completo para Trompeta',
                'slug' => 'arban-metodo-completo-trompeta',
                'description' => 'Referencia histórica para articulación, flexibilidad y técnica.',
                'price' => 39.00,
                'stock' => 8,
                'image' => null,
            ],
            [
                'category_slug' => 'partituras',
                'name' => 'J.S. Bach - Suites para Violonchelo transcritas para Saxofón',
                'slug' => 'bach-suites-transcritas-saxofon',
                'description' => 'Edición revisada para estudio de articulación y control de aire.',
                'price' => 23.00,
                'stock' => 13,
                'image' => null,
            ],
            [
                'category_slug' => 'partituras',
                'name' => 'Lennie Niehaus - Jazz Conception for Saxophone',
                'slug' => 'lennie-niehaus-jazz-conception',
                'description' => 'Estudios de fraseo swing y lectura rítmica para saxofonistas.',
                'price' => 21.50,
                'stock' => 0,
                'image' => null,
            ],

            // Accesorios (7)
            [
                'category_slug' => 'accesorios',
                'name' => 'Atril Plegable König & Meyer 100/1',
                'slug' => 'atril-plegable-km-100-1',
                'description' => 'Atril robusto de acero ligero con funda de transporte.',
                'price' => 24.95,
                'stock' => 25,
                'image' => null,
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Arnés Neotech Soft Sax Strap',
                'slug' => 'arnes-neotech-soft-sax',
                'description' => 'Correa ergonómica de neopreno que reduce la fatiga en el cuello.',
                'price' => 26.00,
                'stock' => 30,
                'image' => null,
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Abrazadera BG L11 Tradition Dorada Saxofón Alto',
                'slug' => 'abrazadera-bg-l11-tradition-alto',
                'description' => 'Abrazadera metálica de respuesta directa con boquillero incluido.',
                'price' => 89.00,
                'stock' => 6,
                'image' => null,
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Estuche Guarda Cañas Vandoren Hygro (6 cañas)',
                'slug' => 'estuche-guarda-canas-vandoren-hygro',
                'description' => 'Mantiene la humedad controlada para evitar alabeos en las cañas.',
                'price' => 31.50,
                'stock' => 17,
                'image' => null,
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Gamuzas Limpiadoras BG A30A para Saxofón Alto',
                'slug' => 'gamuza-limpiadora-bg-a30a-alto',
                'description' => 'Microfibra absorbente con cordón lastrado para secar el cuerpo.',
                'price' => 15.90,
                'stock' => 40,
                'image' => null,
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Afinador Metrónomo Korg TM-70T',
                'slug' => 'afinador-metronomo-korg-tm-70t',
                'description' => 'Afinador cromático y metrónomo simultáneos con función de transposición.',
                'price' => 34.90,
                'stock' => 21,
                'image' => null,
            ],
            [
                'category_slug' => 'accesorios',
                'name' => 'Grasa para Corcho Vandoren (Tubo)',
                'slug' => 'grasa-corcho-vandoren-tubo',
                'description' => 'Lubrica y protege el corcho del tudel facilitando el montaje de la boquilla.',
                'price' => 4.50,
                'stock' => 60,
                'image' => null,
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
