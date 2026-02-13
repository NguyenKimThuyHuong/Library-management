<?php

namespace Database\Seeders;

use App\Models\DatCho;
use App\Models\NguoiDung;
use App\Models\Phat;
use App\Models\PhieuMuon;
use App\Models\PhieuTra;
use App\Models\Sach;
use App\Models\ThongBao;
use Illuminate\Database\Seeder;

/**
 * Seeder cho bảng thong_bao (Thông báo).
 */
class ThongBaoSeeder extends Seeder
{
    /**
     * Tạo các thông báo mẫu (8 loại) cho độc giả.
     */
    public function run(): void
    {
        if (ThongBao::count() > 0) {
            $this->command->info('Thông báo đã tồn tại, bỏ qua.');
            return;
        }

        $now = now();

        // Lấy dữ liệu liên quan bằng Eloquent
        $readers = NguoiDung::where('vaiTro', 'reader')
            ->orderBy('idNguoiDung')
            ->pluck('idNguoiDung')
            ->values();
        $sachIds = Sach::orderBy('idSach')->pluck('idSach')->values();
        $phieuMuonIds = PhieuMuon::orderBy('idPhieuMuon')->pluck('idPhieuMuon')->values();
        $phatIds = Phat::orderBy('idPhat')->pluck('idPhat')->values();
        $datChoIds = DatCho::orderBy('idDatCho')->pluck('idDatCho')->values();
        $phieuTraIds = PhieuTra::orderBy('idPhieuTra')->pluck('idPhieuTra')->values();

        if ($readers->isEmpty()) {
            $this->command->warn('Chưa có độc giả. Bỏ qua ThongBaoSeeder.');
            return;
        }

        $thongBaos = [];

        // 1. Thông báo mượn sách thành công
        if ($phieuMuonIds->isNotEmpty()) {
            $thongBaos[] = [
                'idNguoiDung' => $readers->first(),
                'idSach' => $sachIds->first(),
                'idPhieuMuon' => $phieuMuonIds->first(),
                'loaiThongBao' => 'borrow_success',
                'noiDung' => 'Bạn đã mượn sách thành công. Vui lòng trả sách đúng hạn.',
                'thoiGianGui' => $now->copy()->subDays(14),
                'trangThai' => 'read',
            ];
        }

        // 2. Thông báo nhắc nhở trả sách sắp đến hạn
        if ($phieuMuonIds->isNotEmpty() && $readers->count() > 1) {
            $thongBaos[] = [
                'idNguoiDung' => $readers->get(1, $readers->first()),
                'idSach' => $sachIds->get(1),
                'idPhieuMuon' => $phieuMuonIds->get(1, $phieuMuonIds->first()),
                'loaiThongBao' => 'due_reminder',
                'noiDung' => 'Sách bạn mượn sắp đến hạn trả. Vui lòng trả sách trong 2 ngày tới.',
                'thoiGianGui' => $now->copy()->subDays(2),
                'trangThai' => 'unread',
            ];
        }

        // 3. Thông báo quá hạn trả sách
        if ($phieuMuonIds->isNotEmpty() && $readers->count() > 2) {
            $thongBaos[] = [
                'idNguoiDung' => $readers->get(2, $readers->first()),
                'idSach' => $sachIds->get(2),
                'idPhieuMuon' => $phieuMuonIds->get(2, $phieuMuonIds->first()),
                'loaiThongBao' => 'overdue',
                'noiDung' => 'Sách bạn mượn đã quá hạn 5 ngày. Vui lòng trả sách ngay để tránh phạt thêm.',
                'thoiGianGui' => $now->copy()->subDays(1),
                'trangThai' => 'unread',
            ];
        }

        // 4. Thông báo đặt chỗ sách thành công
        if ($datChoIds->isNotEmpty() && $readers->count() > 3) {
            $thongBaos[] = [
                'idNguoiDung' => $readers->get(6, $readers->get(3, $readers->first())),
                'idSach' => $sachIds->get(5),
                'idDatCho' => $datChoIds->first(),
                'loaiThongBao' => 'reservation_success',
                'noiDung' => 'Bạn đã đặt chỗ sách thành công. Vị trí của bạn trong hàng đợi: #1',
                'thoiGianGui' => $now->copy()->subDays(3),
                'trangThai' => 'read',
            ];
        }

        // 5. Thông báo sách đã sẵn sàng để mượn (đặt chỗ ready)
        if ($datChoIds->count() > 2 && $readers->count() > 4) {
            $thongBaos[] = [
                'idNguoiDung' => $readers->get(8, $readers->get(4, $readers->first())),
                'idSach' => $sachIds->get(6),
                'idDatCho' => $datChoIds->get(2, $datChoIds->first()),
                'loaiThongBao' => 'book_available',
                'noiDung' => 'Sách bạn đặt chỗ đã sẵn sàng để mượn. Vui lòng đến thư viện trong 48 giờ.',
                'thoiGianGui' => $now->copy()->subDays(1),
                'trangThai' => 'unread',
            ];
        }

        // 6. Thông báo trả sách thành công
        if ($phieuTraIds->isNotEmpty()) {
            $thongBaos[] = [
                'idNguoiDung' => $readers->first(),
                'idSach' => $sachIds->first(),
                'idPhieuTra' => $phieuTraIds->first(),
                'loaiThongBao' => 'return_success',
                'noiDung' => 'Bạn đã trả sách thành công. Cảm ơn bạn đã sử dụng dịch vụ thư viện.',
                'thoiGianGui' => $now->copy()->subDays(7),
                'trangThai' => 'read',
            ];
        }

        // 7. Thông báo có phạt cần thanh toán
        if ($phatIds->isNotEmpty()) {
            $thongBaos[] = [
                'idNguoiDung' => $readers->first(),
                'idPhat' => $phatIds->first(),
                'loaiThongBao' => 'fine_notice',
                'noiDung' => 'Bạn có khoản phạt trả sách trễ cần thanh toán. Số tiền: 15,000đ',
                'thoiGianGui' => $now->copy()->subDays(5),
                'trangThai' => 'read',
            ];
        }

        // 8. Thông báo hệ thống (gửi cho 5 độc giả đầu)
        foreach ($readers->take(5) as $readerId) {
            $thongBaos[] = [
                'idNguoiDung' => $readerId,
                'loaiThongBao' => 'system',
                'noiDung' => 'Thư viện sẽ đóng cửa vào ngày 1/1/2025 để bảo trì hệ thống.',
                'thoiGianGui' => $now->copy()->subDays(1),
                'trangThai' => 'unread',
            ];
        }

        foreach ($thongBaos as $tb) {
            ThongBao::create($tb);
        }

        $this->command->info('Đã tạo ' . count($thongBaos) . ' thông báo.');
    }
}
