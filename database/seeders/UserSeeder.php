<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
        ['email' => 'admin@pwa.rs'],
        [
            'name' => 'Admin',
            'password' => Hash::make('admin'),
            'role_id' => 1,
        ]
    );

    User::firstOrCreate(
        ['email' => 'user@pwa.rs'],
        [
            'name' => 'User',
            'password' => Hash::make('user'),
            'role_id' => 2,
        ]
        
    );
     User::firstOrCreate(
        ['email' => 'editor@pwa.rs'],
        [
            'name' => 'Editor',
            'password' => Hash::make('editor'),
            'role_id' => 3,
        ]
        
    );

    }
}
