<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DietaryTagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'Vegetarian', 'slug' => 'vegetarian', 'description' => 'Contains no meat or seafood'],
            ['name' => 'Vegan', 'slug' => 'vegan', 'description' => 'Contains 100% plant-based ingredients'],
            ['name' => 'Halal', 'slug' => 'halal', 'description' => 'Prepared in accordance with Islamic dietary law'],
            ['name' => 'Kosher', 'slug' => 'kosher', 'description' => 'Prepared in accordance with Jewish dietary law'],
            ['name' => 'Gluten-Free', 'slug' => 'gluten-free', 'description' => 'Contains no wheat, barley, or rye'],
            ['name' => 'Dairy-Free', 'slug' => 'dairy-free', 'description' => 'Contains no milk or dairy products'],
            ['name' => 'Nut-Free', 'slug' => 'nut-free', 'description' => 'Free from tree nuts and peanuts'],
        ];

        foreach ($tags as $tag) {
            DB::table('dietary_tags')->updateOrInsert(
                ['slug' => $tag['slug']],
                array_merge($tag, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
