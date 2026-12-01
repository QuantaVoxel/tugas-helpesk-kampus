<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the default helpdesk staff account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kampus.test'],
            [
                'name' => 'Administrator Helpdesk',
                'role_label' => 'Petugas Helpdesk',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );
    }
}
