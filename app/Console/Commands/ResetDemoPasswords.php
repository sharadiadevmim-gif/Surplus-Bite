<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetDemoPasswords extends Command
{
    protected $signature = 'surplusbite:reset-passwords';
    protected $description = 'Resets all demo user accounts to Password@123';

    public function handle(): int
    {
        $password = Hash::make('Password@123');

        $emails = [
            'admin@surplusbite.org',
            'donor@grandplaza.com',
            'ngo@hopefoodbank.org',
            'volunteer@surplusbite.org',
        ];

        $updated = User::whereIn('email', $emails)->update(['password' => $password]);

        $this->info("Successfully reset passwords for {$updated} demo accounts to 'Password@123'!");

        return Command::SUCCESS;
    }
}
