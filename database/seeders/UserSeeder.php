<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@azimswtr.com'],
            [
                'name'     => 'Super Admin',
                // 'username' => 'admin',
                'brand_id' => null,
                'password' => Hash::make('1144778899'),
            ]
        );

        $admin->assignRole('Admin');
    }
}
