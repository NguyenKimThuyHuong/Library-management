<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use App\Models\PhieuMuon;
use App\Models\Sach;
use Illuminate\Database\Seeder;

/**
 * Seeder cho bảng phieu_muon và phieu_muon_chi_tiet (Phiếu mượn).
 */
class PhieuMuonSeeder extends Seeder
{
    /**
     * Tạo 6 phiếu mượn mẫu với các trạng thái khác nhau.
     */
    public function run(): void
    {
        if (PhieuMuon::count() > 0) {
            $this->command->info('Phiếu mượn đã tồn tại, bỏ qua.');
            return;
        }

        $now = now();
        $readers = NguoiDung::where('vaiTro', 'reader')
            ->orderBy('idNguoiDung')
            ->pluck('idNguoiDung')
            ->values();
        $sachs = Sach::orderBy('idSach')
            ->pluck('idSach')
            ->values();

        if ($readers->count() < 6 || $sachs->count() < 13) {
            $this->command->warn('Cần ít nhất 6 độc giả và 13 sách để tạo phiếu mượn mẫu.');
            return;
        }

        // 1. Phiếu mượn: Đã trả (approved + return)
        $pm1 = PhieuMuon::create([
            'idNguoiDung' => $readers->get(0),
            'ngayMuon' => $now->copy()->subDays(30)->toDateString(),
            'hanTra' => $now->copy()->subDays(16)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => 'Đã trả đúng hạn',
        ]);
        $pm1->chiTiets()->create([
            'idSach' => $sachs->get(0),
            'borrow_date' => $now->copy()->subDays(30)->toDateString(),
            'due_date' => $now->copy()->subDays(16)->toDateString(),
            'return_date' => $now->copy()->subDays(20)->toDateString(),
            'trangThaiCT' => 'approved',
            'ghiChu' => 'return',
        ]);

        // 2. Phiếu mượn: Đang mượn (approved + borrow)
        $pm2 = PhieuMuon::create([
            'idNguoiDung' => $readers->get(1),
            'ngayMuon' => $now->copy()->subDays(5)->toDateString(),
            'hanTra' => $now->copy()->addDays(9)->toDateString(),
            'trangThai' => 'pending',
        ]);
        $pm2->chiTiets()->create([
            'idSach' => $sachs->get(5),
            'borrow_date' => $now->copy()->subDays(5)->toDateString(),
            'due_date' => $now->copy()->addDays(9)->toDateString(),
            'return_date' => null,
            'trangThaiCT' => 'approved',
            'ghiChu' => 'borrow',
        ]);

        // 3. Phiếu mượn: Sắp đến hạn (approved + borrow)
        $pm3 = PhieuMuon::create([
            'idNguoiDung' => $readers->get(2),
            'ngayMuon' => $now->copy()->subDays(12)->toDateString(),
            'hanTra' => $now->copy()->addDays(2)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => 'Sắp đến hạn trả',
        ]);
        $pm3->chiTiets()->create([
            'idSach' => $sachs->get(2),
            'borrow_date' => $now->copy()->subDays(12)->toDateString(),
            'due_date' => $now->copy()->addDays(2)->toDateString(),
            'return_date' => null,
            'trangThaiCT' => 'approved',
            'ghiChu' => 'borrow',
        ]);

        // 4. Phiếu mượn: Quá hạn (approved + borrow, due_date < today)
        $pm4 = PhieuMuon::create([
            'idNguoiDung' => $readers->get(3),
            'ngayMuon' => $now->copy()->subDays(20)->toDateString(),
            'hanTra' => $now->copy()->subDays(6)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => 'Quá hạn trả sách',
        ]);
        $pm4->chiTiets()->create([
            'idSach' => $sachs->get(10),
            'borrow_date' => $now->copy()->subDays(20)->toDateString(),
            'due_date' => $now->copy()->subDays(6)->toDateString(),
            'return_date' => null,
            'trangThaiCT' => 'approved',
            'ghiChu' => 'borrow',
        ]);

        // 5. Phiếu mượn: Chờ duyệt (pending + borrow)
        $pm5 = PhieuMuon::create([
            'idNguoiDung' => $readers->get(4),
            'ngayMuon' => $now->toDateString(),
            'hanTra' => $now->copy()->addDays(14)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => 'Chờ admin duyệt',
        ]);
        $pm5->chiTiets()->create([
            'idSach' => $sachs->get(12),
            'borrow_date' => null,
            'due_date' => null,
            'return_date' => null,
            'trangThaiCT' => 'pending',
            'ghiChu' => 'borrow',
        ]);

        // 6. Phiếu mượn: Mượn nhiều sách (approved + borrow)
        $pm6 = PhieuMuon::create([
            'idNguoiDung' => $readers->get(5, $readers->first()),
            'ngayMuon' => $now->copy()->subDays(7)->toDateString(),
            'hanTra' => $now->copy()->addDays(7)->toDateString(),
            'trangThai' => 'pending',
        ]);

        $borrowedBooks = [$sachs->get(3), $sachs->get(4), $sachs->get(9)];
        foreach ($borrowedBooks as $idSach) {
            $pm6->chiTiets()->create([
                'idSach' => $idSach,
                'borrow_date' => $now->copy()->subDays(7)->toDateString(),
                'due_date' => $now->copy()->addDays(7)->toDateString(),
                'return_date' => null,
                'trangThaiCT' => 'approved',
                'ghiChu' => 'borrow',
            ]);
        }

        $this->command->info('Đã tạo 6 phiếu mượn với chi tiết.');
    }
}
