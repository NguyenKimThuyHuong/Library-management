<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder cho bảng dat_cho (Đặt chỗ sách)
 */
class DatChoSeeder extends Seeder
{
    public function run(): void
    {
        // Bỏ qua nếu đã có dữ liệu
        if (DB::table('dat_cho')->count() > 0) {
            return;
        }

        $now = now();

        // Lấy danh sách độc giả
        $readers = DB::table('nguoi_dung')
            ->where('vaiTro', 'reader')
            ->pluck('idNguoiDung')
            ->toArray();

        // Lấy danh sách sách
        $sachs = DB::table('sach')->pluck('idSach')->toArray();

        if (empty($readers) || empty($sachs)) {
            return;
        }

        $datChos = [
            // Đặt chỗ đang chờ (sách đang được mượn bởi người khác)
            [
                'idNguoiDung' => $readers[6] ?? $readers[0],
                'idSach' => $sachs[5], // Nhà giả kim (đang được mượn)
                'ngayDat' => $now->copy()->subDays(3)->toDateString(),
                'status' => 'waiting',
                'queueOrder' => 1,
                'thoiGianHetHan' => null,
                'created_at' => $now->copy()->subDays(3),
                'updated_at' => $now->copy()->subDays(3),
            ],
            // Đặt chỗ thứ 2 cho cùng sách
            [
                'idNguoiDung' => $readers[7] ?? $readers[1],
                'idSach' => $sachs[5], // Nhà giả kim
                'ngayDat' => $now->copy()->subDays(2)->toDateString(),
                'status' => 'waiting',
                'queueOrder' => 2,
                'thoiGianHetHan' => null,
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subDays(2),
            ],
            // Đặt chỗ đã sẵn sàng để mượn
            [
                'idNguoiDung' => $readers[8] ?? $readers[2],
                'idSach' => $sachs[6], // Harry Potter 1
                'ngayDat' => $now->copy()->subDays(5)->toDateString(),
                'status' => 'ready',
                'queueOrder' => 1,
                'thoiGianHetHan' => $now->copy()->addDays(2)->toDateString(),
                'created_at' => $now->copy()->subDays(5),
                'updated_at' => $now->copy()->subDays(1),
            ],
            // Đặt chỗ đã hết hạn
            [
                'idNguoiDung' => $readers[9] ?? $readers[3],
                'idSach' => $sachs[10], // Đắc nhân tâm
                'ngayDat' => $now->copy()->subDays(10)->toDateString(),
                'status' => 'expired',
                'queueOrder' => 0,
                'thoiGianHetHan' => $now->copy()->subDays(3)->toDateString(),
                'created_at' => $now->copy()->subDays(10),
                'updated_at' => $now->copy()->subDays(3),
            ],
            // Đặt chỗ đã hủy
            [
                'idNguoiDung' => $readers[0],
                'idSach' => $sachs[12], // Atomic Habits
                'ngayDat' => $now->copy()->subDays(7)->toDateString(),
                'status' => 'cancelled',
                'queueOrder' => 0,
                'thoiGianHetHan' => null,
                'created_at' => $now->copy()->subDays(7),
                'updated_at' => $now->copy()->subDays(5),
            ],
        ];

        DB::table('dat_cho')->insert($datChos);
    }
}
