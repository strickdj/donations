<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\Donor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Campaign>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donor_id' => Donor::factory(),
            'campaign_id' => Campaign::factory(),
            'amount' => $this->faker->numberBetween(100, 50000),
            'method' => $this->faker->randomElement(['CARD', 'CHECK', 'CASH']),
            'received_at' => now()->subDays(rand(0, 60)),
            'updated_at' => now(),
        ];
    }

    /**
     * State for donations without a campaign
     */
    public function withoutCampaign(): static
    {
        return $this->state(fn () => [
            'campaign_id' => null,
        ]);
    }
}
