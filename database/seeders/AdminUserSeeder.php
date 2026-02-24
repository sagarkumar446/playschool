<?php

namespace Database\Seeders;

use App\Models\User;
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
            ['email' => 'admin@playschool.test'],
            [
                'name' => 'Playschool Admin',
                'password' => Hash::make('Admin@123'),
                'is_admin' => true,
            ]
        );
    }
}
