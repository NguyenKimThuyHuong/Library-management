<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder cho bảng nguoi_dung (Người dùng - Độc giả)
 */
class NguoiDungSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $nguoiDungs = [
            // Độc giả mẫu
            [
                'hoTen' => 'Nguyễn Văn An',
                'email' => 'nguyenvanan@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0901234567',
                'diaChi' => '123 Đường Láng, Đống Đa, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subMonths(6),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Trần Thị Bình',
                'email' => 'tranthibinh@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0912345678',
                'diaChi' => '45 Phố Huế, Hai Bà Trưng, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subMonths(5),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Lê Hoàng Cường',
                'email' => 'lehoangcuong@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0923456789',
                'diaChi' => '78 Nguyễn Trãi, Thanh Xuân, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subMonths(4),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Phạm Minh Dũng',
                'email' => 'phamminhdung@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0934567890',
                'diaChi' => '12 Cầu Giấy, Cầu Giấy, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subMonths(3),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Hoàng Thị Hà',
                'email' => 'hoangthiha@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0945678901',
                'diaChi' => '56 Hoàng Quốc Việt, Bắc Từ Liêm, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subMonths(2),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Vũ Đình Giang',
                'email' => 'vudinhgiang@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0956789012',
                'diaChi' => '90 Trần Duy Hưng, Cầu Giấy, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subMonths(1),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Đỗ Thanh Huyền',
                'email' => 'dothanhuyen@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0967890123',
                'diaChi' => '34 Kim Mã, Ba Đình, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subWeeks(3),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Bùi Quang Khải',
                'email' => 'buiquangkhai@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0978901234',
                'diaChi' => '67 Tây Sơn, Đống Đa, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subWeeks(2),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Ngô Thị Lan',
                'email' => 'ngothilan@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0989012345',
                'diaChi' => '23 Lê Duẩn, Hoàn Kiếm, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subWeeks(1),
                'trangThai' => true,
            ],
            [
                'hoTen' => 'Đinh Văn Minh',
                'email' => 'dinhvanminh@gmail.com',
                'matKhau' => Hash::make('123456'),
                'soDienThoai' => '0990123456',
                'diaChi' => '89 Giải Phóng, Hoàng Mai, Hà Nội',
                'vaiTro' => 'reader',
                'ngayDangKy' => $now->copy()->subDays(3),
                'trangThai' => true,
            ],
        ];

        // Chỉ insert những email chưa tồn tại
        $existingEmails = DB::table('nguoi_dung')->pluck('email')->toArray();

        foreach ($nguoiDungs as $nd) {
            if (!in_array($nd['email'], $existingEmails)) {
                $nd['created_at'] = $now;
                $nd['updated_at'] = $now;
                DB::table('nguoi_dung')->insert($nd);
            }
        }
    }
}
