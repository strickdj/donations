<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     * @throws \DateMalformedStringException
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $end = (clone $start)->modify('+1 month');

        return [
            'name' => $this->faker->words(2, true).' Campaign',
            'goal_amount' => $this->faker->numberBetween(5000, 100000),
            'starts_at' => $start,
            'ends_at' => $end,
            'current_total' => 0,
        ];
    }
}
