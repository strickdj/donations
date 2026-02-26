<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Donor;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Donor::factory()->count(20)->create();
        Campaign::factory()->count(5)->create();

        $admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret'),
        ]);

        $token = $admin->createToken('admin-token')->plainTextToken;
        $this->command->info("Admin token: {$token}");
    }
}
