<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Sử dụng updateOrInsert để tránh lỗi duplicate
        DB::table('nguoi_dung')->updateOrInsert(
            ['email' => 'admin@gmail.com'], // Điều kiện tìm
            [
                'hoTen' => 'Quản trị viên',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0900000000',
                'diaChi' => 'Hà Nội',
                'vaiTro' => 'admin',
                'ngayDangKy' => now()->toDateString(),
                'trangThai' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
