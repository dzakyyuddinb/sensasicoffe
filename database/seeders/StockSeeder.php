<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        Menu::with('category')->get()->each(function ($m) {
            $m->update([
                'stock' => 50,
                'stock_unit' => $m->category->type === 'drink' ? 'gelas' : 'porsi',
            ]);
        });
    }
}
