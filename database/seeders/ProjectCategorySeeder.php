<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'events', 'name' => ['fr' => 'Événements', 'en' => 'Events']],
            ['slug' => 'training', 'name' => ['fr' => 'Formation', 'en' => 'Training']],
            ['slug' => 'communication', 'name' => ['fr' => 'Communication', 'en' => 'Communication']],
            ['slug' => 'promotional-products', 'name' => ['fr' => 'Produits promotionnels', 'en' => 'Promotional Products']],
        ];

        foreach ($categories as $i => $category) {
            ProjectCategory::updateOrCreate(['slug' => $category['slug']], $category + ['sort_order' => $i + 1]);
        }
    }
}
