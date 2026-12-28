<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password@123');

        // 1. Administrator
        $adminId = DB::table('users')->insertGetId([
            'role_id' => 1,
            'name' => 'System Administrator',
            'email' => 'admin@surplusbite.org',
            'email_verified_at' => now(),
            'password' => $password,
            'phone' => '+1-800-555-0199',
            'city' => 'Metropolis',
            'latitude' => 40.7128,
            'longitude' => -74.0060,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Verified Donor (e.g., Grand Hotel & Restaurant)
        $donorId = DB::table('users')->insertGetId([
            'role_id' => 2,
            'name' => 'Grand Plaza Hotel Kitchen',
            'email' => 'donor@grandplaza.com',
            'email_verified_at' => now(),
            'password' => $password,
            'phone' => '+1-555-0144',
            'address' => '742 Evergreen Terrace, Suite 100',
            'city' => 'Metropolis',
            'latitude' => 40.7150,
            'longitude' => -74.0020,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('user_verifications')->insert([
            'user_id' => $donorId,
            'organization_name' => 'Grand Plaza Hospitality Inc.',
            'registration_number' => 'FOOD-HYG-2026-9812',
            'document_type' => 'Commercial Food Hygiene Certificate',
            'document_path' => 'verifications/sample_hygiene_cert.pdf',
            'status' => 'approved',
            'verified_by' => $adminId,
            'notes' => 'Commercial license and health inspection verified valid.',
            'verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Verified NGO (e.g., Hope Community Food Bank)
        $ngoId = DB::table('users')->insertGetId([
            'role_id' => 3,
            'name' => 'Hope Community Food Bank',
            'email' => 'ngo@hopefoodbank.org',
            'email_verified_at' => now(),
            'password' => $password,
            'phone' => '+1-555-0188',
            'address' => '120 Charity Lane',
            'city' => 'Metropolis',
            'latitude' => 40.7280,
            'longitude' => -73.9950,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('user_verifications')->insert([
            'user_id' => $ngoId,
            'organization_name' => 'Hope Community Relief Charity',
            'registration_number' => 'NGO-REG-501C3-4412',
            'document_type' => 'Charity Registration Certificate',
            'document_path' => 'verifications/sample_charity_cert.pdf',
            'status' => 'approved',
            'verified_by' => $adminId,
            'notes' => 'Non-profit tax exempt certificate verified.',
            'verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Volunteer (e.g., Alex Rider)
        DB::table('users')->insert([
            'role_id' => 4,
            'name' => 'Alex Rider (Volunteer Driver)',
            'email' => 'volunteer@surplusbite.org',
            'email_verified_at' => now(),
            'password' => $password,
            'phone' => '+1-555-0177',
            'address' => '45 Maple Street',
            'city' => 'Metropolis',
            'latitude' => 40.7200,
            'longitude' => -74.0000,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Newly Registered Donor with Pending Verification (Feature 2 testing)
        $pendingDonorId = DB::table('users')->insertGetId([
            'role_id' => 2,
            'name' => 'Green Earth Bakery & Cafe',
            'email' => 'donor@greenearth.com',
            'email_verified_at' => now(),
            'password' => $password,
            'phone' => '+1-555-0199',
            'address' => '88 Ocean Avenue',
            'city' => 'Metropolis',
            'latitude' => 40.7300,
            'longitude' => -73.9900,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('user_verifications')->insert([
            'user_id' => $pendingDonorId,
            'organization_name' => 'Green Earth Organic Bakery Ltd.',
            'registration_number' => 'BAKERY-LIC-2026-7731',
            'document_type' => 'Food Hygiene / Safety Certificate',
            'document_path' => 'verifications/pending_submission.pdf',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
