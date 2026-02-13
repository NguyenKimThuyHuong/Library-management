<?php

namespace Database\Seeders;

use App\Models\Phat;
use App\Models\PhieuMuonChiTiet;
use App\Models\PhieuTra;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Seeder cho bảng phat (Phạt trả sách trễ).
 */
class PhatSeeder extends Seeder
{
    /**
     * Tạo phạt từ các phiếu trả trễ hạn hoặc dữ liệu mẫu.
     */
    public function run(): void
    {
        if (Phat::count() > 0) {
            $this->command->info('Phạt đã tồn tại, bỏ qua.');
            return;
        }

        $count = 0;

        // Tìm chi tiết phiếu mượn đã trả trễ hạn (return_date > due_date)
        $overdueDetails = PhieuMuonChiTiet::whereNotNull('return_date')
            ->whereColumn('return_date', '>', 'due_date')
            ->with('phieuMuon')
            ->get();

        if ($overdueDetails->isNotEmpty()) {
            // Tạo phạt từ các bản ghi trễ hạn thực tế
            foreach ($overdueDetails as $index => $detail) {
                $phieuTra = PhieuTra::where('idPhieuMuonChiTiet', $detail->idPhieuMuonChiTiet)->first();
                if (!$phieuTra || !$detail->phieuMuon) {
                    continue;
                }

                $dueDate = Carbon::parse($detail->due_date);
                $returnDate = Carbon::parse($detail->return_date);
                $soNgayTre = $returnDate->diffInDays($dueDate);

                if ($soNgayTre > 0) {
                    Phat::create([
                        'idPhieuTra' => $phieuTra->idPhieuTra,
                        'idPhieuMuonChiTiet' => $detail->idPhieuMuonChiTiet,
                        'idNguoiDung' => $detail->phieuMuon->idNguoiDung,
                        'soNgayTre' => $soNgayTre,
                        'soTienPhat' => $soNgayTre * 5000,
                        'trangThaiThanhToan' => $index % 2 === 0 ? 'paid' : 'unpaid',
                        'ghiChu' => $index % 2 === 0 ? 'Đã thanh toán' : null,
                    ]);
                    $count++;
                }
            }
        } else {
            // Không có bản ghi trễ hạn → tạo dữ liệu mẫu từ phiếu trả có sẵn
            $phieuTras = PhieuTra::with(['phieuMuonChiTiet.phieuMuon'])->limit(3)->get();

            foreach ($phieuTras as $index => $pt) {
                $idNguoiDung = $pt->phieuMuonChiTiet?->phieuMuon?->idNguoiDung;
                if (!$idNguoiDung) {
                    continue;
                }

                $soNgayTre = ($index + 1) * 3; // 3, 6, 9 ngày trễ

                Phat::create([
                    'idPhieuTra' => $pt->idPhieuTra,
                    'idPhieuMuonChiTiet' => $pt->idPhieuMuonChiTiet,
                    'idNguoiDung' => $idNguoiDung,
                    'soNgayTre' => $soNgayTre,
                    'soTienPhat' => $soNgayTre * 5000,
                    'trangThaiThanhToan' => $index === 0 ? 'paid' : 'unpaid',
                    'ghiChu' => $index === 0 ? 'Đã thanh toán tiền mặt' : 'Chờ thanh toán',
                ]);
                $count++;
            }
        }

        $this->command->info("Đã tạo {$count} bản ghi phạt.");
    }
}
