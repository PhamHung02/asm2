<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Khoa học',
            'Văn học',
            'Lịch sử',
            'Thiếu nhi',
            'Kinh tế'
        ];
        foreach ($categories as $name) {
            \App\Models\Category::create(['name' => $name]);
        }
    }
}
