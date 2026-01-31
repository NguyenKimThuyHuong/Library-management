<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder cho bảng phieu_tra (Phiếu trả sách)
 */
class PhieuTraSeeder extends Seeder
{
    public function run(): void
    {
        // Bỏ qua nếu đã có dữ liệu
        if (DB::table('phieu_tra')->count() > 0) {
            return;
        }

        $now = now();

        // Lấy các chi tiết phiếu mượn đã trả
        $chiTietsDaTra = DB::table('phieu_muon_chi_tiet')
            ->where('trangThaiCT', 'returned')
            ->whereNotNull('return_date')
            ->get();

        $phieuTras = [];

        foreach ($chiTietsDaTra as $ct) {
            $phieuTras[] = [
                'idPhieuMuonChiTiet' => $ct->idPhieuMuonChiTiet,
                'ngayTra' => $ct->return_date,
                'trangThaiXuLy' => 'processed',
                'ghiChu' => 'Đã xử lý trả sách',
                'created_at' => $ct->return_date,
                'updated_at' => $ct->return_date,
            ];
        }

        if (!empty($phieuTras)) {
            DB::table('phieu_tra')->insert($phieuTras);
        }
    }
}
