<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CampaignTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_all_campaigns(): void
    {
        $campaigns = Campaign::factory()->count(3)->create();

        $response = $this->getJson('/api/campaigns');

        $response->assertStatus(200);

        foreach ($campaigns as $campaign) {
            $response->assertJsonFragment([
                'id' => $campaign->id,
                'name' => $campaign->name,
                'goal_amount' => $campaign->goal_amount,
            ]);
        }
    }

    #[Test]
    public function authenticated_user_can_create_a_campaign(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'name' => 'Holiday Fundraiser',
            'goal_amount' => 50000, // in cents
            'starts_at' => now()->addDay()->format('Y-m-d'),
            'ends_at' => now()->addDays(30)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/campaigns', $payload);

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'name' => 'Holiday Fundraiser',
            'goal_amount' => 50000,
            'starts_at' => $payload['starts_at'],
            'ends_at' => $payload['ends_at'],
        ]);

        $this->assertDatabaseHas('campaigns', [
            'name' => 'Holiday Fundraiser',
            'goal_amount' => 50000,
            'starts_at' => $payload['starts_at'],
            'ends_at' => $payload['ends_at'],
        ]);
    }

    #[Test]
    public function authenticated_user_can_update_a_campaign(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $campaign = Campaign::factory()->create([
            'name' => 'Original Campaign',
            'goal_amount' => 100000,
            'starts_at' => now()->addDay()->format('Y-m-d'),
            'ends_at' => now()->addDays(30)->format('Y-m-d'),
        ]);

        $payload = [
            'name' => 'Updated Campaign Name',
            'goal_amount' => 150000,
            'starts_at' => now()->addDays(2)->format('Y-m-d'),
            'ends_at' => now()->addDays(40)->format('Y-m-d'),
        ];

        $response = $this->patchJson("/api/campaigns/{$campaign->id}", $payload);

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'id' => $campaign->id,
            'name' => 'Updated Campaign Name',
            'goal_amount' => 150000,
            'starts_at' => $payload['starts_at'],
            'ends_at' => $payload['ends_at'],
        ]);

        $this->assertDatabaseHas('campaigns', [
            'id' => $campaign->id,
            'name' => 'Updated Campaign Name',
            'goal_amount' => 150000,
            'starts_at' => $payload['starts_at'],
            'ends_at' => $payload['ends_at'],
        ]);
    }

    #[Test]
    public function it_returns_a_campaign_by_id(): void
    {
        $campaign = Campaign::factory()->create([
            'name' => 'Spring Fundraiser',
            'goal_amount' => 50000,
            'starts_at' => now()->addDay()->format('Y-m-d'),
            'ends_at' => now()->addDays(30)->format('Y-m-d'),
        ]);

        $response = $this->getJson("/api/campaigns/{$campaign->id}");

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'id' => $campaign->id,
            'name' => 'Spring Fundraiser',
            'goal_amount' => 50000,
            'starts_at' => $campaign->starts_at->format('Y-m-d'),
            'ends_at' => $campaign->ends_at->format('Y-m-d'),
        ]);
    }


    #[Test]
    public function authenticated_user_can_delete_a_campaign(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $campaign = Campaign::factory()->create([
            'name' => 'To Be Deleted',
            'goal_amount' => 75000,
            'starts_at' => now()->addDay()->format('Y-m-d'),
            'ends_at' => now()->addDays(30)->format('Y-m-d'),
        ]);

        $response = $this->deleteJson("/api/campaigns/{$campaign->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('campaigns', [
            'id' => $campaign->id,
        ]);
    }
}
