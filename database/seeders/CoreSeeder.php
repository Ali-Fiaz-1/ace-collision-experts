<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the one staff login Ace Collision Experts needs: an admin account
 * that can sign in to /admin/contact-messages to read website contact form
 * submissions. Change the password immediately after the first login.
 */
class CoreSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@acecollisionexperts.com'],
            [
                'name' => 'Ace Collision Experts',
                'role' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
