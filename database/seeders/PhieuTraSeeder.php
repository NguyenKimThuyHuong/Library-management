<?php

namespace Database\Seeders;

use App\Models\PhieuMuonChiTiet;
use App\Models\PhieuTra;
use Illuminate\Database\Seeder;

/**
 * Seeder cho bảng phieu_tra (Phiếu trả sách).
 */
class PhieuTraSeeder extends Seeder
{
    /**
     * Tạo phiếu trả cho các chi tiết phiếu mượn đã trả.
     */
    public function run(): void
    {
        if (PhieuTra::count() > 0) {
            $this->command->info('Phiếu trả đã tồn tại, bỏ qua.');
            return;
        }

        $chiTietsDaTra = PhieuMuonChiTiet::where('trangThaiCT', 'approved')
            ->where('ghiChu', 'return')
            ->whereNotNull('return_date')
            ->get();

        $count = 0;
        foreach ($chiTietsDaTra as $ct) {
            PhieuTra::create([
                'idPhieuMuonChiTiet' => $ct->idPhieuMuonChiTiet,
                'ngayTra' => $ct->return_date,
                'trangThaiXuLy' => 'processed',
                'ghiChu' => 'Đã xử lý trả sách',
            ]);
            $count++;
        }

        $this->command->info("Đã tạo {$count} phiếu trả.");
    }
}
