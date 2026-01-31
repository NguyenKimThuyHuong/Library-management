<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder cho bảng thong_bao (Thông báo)
 */
class ThongBaoSeeder extends Seeder
{
    public function run(): void
    {
        // Bỏ qua nếu đã có dữ liệu
        if (DB::table('thong_bao')->count() > 0) {
            return;
        }

        $now = now();

        // Lấy dữ liệu từ các bảng liên quan
        $readers = DB::table('nguoi_dung')
            ->where('vaiTro', 'reader')
            ->pluck('idNguoiDung')
            ->toArray();

        $sachs = DB::table('sach')->pluck('idSach', 'tenSach')->toArray();
        $phieuMuons = DB::table('phieu_muon')->pluck('idPhieuMuon')->toArray();
        $phats = DB::table('phat')->pluck('idPhat')->toArray();
        $datChos = DB::table('dat_cho')->pluck('idDatCho')->toArray();
        $phieuTras = DB::table('phieu_tra')->pluck('idPhieuTra')->toArray();

        if (empty($readers)) {
            return;
        }

        $thongBaos = [];

        // 1. Thông báo mượn sách thành công
        if (!empty($phieuMuons)) {
            $thongBaos[] = [
                'idNguoiDung' => $readers[0],
                'idSach' => array_values($sachs)[0] ?? null,
                'idPhieuMuon' => $phieuMuons[0] ?? null,
                'idPhat' => null,
                'idDatCho' => null,
                'idPhieuTra' => null,
                'loaiThongBao' => 'borrow_success',
                'noiDung' => 'Bạn đã mượn sách thành công. Vui lòng trả sách đúng hạn.',
                'thoiGianGui' => $now->copy()->subDays(14),
                'trangThai' => 'read',
                'created_at' => $now->copy()->subDays(14),
                'updated_at' => $now->copy()->subDays(14),
            ];
        }

        // 2. Thông báo nhắc nhở trả sách sắp đến hạn
        if (!empty($phieuMuons) && count($readers) > 1) {
            $thongBaos[] = [
                'idNguoiDung' => $readers[1],
                'idSach' => array_values($sachs)[1] ?? null,
                'idPhieuMuon' => $phieuMuons[1] ?? $phieuMuons[0],
                'idPhat' => null,
                'idDatCho' => null,
                'idPhieuTra' => null,
                'loaiThongBao' => 'due_reminder',
                'noiDung' => 'Sách bạn mượn sắp đến hạn trả. Vui lòng trả sách trong 2 ngày tới.',
                'thoiGianGui' => $now->copy()->subDays(2),
                'trangThai' => 'unread',
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subDays(2),
            ];
        }

        // 3. Thông báo quá hạn trả sách
        if (!empty($phieuMuons) && count($readers) > 2) {
            $thongBaos[] = [
                'idNguoiDung' => $readers[2],
                'idSach' => array_values($sachs)[2] ?? null,
                'idPhieuMuon' => $phieuMuons[2] ?? $phieuMuons[0],
                'idPhat' => null,
                'idDatCho' => null,
                'idPhieuTra' => null,
                'loaiThongBao' => 'overdue',
                'noiDung' => 'Sách bạn mượn đã quá hạn 5 ngày. Vui lòng trả sách ngay để tránh phạt thêm.',
                'thoiGianGui' => $now->copy()->subDays(1),
                'trangThai' => 'unread',
                'created_at' => $now->copy()->subDays(1),
                'updated_at' => $now->copy()->subDays(1),
            ];
        }

        // 4. Thông báo đặt chỗ sách thành công
        if (!empty($datChos) && count($readers) > 3) {
            $thongBaos[] = [
                'idNguoiDung' => $readers[6] ?? $readers[3],
                'idSach' => array_values($sachs)[5] ?? null,
                'idPhieuMuon' => null,
                'idPhat' => null,
                'idDatCho' => $datChos[0] ?? null,
                'idPhieuTra' => null,
                'loaiThongBao' => 'reservation_success',
                'noiDung' => 'Bạn đã đặt chỗ sách thành công. Vị trí của bạn trong hàng đợi: #1',
                'thoiGianGui' => $now->copy()->subDays(3),
                'trangThai' => 'read',
                'created_at' => $now->copy()->subDays(3),
                'updated_at' => $now->copy()->subDays(3),
            ];
        }

        // 5. Thông báo sách đã sẵn sàng để mượn (đặt chỗ ready)
        if (!empty($datChos) && count($datChos) > 2 && count($readers) > 4) {
            $thongBaos[] = [
                'idNguoiDung' => $readers[8] ?? $readers[4],
                'idSach' => array_values($sachs)[6] ?? null,
                'idPhieuMuon' => null,
                'idPhat' => null,
                'idDatCho' => $datChos[2] ?? null,
                'idPhieuTra' => null,
                'loaiThongBao' => 'book_available',
                'noiDung' => 'Sách bạn đặt chỗ đã sẵn sàng để mượn. Vui lòng đến thư viện trong 48 giờ.',
                'thoiGianGui' => $now->copy()->subDays(1),
                'trangThai' => 'unread',
                'created_at' => $now->copy()->subDays(1),
                'updated_at' => $now->copy()->subDays(1),
            ];
        }

        // 6. Thông báo trả sách thành công
        if (!empty($phieuTras) && count($readers) > 0) {
            $thongBaos[] = [
                'idNguoiDung' => $readers[0],
                'idSach' => array_values($sachs)[0] ?? null,
                'idPhieuMuon' => null,
                'idPhat' => null,
                'idDatCho' => null,
                'idPhieuTra' => $phieuTras[0] ?? null,
                'loaiThongBao' => 'return_success',
                'noiDung' => 'Bạn đã trả sách thành công. Cảm ơn bạn đã sử dụng dịch vụ thư viện.',
                'thoiGianGui' => $now->copy()->subDays(7),
                'trangThai' => 'read',
                'created_at' => $now->copy()->subDays(7),
                'updated_at' => $now->copy()->subDays(7),
            ];
        }

        // 7. Thông báo có phạt cần thanh toán
        if (!empty($phats) && count($readers) > 0) {
            $thongBaos[] = [
                'idNguoiDung' => $readers[0],
                'idSach' => null,
                'idPhieuMuon' => null,
                'idPhat' => $phats[0] ?? null,
                'idDatCho' => null,
                'idPhieuTra' => null,
                'loaiThongBao' => 'fine_notice',
                'noiDung' => 'Bạn có khoản phạt trả sách trễ cần thanh toán. Số tiền: 15,000đ',
                'thoiGianGui' => $now->copy()->subDays(5),
                'trangThai' => 'read',
                'created_at' => $now->copy()->subDays(5),
                'updated_at' => $now->copy()->subDays(5),
            ];
        }

        // 8. Thông báo hệ thống
        foreach (array_slice($readers, 0, 5) as $readerId) {
            $thongBaos[] = [
                'idNguoiDung' => $readerId,
                'idSach' => null,
                'idPhieuMuon' => null,
                'idPhat' => null,
                'idDatCho' => null,
                'idPhieuTra' => null,
                'loaiThongBao' => 'system',
                'noiDung' => 'Thư viện sẽ đóng cửa vào ngày 1/1/2025 để bảo trì hệ thống.',
                'thoiGianGui' => $now->copy()->subDays(1),
                'trangThai' => 'unread',
                'created_at' => $now->copy()->subDays(1),
                'updated_at' => $now->copy()->subDays(1),
            ];
        }

        if (!empty($thongBaos)) {
            DB::table('thong_bao')->insert($thongBaos);
        }
    }
}
