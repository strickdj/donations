<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class DonorTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function authenticated_user_can_create_a_donor()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'name' => 'Test Donor',
            'email' => 'donor@example.com',
            'phone' => '555-1234',
        ];

        $response = $this->postJson('/api/donors', $payload);

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'name' => 'Test Donor',
            'email' => 'donor@example.com',
            'phone' => '555-1234',
        ]);

        $this->assertDatabaseHas('donors', [
            'email' => 'donor@example.com',
            'name' => 'Test Donor',
        ]);
    }

    #[Test]
    public function cannot_create_donor_with_invalid_data()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Missing required 'name' and invalid email
        $payload = [
            'email' => 'not-an-email',
        ];

        $response = $this->postJson('/api/donors', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email']);
    }

    #[Test]
    public function guest_cannot_create_donor()
    {
        $payload = [
            'name' => 'Test Donor',
            'email' => 'donor@example.com',
        ];

        $response = $this->postJson('/api/donors', $payload);

        $response->assertStatus(401);
    }
}
