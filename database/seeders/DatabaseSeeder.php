<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => '',
                'image' => 'assets/img/electronics.png',
            ],
            [
                'name' => 'Marché',
                'description' => '',
                'image' => 'assets\\img\\Marché.png',
            ],
            [
                'name' => 'Biscuits & snacking',
                'description' => '',
                'image' => 'assets/img/Biscuits, snacking.png',
            ],
            [
                'name' => 'Eaux & Boissons',
                'description' => '',
                'image' => 'assets/img/eau.png',
            ],
        ];

        DB::table('categories')->insertOrIgnore($categories);


        for ($i = 1; $i <= 5; $i++) { 
            Product::create([ 
                'name' => "Product $i",  // Correction de la concaténation
                'description' => "This is product number $i", // Correction de la concaténation
                'price' => rand(10, 100), // Prix aléatoire entre 10 et 100
                'quantity' => rand(1, 50), // Quantité aléatoire entre 1 et 50
                'image' => "", // Chemin d'image fictif
                'category_id' => rand(1, 6), // Associe à une catégorie aléatoire
            ]); 
        }
    }
}
