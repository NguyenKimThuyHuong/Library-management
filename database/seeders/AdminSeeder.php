<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Tạo tài khoản admin mặc định.
     */
    public function run(): void
    {
        NguoiDung::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'hoTen' => 'Quản trị viên',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0900000000',
                'diaChi' => 'Hà Nội',
                'vaiTro' => 'admin',
                'ngayDangKy' => now()->toDateString(),
                'trangThai' => 1,
            ]
        );

        $this->command->info('Tài khoản admin đã sẵn sàng.');
    }
}
