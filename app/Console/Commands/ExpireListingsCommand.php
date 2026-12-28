<?php

namespace App\Console\Commands;

use App\Services\ListingExpiryService;
use Illuminate\Console\Command;

class ExpireListingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'surplusbite:expire-listings';

    /**
     * The console command description.
     */
    protected $description = 'Scan available food listings and automatically mark overdue ones as expired (Feature 4)';

    /**
     * Execute the console command.
     */
    public function handle(ListingExpiryService $service): int
    {
        $this->info('[' . now()->toDateTimeString() . '] Starting surplus food listing expiry sweep...');

        $result = $service->expireOverdueListings();

        if ($result['expired_count'] === 0) {
            $this->line('<fg=gray>No overdue food listings found. All available listings are within their validity windows.</>');
            return Command::SUCCESS;
        }

        $this->info("Successfully expired {$result['expired_count']} overdue listing(s): " . implode(', ', array_map(fn($id) => "#{$id}", $result['expired_ids'])));

        if ($result['rejected_claims_count'] > 0) {
            $this->warn("Auto-rejected {$result['rejected_claims_count']} pending claim(s) associated with expired listings.");
        }

        return Command::SUCCESS;
    }
}
