<?php

namespace Database\Seeders;

use App\Models\DatCho;
use App\Models\NguoiDung;
use App\Models\Sach;
use Illuminate\Database\Seeder;

/**
 * Seeder cho bảng dat_cho (Đặt chỗ sách).
 */
class DatChoSeeder extends Seeder
{
    /**
     * Tạo 5 đặt chỗ mẫu với các trạng thái khác nhau.
     */
    public function run(): void
    {
        if (DatCho::count() > 0) {
            $this->command->info('Đặt chỗ đã tồn tại, bỏ qua.');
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

        if ($readers->count() < 2 || $sachs->isEmpty()) {
            $this->command->warn('Chưa có đủ độc giả hoặc sách. Bỏ qua DatChoSeeder.');
            return;
        }

        $datChos = [
            // Đặt chỗ đang chờ (sách đang được mượn bởi người khác)
            [
                'idNguoiDung' => $readers->get(6, $readers->first()),
                'idSach' => $sachs->get(5, $sachs->first()),
                'ngayDat' => $now->copy()->subDays(3)->toDateString(),
                'status' => 'waiting',
                'queueOrder' => 1,
                'thoiGianHetHan' => null,
            ],
            // Đặt chỗ thứ 2 cho cùng sách
            [
                'idNguoiDung' => $readers->get(7, $readers->get(1, $readers->first())),
                'idSach' => $sachs->get(5, $sachs->first()),
                'ngayDat' => $now->copy()->subDays(2)->toDateString(),
                'status' => 'waiting',
                'queueOrder' => 2,
                'thoiGianHetHan' => null,
            ],
            // Đặt chỗ đã sẵn sàng để mượn
            [
                'idNguoiDung' => $readers->get(8, $readers->get(2, $readers->first())),
                'idSach' => $sachs->get(6, $sachs->first()),
                'ngayDat' => $now->copy()->subDays(5)->toDateString(),
                'status' => 'ready',
                'queueOrder' => 1,
                'thoiGianHetHan' => $now->copy()->addDays(2)->toDateString(),
            ],
            // Đặt chỗ đã hết hạn
            [
                'idNguoiDung' => $readers->get(9, $readers->get(3, $readers->first())),
                'idSach' => $sachs->get(10, $sachs->first()),
                'ngayDat' => $now->copy()->subDays(10)->toDateString(),
                'status' => 'expired',
                'queueOrder' => 0,
                'thoiGianHetHan' => $now->copy()->subDays(3)->toDateString(),
            ],
            // Đặt chỗ đã hủy
            [
                'idNguoiDung' => $readers->first(),
                'idSach' => $sachs->get(12, $sachs->first()),
                'ngayDat' => $now->copy()->subDays(7)->toDateString(),
                'status' => 'cancelled',
                'queueOrder' => 0,
                'thoiGianHetHan' => null,
            ],
        ];

        foreach ($datChos as $dc) {
            DatCho::create($dc);
        }

        $this->command->info('Đã tạo ' . count($datChos) . ' đặt chỗ.');
    }
}
