<?php

namespace Tests\Feature;

use App\Models\Donor;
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

    #[Test]
    public function authenticated_user_can_update_a_donor(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $donor = Donor::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
            'phone' => '111-222-3333',
        ]);

        $payload = [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '999-888-7777',
        ];

        $response = $this->patchJson("/api/donors/{$donor->id}", $payload);

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '999-888-7777',
        ]);

        $this->assertDatabaseHas('donors', [
            'id' => $donor->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '999-888-7777',
        ]);
    }

    #[Test]
    public function it_returns_a_donor_by_id(): void
    {
        $donor = Donor::factory()->create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '555-1234',
        ]);

        $response = $this->getJson("/api/donors/{$donor->id}");

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'id' => $donor->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '555-1234',
        ]);
    }

    #[Test]
    public function authenticated_user_can_delete_a_donor(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $donor = Donor::factory()->create([
            'name' => 'To Be Deleted',
            'email' => 'delete@example.com',
            'phone' => '555-9999',
        ]);

        $response = $this->deleteJson("/api/donors/{$donor->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('donors', [
            'id' => $donor->id,
        ]);
    }
}
