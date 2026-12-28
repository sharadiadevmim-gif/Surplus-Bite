<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'id' => 1,
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Full platform management, verification approvals, dispute resolution, analytics',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Food Donor',
                'slug' => 'donor',
                'description' => 'Restaurants, supermarkets, bakeries, individuals who list surplus food',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'NGO / Charity',
                'slug' => 'ngo',
                'description' => 'Verified charitable organizations, food banks, and shelters claiming donations',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Volunteer',
                'slug' => 'volunteer',
                'description' => 'Community drivers and food rescuers handling food pickup and delivery',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('roles')->upsert($roles, ['slug'], ['name', 'description', 'updated_at']);
    }
}
