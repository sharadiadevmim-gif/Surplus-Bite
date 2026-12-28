<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'id' => 1,
                'name' => 'Cooked Meals',
                'slug' => 'cooked-meals',
                'description' => 'Prepared dishes from restaurants, banquets, and caterers',
                'icon' => 'bi-egg-fried',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Bakery & Bread',
                'slug' => 'bakery-bread',
                'description' => 'Bread, pastries, cakes, and surplus baked items',
                'icon' => 'bi-cake2',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Fresh Fruits & Vegetables',
                'slug' => 'fresh-produce',
                'description' => 'Fresh farm produce, surplus fruits, and raw vegetables',
                'icon' => 'bi-apple',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Packaged & Canned Goods',
                'slug' => 'packaged-canned',
                'description' => 'Sealed shelf-stable items, dry groceries, and cans',
                'icon' => 'bi-box-seam',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Dairy & Refrigerated',
                'slug' => 'dairy-refrigerated',
                'description' => 'Milk, yogurt, cheese, and chilled perishables',
                'icon' => 'bi-cup-straw',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'name' => 'Beverages',
                'slug' => 'beverages',
                'description' => 'Juices, bottled water, tea, and non-alcoholic drinks',
                'icon' => 'bi-cup-hot',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('food_categories')->upsert($categories, ['slug'], ['name', 'description', 'icon', 'is_active', 'updated_at']);
    }
}
