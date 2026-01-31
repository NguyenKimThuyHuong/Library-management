<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder cho bảng phieu_muon và phieu_muon_chi_tiet (Phiếu mượn)
 */
class PhieuMuonSeeder extends Seeder
{
    public function run(): void
    {
        // Bỏ qua nếu đã có dữ liệu
        if (DB::table('phieu_muon')->count() > 0) {
            return;
        }

        $now = now();

        // Lấy danh sách độc giả (không phải admin)
        $readers = DB::table('nguoi_dung')
            ->where('vaiTro', 'reader')
            ->pluck('idNguoiDung')
            ->toArray();

        // Lấy danh sách sách
        $sachs = DB::table('sach')->pluck('idSach')->toArray();

        if (empty($readers) || empty($sachs)) {
            return;
        }

        $phieuMuons = [];
        $phieuMuonChiTiets = [];

        // Phiếu mượn 1: Đã trả (approved + return)
        $phieuMuons[] = [
            'idNguoiDung' => $readers[0],
            'ngayMuon' => $now->copy()->subDays(30)->toDateString(),
            'hanTra' => $now->copy()->subDays(16)->toDateString(),
            'trangThai' => 'pending', // Master status - not actively used
            'ghiChu' => 'Đã trả đúng hạn',
            'created_at' => $now->copy()->subDays(30),
            'updated_at' => $now->copy()->subDays(20),
        ];

        // Phiếu mượn 2: Đang mượn (approved + borrow)
        $phieuMuons[] = [
            'idNguoiDung' => $readers[1],
            'ngayMuon' => $now->copy()->subDays(5)->toDateString(),
            'hanTra' => $now->copy()->addDays(9)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => null,
            'created_at' => $now->copy()->subDays(5),
            'updated_at' => $now->copy()->subDays(5),
        ];

        // Phiếu mượn 3: Đang mượn sắp đến hạn (approved + borrow)
        $phieuMuons[] = [
            'idNguoiDung' => $readers[2],
            'ngayMuon' => $now->copy()->subDays(12)->toDateString(),
            'hanTra' => $now->copy()->addDays(2)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => 'Sắp đến hạn trả',
            'created_at' => $now->copy()->subDays(12),
            'updated_at' => $now->copy()->subDays(12),
        ];

        // Phiếu mượn 4: Đang mượn quá hạn (approved + borrow, due_date < today)
        $phieuMuons[] = [
            'idNguoiDung' => $readers[3],
            'ngayMuon' => $now->copy()->subDays(20)->toDateString(),
            'hanTra' => $now->copy()->subDays(6)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => 'Quá hạn trả sách',
            'created_at' => $now->copy()->subDays(20),
            'updated_at' => $now->copy()->subDays(6),
        ];

        // Phiếu mượn 5: Chờ duyệt mượn (pending + borrow)
        $phieuMuons[] = [
            'idNguoiDung' => $readers[4],
            'ngayMuon' => $now->toDateString(),
            'hanTra' => $now->copy()->addDays(14)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => 'Chờ admin duyệt',
            'created_at' => $now,
            'updated_at' => $now,
        ];

        // Phiếu mượn 6: Đang mượn nhiều sách (approved + borrow)
        $phieuMuons[] = [
            'idNguoiDung' => $readers[5] ?? $readers[0],
            'ngayMuon' => $now->copy()->subDays(7)->toDateString(),
            'hanTra' => $now->copy()->addDays(7)->toDateString(),
            'trangThai' => 'pending',
            'ghiChu' => null,
            'created_at' => $now->copy()->subDays(7),
            'updated_at' => $now->copy()->subDays(7),
        ];

        // Insert phiếu mượn và lấy IDs
        foreach ($phieuMuons as $pm) {
            $idPhieuMuon = DB::table('phieu_muon')->insertGetId($pm);

            // Tạo chi tiết phiếu mượn dựa trên index
            $index = count($phieuMuonChiTiets);

            switch ($index) {
                case 0: // Phiếu 1: đã trả (approved + return)
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[0], // Tắt đèn
                        'borrow_date' => $now->copy()->subDays(30)->toDateString(),
                        'due_date' => $now->copy()->subDays(16)->toDateString(),
                        'return_date' => $now->copy()->subDays(20)->toDateString(),
                        'trangThaiCT' => 'approved',
                        'ghiChu' => 'return',
                        'created_at' => $now->copy()->subDays(30),
                        'updated_at' => $now->copy()->subDays(20),
                    ];
                    break;

                case 1: // Phiếu 2: đang mượn (approved + borrow)
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[5], // Nhà giả kim
                        'borrow_date' => $now->copy()->subDays(5)->toDateString(),
                        'due_date' => $now->copy()->addDays(9)->toDateString(),
                        'return_date' => null,
                        'trangThaiCT' => 'approved',
                        'ghiChu' => 'borrow',
                        'created_at' => $now->copy()->subDays(5),
                        'updated_at' => $now->copy()->subDays(5),
                    ];
                    break;

                case 2: // Phiếu 3: sắp đến hạn (approved + borrow)
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[2], // Dế Mèn phiêu lưu ký
                        'borrow_date' => $now->copy()->subDays(12)->toDateString(),
                        'due_date' => $now->copy()->addDays(2)->toDateString(),
                        'return_date' => null,
                        'trangThaiCT' => 'approved',
                        'ghiChu' => 'borrow',
                        'created_at' => $now->copy()->subDays(12),
                        'updated_at' => $now->copy()->subDays(12),
                    ];
                    break;

                case 3: // Phiếu 4: quá hạn (approved + borrow, due_date < today)
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[10], // Đắc nhân tâm
                        'borrow_date' => $now->copy()->subDays(20)->toDateString(),
                        'due_date' => $now->copy()->subDays(6)->toDateString(),
                        'return_date' => null,
                        'trangThaiCT' => 'approved',
                        'ghiChu' => 'borrow',
                        'created_at' => $now->copy()->subDays(20),
                        'updated_at' => $now->copy()->subDays(6),
                    ];
                    break;

                case 4: // Phiếu 5: chờ duyệt mượn (pending + borrow)
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[12], // Atomic Habits
                        'borrow_date' => null,
                        'due_date' => null,
                        'return_date' => null,
                        'trangThaiCT' => 'pending',
                        'ghiChu' => 'borrow',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    break;

                case 5: // Phiếu 6: mượn nhiều sách (approved + borrow)
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[3], // Tôi thấy hoa vàng trên cỏ xanh
                        'borrow_date' => $now->copy()->subDays(7)->toDateString(),
                        'due_date' => $now->copy()->addDays(7)->toDateString(),
                        'return_date' => null,
                        'trangThaiCT' => 'approved',
                        'ghiChu' => 'borrow',
                        'created_at' => $now->copy()->subDays(7),
                        'updated_at' => $now->copy()->subDays(7),
                    ];
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[4], // Mắt biếc
                        'borrow_date' => $now->copy()->subDays(7)->toDateString(),
                        'due_date' => $now->copy()->addDays(7)->toDateString(),
                        'return_date' => null,
                        'trangThaiCT' => 'approved',
                        'ghiChu' => 'borrow',
                        'created_at' => $now->copy()->subDays(7),
                        'updated_at' => $now->copy()->subDays(7),
                    ];
                    $phieuMuonChiTiets[] = [
                        'idPhieuMuon' => $idPhieuMuon,
                        'idSach' => $sachs[9], // Sapiens
                        'borrow_date' => $now->copy()->subDays(7)->toDateString(),
                        'due_date' => $now->copy()->addDays(7)->toDateString(),
                        'return_date' => null,
                        'trangThaiCT' => 'approved',
                        'ghiChu' => 'borrow',
                        'created_at' => $now->copy()->subDays(7),
                        'updated_at' => $now->copy()->subDays(7),
                    ];
                    break;
            }
        }

        // Insert chi tiết phiếu mượn
        DB::table('phieu_muon_chi_tiet')->insert($phieuMuonChiTiets);
    }
}
