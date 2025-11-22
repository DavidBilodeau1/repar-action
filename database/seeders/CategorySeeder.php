<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name_en' => 'Electronics', 'name_fr' => 'Électronique'],
            ['name_en' => 'Furniture', 'name_fr' => 'Meubles'],
            ['name_en' => 'Appliances', 'name_fr' => 'Électroménagers'],
            ['name_en' => 'Clothing', 'name_fr' => 'Vêtements'],
            ['name_en' => 'Toys', 'name_fr' => 'Jouets'],
            ['name_en' => 'Tools', 'name_fr' => 'Outils'],
            ['name_en' => 'Bicycles', 'name_fr' => 'Vélos'],
            ['name_en' => 'Other', 'name_fr' => 'Autre'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
