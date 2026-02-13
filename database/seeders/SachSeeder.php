<?php

namespace Database\Seeders;

use App\Models\Sach;
use App\Models\DanhMuc;
use Illuminate\Database\Seeder;

/**
 * Seeder cho bảng sach (Sách).
 * Sử dụng hình ảnh thực tế từ public/images/.
 */
class SachSeeder extends Seeder
{
    /**
     * Tạo danh sách sách mẫu theo từng danh mục.
     */
    public function run(): void
    {
        $danhMucs = DanhMuc::pluck('idDanhMuc', 'tenDanhMuc');

        if ($danhMucs->isEmpty()) {
            $this->command->error('Chưa có danh mục! Hãy chạy DanhMucSeeder trước.');
            return;
        }

        $sachs = $this->getData($danhMucs);

        $count = 0;
        foreach ($sachs as $sach) {
            Sach::firstOrCreate(
                ['maSach' => $sach['maSach']],
                collect($sach)->except('maSach')->toArray()
            );
            $count++;
        }

        $this->command->info("Đã tạo {$count} sách với hình ảnh thực tế.");
    }

    /**
     * Dữ liệu sách mẫu.
     */
    private function getData($danhMucs): array
    {
        return [
            // ===== VĂN HỌC VIỆT NAM =====
            [
                'maSach' => 'VHVN001',
                'tenSach' => 'Chí Phèo',
                'tacGia' => 'Nam Cao',
                'namXuatBan' => 2020,
                'soLuong' => 5,
                'idDanhMuc' => $danhMucs['Văn học Việt Nam'] ?? 1,
                'moTa' => 'Tác phẩm về bi kịch của người nông dân bị tha hóa',
                'vitri' => 'Kệ A1-01',
                'anhBia' => 'images/chi-pheo.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHVN002',
                'tenSach' => 'Tôi thấy hoa vàng trên cỏ xanh',
                'tacGia' => 'Nguyễn Nhật Ánh',
                'namXuatBan' => 2010,
                'soLuong' => 8,
                'idDanhMuc' => $danhMucs['Văn học Việt Nam'] ?? 1,
                'moTa' => 'Tiểu thuyết về tuổi thơ và tình cảm gia đình ở miền quê Việt Nam',
                'vitri' => 'Kệ A1-02',
                'anhBia' => 'images/toi-thay-hoa-vang-tren-co-xanh.png',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHVN003',
                'tenSach' => 'Mắt biếc',
                'tacGia' => 'Nguyễn Nhật Ánh',
                'namXuatBan' => 2019,
                'soLuong' => 6,
                'idDanhMuc' => $danhMucs['Văn học Việt Nam'] ?? 1,
                'moTa' => 'Câu chuyện tình yêu buồn của Ngạn dành cho Hà Lan',
                'vitri' => 'Kệ A1-03',
                'anhBia' => 'images/mat-biec.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHVN004',
                'tenSach' => 'Tôi đi học',
                'tacGia' => 'Thanh Tịnh',
                'namXuatBan' => 2018,
                'soLuong' => 4,
                'idDanhMuc' => $danhMucs['Văn học Việt Nam'] ?? 1,
                'moTa' => 'Truyện ngắn về kỷ niệm ngày đầu đến trường',
                'vitri' => 'Kệ A1-04',
                'anhBia' => 'images/toi-di-hoc.jpg.jpg',
                'trangThai' => 'available',
            ],

            // ===== VĂN HỌC NƯỚC NGOÀI =====
            [
                'maSach' => 'VHNN001',
                'tenSach' => 'Nhà giả kim',
                'tacGia' => 'Paulo Coelho',
                'namXuatBan' => 2020,
                'soLuong' => 7,
                'idDanhMuc' => $danhMucs['Văn học nước ngoài'] ?? 2,
                'moTa' => 'Tiểu thuyết về hành trình theo đuổi ước mơ của chàng chăn cừu Santiago',
                'vitri' => 'Kệ A2-01',
                'anhBia' => 'images/nha-gia-kim.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHNN002',
                'tenSach' => 'Harry Potter và Hòn đá Phù thủy',
                'tacGia' => 'J.K. Rowling',
                'namXuatBan' => 2022,
                'soLuong' => 10,
                'idDanhMuc' => $danhMucs['Văn học nước ngoài'] ?? 2,
                'moTa' => 'Tập đầu tiên trong series Harry Potter',
                'vitri' => 'Kệ A2-02',
                'anhBia' => 'images/hxbtr-potter-va-hon-da-phu-thuy.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHNN003',
                'tenSach' => 'Harry Potter và Phòng chứa bí mật',
                'tacGia' => 'J.K. Rowling',
                'namXuatBan' => 2022,
                'soLuong' => 8,
                'idDanhMuc' => $danhMucs['Văn học nước ngoài'] ?? 2,
                'moTa' => 'Tập 2 trong series Harry Potter',
                'vitri' => 'Kệ A2-03',
                'anhBia' => 'images/harry-potter-phong-chua-bi-mat.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHNN004',
                'tenSach' => 'Hoàng tử bé',
                'tacGia' => 'Antoine de Saint-Exupéry',
                'namXuatBan' => 2021,
                'soLuong' => 6,
                'idDanhMuc' => $danhMucs['Văn học nước ngoài'] ?? 2,
                'moTa' => 'Câu chuyện cổ tích triết lý dành cho người lớn',
                'vitri' => 'Kệ A2-04',
                'anhBia' => 'images/hoangtube-bia.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHNN005',
                'tenSach' => 'Chúa tể của những chiếc nhẫn',
                'tacGia' => 'J.R.R. Tolkien',
                'namXuatBan' => 2020,
                'soLuong' => 4,
                'idDanhMuc' => $danhMucs['Văn học nước ngoài'] ?? 2,
                'moTa' => 'Tiểu thuyết fantasy kinh điển',
                'vitri' => 'Kệ A2-05',
                'anhBia' => 'images/chuatenhungchiecnhan-bia.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'VHNN006',
                'tenSach' => 'Chiến tranh và Hòa bình',
                'tacGia' => 'Leo Tolstoy',
                'namXuatBan' => 2019,
                'soLuong' => 3,
                'idDanhMuc' => $danhMucs['Văn học nước ngoài'] ?? 2,
                'moTa' => 'Tiểu thuyết sử thi về xã hội Nga thời Napoleon',
                'vitri' => 'Kệ A2-06',
                'anhBia' => 'images/chien-tranh-va-hoa-binh.jpg',
                'trangThai' => 'available',
            ],

            // ===== KHOA HỌC XÃ HỘI =====
            [
                'maSach' => 'KHXH001',
                'tenSach' => 'Lịch sử Việt Nam',
                'tacGia' => 'Nhiều tác giả',
                'namXuatBan' => 2020,
                'soLuong' => 5,
                'idDanhMuc' => $danhMucs['Khoa học xã hội'] ?? 4,
                'moTa' => 'Tổng quan lịch sử Việt Nam từ thời kỳ dựng nước đến nay',
                'vitri' => 'Kệ B1-01',
                'anhBia' => 'images/lich-su-viet-nam.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'KHXH002',
                'tenSach' => 'Sapiens: Lược sử loài người',
                'tacGia' => 'Yuval Noah Harari',
                'namXuatBan' => 2021,
                'soLuong' => 6,
                'idDanhMuc' => $danhMucs['Khoa học xã hội'] ?? 4,
                'moTa' => 'Khám phá lịch sử phát triển của loài người',
                'vitri' => 'Kệ B1-02',
                'anhBia' => 'images/Sapiens.jpg',
                'trangThai' => 'available',
            ],

            // ===== CÔNG NGHỆ THÔNG TIN =====
            [
                'maSach' => 'CNTT001',
                'tenSach' => 'Clean Code',
                'tacGia' => 'Robert C. Martin',
                'namXuatBan' => 2020,
                'soLuong' => 4,
                'idDanhMuc' => $danhMucs['Công nghệ thông tin'] ?? 5,
                'moTa' => 'Hướng dẫn viết code sạch và dễ bảo trì',
                'vitri' => 'Kệ C1-01',
                'anhBia' => 'images/clean code.jpg',
                'trangThai' => 'available',
            ],

            // ===== KINH TẾ - KINH DOANH =====
            [
                'maSach' => 'KTKD001',
                'tenSach' => 'Đắc nhân tâm',
                'tacGia' => 'Dale Carnegie',
                'namXuatBan' => 2021,
                'soLuong' => 10,
                'idDanhMuc' => $danhMucs['Kinh tế - Kinh doanh'] ?? 6,
                'moTa' => 'Nghệ thuật đối nhân xử thế và thu phục lòng người',
                'vitri' => 'Kệ D1-01',
                'anhBia' => 'images/dac-nhan-tam.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'KTKD002',
                'tenSach' => 'Bí mật tư duy triệu phú',
                'tacGia' => 'T. Harv Eker',
                'namXuatBan' => 2020,
                'soLuong' => 5,
                'idDanhMuc' => $danhMucs['Kinh tế - Kinh doanh'] ?? 6,
                'moTa' => 'Làm chủ trò chơi tiền bạc',
                'vitri' => 'Kệ D1-02',
                'anhBia' => 'images/bi-mat-cua-tu-duy-trieu-phu.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'KTKD003',
                'tenSach' => 'Người giàu có nhất thành Babylon',
                'tacGia' => 'George S. Clason',
                'namXuatBan' => 2019,
                'soLuong' => 4,
                'idDanhMuc' => $danhMucs['Kinh tế - Kinh doanh'] ?? 6,
                'moTa' => 'Bí quyết làm giàu từ thành Babylon cổ đại',
                'vitri' => 'Kệ D1-03',
                'anhBia' => 'images/nguoi-giau-co-nhat-thanh-babylon.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'KTKD004',
                'tenSach' => 'Tư duy nhanh và chậm',
                'tacGia' => 'Daniel Kahneman',
                'namXuatBan' => 2021,
                'soLuong' => 3,
                'idDanhMuc' => $danhMucs['Kinh tế - Kinh doanh'] ?? 6,
                'moTa' => 'Tâm lý học về quyết định và tư duy',
                'vitri' => 'Kệ D1-04',
                'anhBia' => 'images/thinking, fast and slow.jpg',
                'trangThai' => 'available',
            ],

            // ===== KỸ NĂNG SỐNG =====
            [
                'maSach' => 'KNS001',
                'tenSach' => 'Atomic Habits',
                'tacGia' => 'James Clear',
                'namXuatBan' => 2022,
                'soLuong' => 8,
                'idDanhMuc' => $danhMucs['Kỹ năng sống'] ?? 7,
                'moTa' => 'Phương pháp xây dựng thói quen tốt và từ bỏ thói quen xấu',
                'vitri' => 'Kệ E1-01',
                'anhBia' => 'images/atomic-habits.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'KNS002',
                'tenSach' => 'Hạnh phúc hay không do ta quyết định',
                'tacGia' => 'Nhiều tác giả',
                'namXuatBan' => 2021,
                'soLuong' => 5,
                'idDanhMuc' => $danhMucs['Kỹ năng sống'] ?? 7,
                'moTa' => 'Cách tìm kiếm hạnh phúc trong cuộc sống',
                'vitri' => 'Kệ E1-02',
                'anhBia' => 'images/hanhphuchaykhongdotaquyetdinh-bia.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'KNS003',
                'tenSach' => 'The Power of Now',
                'tacGia' => 'Eckhart Tolle',
                'namXuatBan' => 2020,
                'soLuong' => 4,
                'idDanhMuc' => $danhMucs['Kỹ năng sống'] ?? 7,
                'moTa' => 'Sức mạnh của hiện tại trong cuộc sống',
                'vitri' => 'Kệ E1-03',
                'anhBia' => 'images/the power of now.jpg',
                'trangThai' => 'available',
            ],

            // ===== THIẾU NHI =====
            [
                'maSach' => 'TN001',
                'tenSach' => 'Dế Mèn phiêu lưu ký',
                'tacGia' => 'Tô Hoài',
                'namXuatBan' => 2022,
                'soLuong' => 10,
                'idDanhMuc' => $danhMucs['Thiếu nhi'] ?? 8,
                'moTa' => 'Truyện thiếu nhi kinh điển Việt Nam',
                'vitri' => 'Kệ F1-01',
                'anhBia' => 'images/de-men-phieu-luu-ky.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'TN002',
                'tenSach' => 'Những tấm lòng cao cả',
                'tacGia' => 'Edmondo De Amicis',
                'namXuatBan' => 2021,
                'soLuong' => 6,
                'idDanhMuc' => $danhMucs['Thiếu nhi'] ?? 8,
                'moTa' => 'Những câu chuyện về tình bạn và tình thương',
                'vitri' => 'Kệ F1-02',
                'anhBia' => 'images/nhung-tam-long-cao-ca.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'TN003',
                'tenSach' => 'Mười vạn câu hỏi vì sao',
                'tacGia' => 'Nhiều tác giả',
                'namXuatBan' => 2020,
                'soLuong' => 8,
                'idDanhMuc' => $danhMucs['Thiếu nhi'] ?? 8,
                'moTa' => 'Giải đáp thắc mắc của trẻ về thế giới xung quanh',
                'vitri' => 'Kệ F1-03',
                'anhBia' => 'images/muoi-van-cau-hoi-vi-sao.jpg',
                'trangThai' => 'available',
            ],
            [
                'maSach' => 'TN004',
                'tenSach' => 'Phù thủy xứ Oz',
                'tacGia' => 'L. Frank Baum',
                'namXuatBan' => 2021,
                'soLuong' => 5,
                'idDanhMuc' => $danhMucs['Thiếu nhi'] ?? 8,
                'moTa' => 'Câu chuyện phiêu lưu kỳ ảo của cô bé Dorothy',
                'vitri' => 'Kệ F1-04',
                'anhBia' => 'images/phuthuyxuoz-bia.jpg',
                'trangThai' => 'available',
            ],

            // ===== DU LỊCH =====
            [
                'maSach' => 'DL001',
                'tenSach' => 'Tây ba lô trên đất Á',
                'tacGia' => 'Rosie Nguyễn',
                'namXuatBan' => 2020,
                'soLuong' => 4,
                'idDanhMuc' => $danhMucs['Kỹ năng sống'] ?? 7,
                'moTa' => 'Ký sự du lịch châu Á bằng ba lô',
                'vitri' => 'Kệ G1-01',
                'anhBia' => 'images/taybalotrendata-bia.jpg',
                'trangThai' => 'available',
            ],

            // ===== ẨM THỰC =====
            [
                'maSach' => 'AT001',
                'tenSach' => '555 Món ăn Việt Nam',
                'tacGia' => 'Nhiều tác giả',
                'namXuatBan' => 2019,
                'soLuong' => 3,
                'idDanhMuc' => $danhMucs['Y học - Sức khỏe'] ?? 10,
                'moTa' => 'Công thức nấu ăn truyền thống Việt Nam',
                'vitri' => 'Kệ H1-01',
                'anhBia' => 'images/555-mon-an-viet-nam.jpg',
                'trangThai' => 'available',
            ],
        ];
    }
}
