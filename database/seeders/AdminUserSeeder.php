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
        User::updateOrCreate(
            ['mobile' => '09111111111'],
            [
                'name' => 'Admin Level 1',
                'mobile' => '09111111111',
                'password' => Hash::make('admin'),
                'role' => 'admin_level1',
            ]
        );

        // مدیر سطح ۲
        User::updateOrCreate(
            ['mobile' => '09122222222'],
            [
                'name' => 'Admin Level 2',
                'mobile' => '09122222222',
                'password' => Hash::make('admin'),
                'role' => 'admin_level2',
            ]);
    }
}
