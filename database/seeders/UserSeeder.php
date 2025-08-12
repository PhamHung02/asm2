<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bookstore.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Tạo một số user mẫu
        $users = [
            [
                'name' => 'Nguyễn Văn An',
                'email' => 'nguyenvanan@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Trần Thị Bình',
                'email' => 'tranthibinh@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Lê Văn Cường',
                'email' => 'levancuong@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Phạm Thị Dung',
                'email' => 'phamthidung@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Hoàng Văn Em',
                'email' => 'hoangvanem@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Vũ Thị Phương',
                'email' => 'vuthiphuong@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Đặng Văn Giang',
                'email' => 'dangvangiang@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Bùi Thị Hoa',
                'email' => 'buithihoa@example.com',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $userData) {
            User::create(array_merge($userData, ['role' => 'user']));
        }
    }
}

