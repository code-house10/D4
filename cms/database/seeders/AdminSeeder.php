<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Create default admin user.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@d4cms.local'],
            [
                'name' => 'مدير الموقع',
                'email' => 'admin@d4cms.local',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
