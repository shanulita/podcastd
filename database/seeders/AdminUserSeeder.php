<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        if (! User::where('email', 'admin@podcastde.net')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@podcastde.net',
                'password' => Hash::make('password123'),
            ]);
        }
    }
}
