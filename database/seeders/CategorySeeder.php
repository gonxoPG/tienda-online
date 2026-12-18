<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cañas',
                'slug' => 'canas',
                'description' => 'Cañas naturales y sintéticas para clarinete, saxofón y otros instrumentos de lengüeta.',
            ],
            [
                'name' => 'Boquillas',
                'slug' => 'boquillas',
                'description' => 'Boquillas de ebonita, metal y cristal para viento madera y viento metal.',
            ],
            [
                'name' => 'Partituras',
                'slug' => 'partituras',
                'description' => 'Métodos de estudio, repertorio clásico, jazz y música moderna.',
            ],
            [
                'name' => 'Accesorios',
                'slug' => 'accesorios',
                'description' => 'Atriles, arneses, limpiadores, abrazaderas y cuidado del instrumento.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
