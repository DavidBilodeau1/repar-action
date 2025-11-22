<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@repar-action.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_approved' => true,
            'approved_at' => now(),
            'email_verified_at' => now(),
        ]);
    }
}
