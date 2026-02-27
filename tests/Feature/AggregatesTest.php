<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AggregatesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_top_5_donors_in_last_30_days(): void
    {
        $donors = Donor::factory()->count(6)->create();

        // Donors 0-4 have donations in last 30 days
        foreach ($donors->take(5) as $index => $donor) {
            Donation::factory()->create([
                'donor_id' => $donor->id,
                'amount' => 1000 * ($index + 1), // Increasing amount
                'received_at' => now()->subDays(5),
            ]);
        }

        // Donor 5 has an old donation (outside 30 days)
        Donation::factory()->create([
            'donor_id' => $donors[5]->id,
            'amount' => 10000,
            'received_at' => now()->subDays(40),
        ]);

        $response = $this->getJson('/api/donors-top');

        $response->assertStatus(200);

        $this->assertCount(5, $response->json());

        $totals = collect($response->json())->pluck('total_donated_cents')->toArray();
        $sortedTotals = $totals;
        rsort($sortedTotals);
        $this->assertEquals($sortedTotals, $totals);

        $donorIds = collect($response->json())->pluck('id')->toArray();
        $this->assertNotContains($donors[5]->id, $donorIds);
    }

    #[Test]
    public function it_returns_total_donated_grouped_by_campaign(): void
    {
        $campaigns = Campaign::factory()->count(6)->create();

        foreach ($campaigns->take(5) as $index => $campaign) {
            Donation::factory()->create([
                'campaign_id' => $campaign->id,
                'amount' => 1000 * ($index + 1),
            ]);
        }

        Donation::factory()->withoutCampaign()->create([
            'amount' => 999999,
        ]);

        $response = $this->getJson('/api/total-by-campaign');

        $response->assertStatus(200);

        $data = $response->json();

        $this->assertCount(5, $data);

        $totals = collect($data)->pluck('total_donated_cents')->toArray();
        $sortedTotals = $totals;
        rsort($sortedTotals);
        $this->assertEquals($sortedTotals, $totals);

        foreach ($data as $row) {
            $this->assertNotNull($row['campaign_id']);
        }
    }
}
