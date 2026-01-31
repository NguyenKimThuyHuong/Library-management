<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * Thứ tự seeder tuân theo ràng buộc FK:
     * 1. AdminSeeder - Tạo tài khoản admin
     * 2. DanhMucSeeder - Danh mục sách (không FK)
     * 3. NguoiDungSeeder - Độc giả (không FK)
     * 4. SachSeeder - Sách (FK: danh_muc)
     * 5. PhieuMuonSeeder - Phiếu mượn + chi tiết (FK: nguoi_dung, sach)
     * 6. PhieuTraSeeder - Phiếu trả (FK: phieu_muon_chi_tiet)
     * 7. DatChoSeeder - Đặt chỗ sách (FK: nguoi_dung, sach)
     * 8. PhatSeeder - Phạt (FK: phieu_tra, phieu_muon_chi_tiet, nguoi_dung)
     * 9. ThongBaoSeeder - Thông báo (FK: nhiều bảng)
     */
    public function run(): void
    {
        $this->call([
            // Tài khoản admin
            AdminSeeder::class,

            // Dữ liệu cơ sở (không FK)
            DanhMucSeeder::class,
            NguoiDungSeeder::class,

            // Sách (phụ thuộc danh_muc)
            SachSeeder::class,

            // Nghiệp vụ mượn/trả (phụ thuộc nguoi_dung, sach)
            PhieuMuonSeeder::class,
            PhieuTraSeeder::class,

            // Đặt chỗ (phụ thuộc nguoi_dung, sach)
            DatChoSeeder::class,

            // Phạt (phụ thuộc phieu_tra, phieu_muon_chi_tiet, nguoi_dung)
            PhatSeeder::class,

            // Thông báo (phụ thuộc tất cả các bảng trên)
            ThongBaoSeeder::class,
        ]);
    }
}
