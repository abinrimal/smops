<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Client;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run roles and permissions first
        $this->call(RolesAndPermissionsSeeder::class);

        // Create 10 users and for each user, create one profile + 3 clients
        User::factory(10)->create()->each(function ($user, $index) {
            // Create user profile
            UserProfile::factory()->create([
                'user_id' => $user->id,
            ]);

            // Create 3 clients for each user
            Client::factory(3)->create([
                'user_id' => $user->id,
            ]);

            // Assign a role based on index (just for demo variety)
            if ($index === 0) {
                $user->assignRole('admin');
            } elseif ($index <= 3) {
                $user->assignRole('account');
            } else {
                $user->assignRole('staff');
            }
        });
    }
}
