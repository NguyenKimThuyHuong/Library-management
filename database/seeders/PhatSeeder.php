<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder cho bảng phat (Phạt trả sách trễ)
 */
class PhatSeeder extends Seeder
{
    public function run(): void
    {
        // Bỏ qua nếu đã có dữ liệu
        if (DB::table('phat')->count() > 0) {
            return;
        }

        $now = now();

        // Lấy phiếu trả có trễ hạn (từ phieu_muon_chi_tiet có return_date > due_date)
        $overdueReturns = DB::table('phieu_tra')
            ->join('phieu_muon_chi_tiet', 'phieu_tra.idPhieuMuonChiTiet', '=', 'phieu_muon_chi_tiet.idPhieuMuonChiTiet')
            ->join('phieu_muon', 'phieu_muon_chi_tiet.idPhieuMuon', '=', 'phieu_muon.idPhieuMuon')
            ->whereNotNull('phieu_muon_chi_tiet.return_date')
            ->whereRaw('phieu_muon_chi_tiet.return_date > phieu_muon_chi_tiet.due_date')
            ->select([
                'phieu_tra.idPhieuTra',
                'phieu_muon_chi_tiet.idPhieuMuonChiTiet',
                'phieu_muon.idNguoiDung',
                'phieu_muon_chi_tiet.due_date',
                'phieu_muon_chi_tiet.return_date',
            ])
            ->get();

        // Nếu không có bản ghi trễ hạn, tạo dữ liệu mẫu
        if ($overdueReturns->isEmpty()) {
            // Lấy một số bản ghi phieu_tra để tạo phạt mẫu
            $phieuTras = DB::table('phieu_tra')
                ->join('phieu_muon_chi_tiet', 'phieu_tra.idPhieuMuonChiTiet', '=', 'phieu_muon_chi_tiet.idPhieuMuonChiTiet')
                ->join('phieu_muon', 'phieu_muon_chi_tiet.idPhieuMuon', '=', 'phieu_muon.idPhieuMuon')
                ->select([
                    'phieu_tra.idPhieuTra',
                    'phieu_muon_chi_tiet.idPhieuMuonChiTiet',
                    'phieu_muon.idNguoiDung',
                ])
                ->limit(3)
                ->get();

            $phats = [];
            foreach ($phieuTras as $index => $pt) {
                $soNgayTre = ($index + 1) * 3; // 3, 6, 9 ngày trễ
                $phats[] = [
                    'idPhieuTra' => $pt->idPhieuTra,
                    'idPhieuMuonChiTiet' => $pt->idPhieuMuonChiTiet,
                    'idNguoiDung' => $pt->idNguoiDung,
                    'soNgayTre' => $soNgayTre,
                    'soTienPhat' => $soNgayTre * 5000, // 5000đ/ngày
                    'trangThaiThanhToan' => $index === 0 ? 'paid' : 'unpaid',
                    'ghiChu' => $index === 0 ? 'Đã thanh toán tiền mặt' : 'Chờ thanh toán',
                    'created_at' => $now->copy()->subDays(10 - $index * 2),
                    'updated_at' => $now->copy()->subDays(10 - $index * 2),
                ];
            }

            if (!empty($phats)) {
                DB::table('phat')->insert($phats);
            }
            return;
        }

        // Tạo phạt từ các bản ghi trễ hạn thực tế
        $phats = [];
        foreach ($overdueReturns as $index => $record) {
            $dueDate = \Carbon\Carbon::parse($record->due_date);
            $returnDate = \Carbon\Carbon::parse($record->return_date);
            $soNgayTre = $returnDate->diffInDays($dueDate);

            if ($soNgayTre > 0) {
                $phats[] = [
                    'idPhieuTra' => $record->idPhieuTra,
                    'idPhieuMuonChiTiet' => $record->idPhieuMuonChiTiet,
                    'idNguoiDung' => $record->idNguoiDung,
                    'soNgayTre' => $soNgayTre,
                    'soTienPhat' => $soNgayTre * 5000, // 5000đ/ngày
                    'trangThaiThanhToan' => $index % 2 === 0 ? 'paid' : 'unpaid',
                    'ghiChu' => $index % 2 === 0 ? 'Đã thanh toán' : null,
                    'created_at' => $returnDate,
                    'updated_at' => $returnDate,
                ];
            }
        }

        if (!empty($phats)) {
            DB::table('phat')->insert($phats);
        }
    }
}
