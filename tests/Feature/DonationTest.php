<?php

namespace Tests\Feature;

use App\Jobs\ProcessDonation;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function authenticated_user_can_create_a_donation(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $donor = Donor::factory()->create();

        $campaign = Campaign::factory()->create([
            'starts_at' => now()->subDay()->format('Y-m-d'),
            'ends_at' => now()->addDays(10)->format('Y-m-d'),
        ]);

        $payload = [
            'donor_id' => $donor->id,
            'campaign_id' => $campaign->id,
            'amount' => 5000,
            'method' => 'CARD',
        ];

        $response = $this->postJson('/api/donations', $payload);

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'donor_id' => $donor->id,
            'campaign_id' => $campaign->id,
            'amount' => 5000,
            'method' => 'CARD',
        ]);

        $this->assertDatabaseHas('donations', [
            'donor_id' => $donor->id,
            'campaign_id' => $campaign->id,
            'amount' => 5000,
            'method' => 'CARD',
        ]);

        Queue::assertPushed(ProcessDonation::class, function ($job) use ($donor, $campaign) {
            return $job->donation->donor_id === $donor->id &&
                $job->donation->campaign_id === $campaign->id;
        });
    }
}
