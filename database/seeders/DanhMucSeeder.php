<?php

namespace Database\Seeders;

use App\Models\DanhMuc;
use Illuminate\Database\Seeder;

/**
 * Seeder cho bảng danh_muc (Danh mục sách).
 */
class DanhMucSeeder extends Seeder
{
    /**
     * Tạo 10 danh mục sách cơ bản.
     */
    public function run(): void
    {
        $danhMucs = [
            ['tenDanhMuc' => 'Văn học Việt Nam', 'moTa' => 'Các tác phẩm văn học của các tác giả Việt Nam'],
            ['tenDanhMuc' => 'Văn học nước ngoài', 'moTa' => 'Các tác phẩm văn học dịch từ nước ngoài'],
            ['tenDanhMuc' => 'Khoa học tự nhiên', 'moTa' => 'Sách về Toán, Lý, Hóa, Sinh học'],
            ['tenDanhMuc' => 'Khoa học xã hội', 'moTa' => 'Sách về Lịch sử, Địa lý, Triết học, Tâm lý học'],
            ['tenDanhMuc' => 'Công nghệ thông tin', 'moTa' => 'Sách về lập trình, mạng máy tính, cơ sở dữ liệu'],
            ['tenDanhMuc' => 'Kinh tế - Kinh doanh', 'moTa' => 'Sách về kinh tế, quản trị, marketing, tài chính'],
            ['tenDanhMuc' => 'Kỹ năng sống', 'moTa' => 'Sách về phát triển bản thân, kỹ năng mềm'],
            ['tenDanhMuc' => 'Thiếu nhi', 'moTa' => 'Sách dành cho trẻ em và thanh thiếu niên'],
            ['tenDanhMuc' => 'Ngoại ngữ', 'moTa' => 'Sách học tiếng Anh, tiếng Nhật, tiếng Trung...'],
            ['tenDanhMuc' => 'Y học - Sức khỏe', 'moTa' => 'Sách về y học, dinh dưỡng, chăm sóc sức khỏe'],
        ];

        foreach ($danhMucs as $dm) {
            DanhMuc::firstOrCreate(
                ['tenDanhMuc' => $dm['tenDanhMuc']],
                ['moTa' => $dm['moTa']]
            );
        }

        $this->command->info('Đã tạo ' . count($danhMucs) . ' danh mục.');
    }
}
