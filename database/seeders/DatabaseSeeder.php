<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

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
            AdminSeeder::class,
            DanhMucSeeder::class,
            NguoiDungSeeder::class,
            SachSeeder::class,
            PhieuMuonSeeder::class,
            PhieuTraSeeder::class,
            DatChoSeeder::class,
            PhatSeeder::class,
            ThongBaoSeeder::class,
        ]);
    }
}
