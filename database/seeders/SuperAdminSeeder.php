<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent creating if one already exists
        if (User::where('role', 'super_admin')->exists()) {
            return;
        }

        User::create([
            'name' => 'Super Admin',
            'email' => 'gazialamin96@gmail.com',
            'phone' => '+8801773754462',
            'role' => 'super_admin',
            'status' => 'active',
            'email_verified_at' => now(),
            'password' => Hash::make('Gma1022167@'),
        ]);
    }
}