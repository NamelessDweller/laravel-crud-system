<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'qxit@quantumx.com'],
            [
                'name' => 'QX IT Admin',
                'password' => Hash::make('interview@qxit'),
                'email_verified_at' => now(),
            ]
        );
    }
}
