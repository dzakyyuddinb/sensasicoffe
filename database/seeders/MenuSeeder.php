<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // Makanan Utama
            ['category' => 'makanan-utama', 'name' => 'Nasi Goreng Spesial',    'price' => 35000, 'desc' => 'Nasi goreng dengan telur, ayam, dan sayuran segar'],
            ['category' => 'makanan-utama', 'name' => 'Mie Goreng Café',        'price' => 30000, 'desc' => 'Mie goreng spesial dengan topping sesuai selera'],
            ['category' => 'makanan-utama', 'name' => 'Ayam Bakar',             'price' => 45000, 'desc' => 'Ayam bakar bumbu kecap dengan nasi dan lalapan'],
            ['category' => 'makanan-utama', 'name' => 'Sandwich Club',          'price' => 38000, 'desc' => 'Roti bakar isi daging, telur, keju, dan sayuran'],
            // Camilan
            ['category' => 'camilan', 'name' => 'French Fries',                 'price' => 20000, 'desc' => 'Kentang goreng crispy dengan saus pilihan'],
            ['category' => 'camilan', 'name' => 'Nugget Ayam',                  'price' => 22000, 'desc' => '8 pcs nugget ayam crispy dengan mayo'],
            ['category' => 'camilan', 'name' => 'Roti Bakar Coklat Keju',       'price' => 18000, 'desc' => 'Roti bakar dengan topping coklat dan keju leleh'],
            // Dessert
            ['category' => 'dessert', 'name' => 'Ice Cream Sundae',             'price' => 25000, 'desc' => 'Es krim 2 scoop dengan topping sirup dan wafer'],
            ['category' => 'dessert', 'name' => 'Brownies Coklat',              'price' => 22000, 'desc' => 'Brownies hangat dengan taburan gula halus'],
            // Kopi
            ['category' => 'kopi', 'name' => 'Espresso',                        'price' => 20000, 'desc' => 'Single shot espresso, bold dan intense'],
            ['category' => 'kopi', 'name' => 'Americano',                       'price' => 22000, 'desc' => 'Espresso dengan air panas, bisa hot/iced'],
            ['category' => 'kopi', 'name' => 'Cappuccino',                      'price' => 28000, 'desc' => 'Espresso, steamed milk, dan milk foam yang lembut'],
            ['category' => 'kopi', 'name' => 'Caramel Macchiato',               'price' => 35000, 'desc' => 'Latte dengan sirup vanilla dan drizzle caramel'],
            ['category' => 'kopi', 'name' => 'Es Kopi Susu',                    'price' => 28000, 'desc' => 'Kopi hitam dengan susu segar dan es batu'],
            // Non-Kopi
            ['category' => 'non-kopi', 'name' => 'Matcha Latte',                'price' => 32000, 'desc' => 'Matcha premium Jepang dengan susu segar'],
            ['category' => 'non-kopi', 'name' => 'Teh Tarik',                   'price' => 18000, 'desc' => 'Teh susu khas Malaysia yang creamy'],
            ['category' => 'non-kopi', 'name' => 'Coklat Hangat',               'price' => 25000, 'desc' => 'Hot chocolate rich dan creamy'],
            ['category' => 'non-kopi', 'name' => 'Strawberry Milk',             'price' => 28000, 'desc' => 'Susu segar dengan sirup strawberry'],
            // Jus & Segar
            ['category' => 'jus-segar', 'name' => 'Jus Alpukat',               'price' => 22000, 'desc' => 'Alpukat segar blended dengan susu dan gula'],
            ['category' => 'jus-segar', 'name' => 'Jus Jeruk Segar',           'price' => 18000, 'desc' => 'Jeruk segar peras tanpa pengawet'],
            ['category' => 'jus-segar', 'name' => 'Lemon Tea',                  'price' => 15000, 'desc' => 'Teh segar dengan perasan lemon dan madu'],
        ];

        foreach ($menus as $menuData) {
            $category = Category::where('slug', $menuData['category'])->first();
            if (!$category) continue;

            Menu::create([
                'category_id'  => $category->id,
                'name'         => $menuData['name'],
                'slug'         => Str::slug($menuData['name']),
                'description'  => $menuData['desc'],
                'price'        => $menuData['price'],
                'is_available' => true,
                'is_featured'  => in_array($menuData['name'], ['Nasi Goreng Spesial', 'Cappuccino', 'Es Kopi Susu', 'Matcha Latte']),
            ]);
        }
    }
}
