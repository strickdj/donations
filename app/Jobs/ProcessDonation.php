<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ProcessDonation implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Donation $donation) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->donation->campaign_id) {
            $total = Donation::where('campaign_id', $this->donation->campaign_id)
                ->sum('amount');

            Campaign::where('id', $this->donation->campaign_id)
                ->update(['current_total' => $total]);
        }

        DB::table('donation_events')->insert([
            'donation_id' => $this->donation->id,
            'type' => 'CREATED',
            'created_at' => now(),
        ]);
    }
}
