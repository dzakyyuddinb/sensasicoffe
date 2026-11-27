<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Food
            ['name' => 'Makanan Utama', 'type' => 'food', 'icon' => '🍽️', 'slug' => 'makanan-utama', 'sort_order' => 1],
            ['name' => 'Camilan',        'type' => 'food', 'icon' => '🍟', 'slug' => 'camilan',        'sort_order' => 2],
            ['name' => 'Dessert',        'type' => 'food', 'icon' => '🍰', 'slug' => 'dessert',        'sort_order' => 3],
            // Drink
            ['name' => 'Kopi',           'type' => 'drink', 'icon' => '☕', 'slug' => 'kopi',          'sort_order' => 1],
            ['name' => 'Non-Kopi',       'type' => 'drink', 'icon' => '🥤', 'slug' => 'non-kopi',      'sort_order' => 2],
            ['name' => 'Jus & Segar',    'type' => 'drink', 'icon' => '🍹', 'slug' => 'jus-segar',     'sort_order' => 3],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, ['is_active' => true]));
        }
    }
}
