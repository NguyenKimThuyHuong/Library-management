<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder cho bảng nguoi_dung (Người dùng - Độc giả).
 */
class NguoiDungSeeder extends Seeder
{
    /**
     * Tạo 10 độc giả mẫu.
     */
    public function run(): void
    {
        $now = now();

        $nguoiDungs = [
            [
                'hoTen' => 'Nguyễn Văn An',
                'email' => 'nguyenvanan@gmail.com',
                'soDienThoai' => '0901234567',
                'diaChi' => '123 Đường Láng, Đống Đa, Hà Nội',
                'ngayDangKy' => $now->copy()->subMonths(6),
            ],
            [
                'hoTen' => 'Trần Thị Bình',
                'email' => 'tranthibinh@gmail.com',
                'soDienThoai' => '0912345678',
                'diaChi' => '45 Phố Huế, Hai Bà Trưng, Hà Nội',
                'ngayDangKy' => $now->copy()->subMonths(5),
            ],
            [
                'hoTen' => 'Lê Hoàng Cường',
                'email' => 'lehoangcuong@gmail.com',
                'soDienThoai' => '0923456789',
                'diaChi' => '78 Nguyễn Trãi, Thanh Xuân, Hà Nội',
                'ngayDangKy' => $now->copy()->subMonths(4),
            ],
            [
                'hoTen' => 'Phạm Minh Dũng',
                'email' => 'phamminhdung@gmail.com',
                'soDienThoai' => '0934567890',
                'diaChi' => '12 Cầu Giấy, Cầu Giấy, Hà Nội',
                'ngayDangKy' => $now->copy()->subMonths(3),
            ],
            [
                'hoTen' => 'Hoàng Thị Hà',
                'email' => 'hoangthiha@gmail.com',
                'soDienThoai' => '0945678901',
                'diaChi' => '56 Hoàng Quốc Việt, Bắc Từ Liêm, Hà Nội',
                'ngayDangKy' => $now->copy()->subMonths(2),
            ],
            [
                'hoTen' => 'Vũ Đình Giang',
                'email' => 'vudinhgiang@gmail.com',
                'soDienThoai' => '0956789012',
                'diaChi' => '90 Trần Duy Hưng, Cầu Giấy, Hà Nội',
                'ngayDangKy' => $now->copy()->subMonths(1),
            ],
            [
                'hoTen' => 'Đỗ Thanh Huyền',
                'email' => 'dothanhuyen@gmail.com',
                'soDienThoai' => '0967890123',
                'diaChi' => '34 Kim Mã, Ba Đình, Hà Nội',
                'ngayDangKy' => $now->copy()->subWeeks(3),
            ],
            [
                'hoTen' => 'Bùi Quang Khải',
                'email' => 'buiquangkhai@gmail.com',
                'soDienThoai' => '0978901234',
                'diaChi' => '67 Tây Sơn, Đống Đa, Hà Nội',
                'ngayDangKy' => $now->copy()->subWeeks(2),
            ],
            [
                'hoTen' => 'Ngô Thị Lan',
                'email' => 'ngothilan@gmail.com',
                'soDienThoai' => '0989012345',
                'diaChi' => '23 Lê Duẩn, Hoàn Kiếm, Hà Nội',
                'ngayDangKy' => $now->copy()->subWeeks(1),
            ],
            [
                'hoTen' => 'Đinh Văn Minh',
                'email' => 'dinhvanminh@gmail.com',
                'soDienThoai' => '0990123456',
                'diaChi' => '89 Giải Phóng, Hoàng Mai, Hà Nội',
                'ngayDangKy' => $now->copy()->subDays(3),
            ],
        ];

        $count = 0;
        foreach ($nguoiDungs as $nd) {
            NguoiDung::firstOrCreate(
                ['email' => $nd['email']],
                array_merge($nd, [
                    'matKhau' => Hash::make('123456'),
                    'vaiTro' => 'reader',
                    'trangThai' => true,
                ])
            );
            $count++;
        }

        $this->command->info("Đã tạo {$count} độc giả.");
    }
}
