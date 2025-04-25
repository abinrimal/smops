<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Client;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 10 users and for each user, create one profile
        User::factory(10)->create()->each(function ($user) {
            // For each user, create one profile with the corresponding user_id
            UserProfile::factory()->create([
                'user_id' => $user->id,
            ]);

            // Create 3 clients for each user
            Client::factory(3)->create([
                'user_id' => $user->id, // Link multiple clients to the user
            ]);
        });

        

    }
}
