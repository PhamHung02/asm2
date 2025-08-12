<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo tài khoản admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bookstore.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'phone' => '0123456789',
            'address' => '123 Admin Street'
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@bookstore.com');
        $this->command->info('Password: 123456');
    }
}
