<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class InspectUser extends Command
{
    protected $signature = 'surplusbite:inspect-user {email}';
    protected $description = 'Inspect user status and details';

    public function handle(): int
    {
        $email = $this->argument('email');
        $user = User::with(['role', 'verification'])->where('email', $email)->first();

        if (!$user) {
            $this->error("User with email '{$email}' does not exist in the database!");
            $this->line("All existing user emails:");
            foreach (User::select('id', 'name', 'email', 'role_id', 'status')->get() as $u) {
                $this->line("- #{$u->id}: {$u->email} ({$u->name}, role_id: {$u->role_id}, status: {$u->status})");
            }
            return Command::FAILURE;
        }

        $this->info("User Found:");
        $this->line("ID: {$user->id}");
        $this->line("Name: {$user->name}");
        $this->line("Email: {$user->email}");
        $this->line("Role: " . ($user->role?->name ?? 'None') . " (slug: " . ($user->role?->slug ?? 'None') . ")");
        $this->line("Status: {$user->status}");
        $this->line("Email Verified At: " . ($user->email_verified_at ? $user->email_verified_at->toDateTimeString() : 'NULL'));
        $this->line("Created At: " . ($user->created_at ? $user->created_at->toDateTimeString() : 'NULL'));
        $this->line("Updated At: " . ($user->updated_at ? $user->updated_at->toDateTimeString() : 'NULL'));
        $this->line("Verification Record: " . ($user->verification ? "Exists (Status: {$user->verification->status})" : "None"));
        $this->line("Is Verified Attribute: " . ($user->is_verified ? 'YES' : 'NO'));

        $this->line("--- Testing Auth::attempt ---");
        $attemptSuccess = \Illuminate\Support\Facades\Auth::attempt([
            'email' => $email,
            'password' => 'Password@123'
        ]);
        $this->line("Auth::attempt with 'Password@123': " . ($attemptSuccess ? "SUCCESS" : "FAILED"));

        return Command::SUCCESS;
    }
}
