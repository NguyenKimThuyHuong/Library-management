# 📚 Library Management System

Hệ thống quản lý thư viện xây dựng trên Laravel 12, áp dụng kiến trúc MVC chuẩn và tuân thủ Laravel Request Lifecycle.

---

## 1. Giới thiệu dự án

Hệ thống quản lý thư viện cho phép:
- **Reader (Người đọc):** Tìm kiếm sách, gửi yêu cầu mượn/trả, đặt chỗ sách đang hết, theo dõi lịch sử và thanh toán phạt
- **Admin (Quản trị viên):** Quản lý sách, danh mục, độc giả, duyệt mượn/trả, xử lý phạt

**Phạm vi dự án:**
- Đồ án học phần, được refactor theo chuẩn Laravel Request Lifecycle
- Mục tiêu: Đạt chuẩn PHP Internship / Junior Backend
- Không phải production-scale, nhưng code maintainable và có thể mở rộng

---

## 2. Tính năng chính

### Reader
| Tính năng | Mô tả |
|-----------|-------|
| Mượn sách | Gửi yêu cầu mượn → Admin duyệt → Trừ số lượng kho |
| Trả sách | Gửi yêu cầu trả → Tính phạt tự động nếu trễ hạn → Admin duyệt |
| Đặt chỗ | Sách hết → Đặt chỗ vào hàng đợi → Thông báo khi có sách |
| Thanh toán phạt | Xem chi tiết phạt, gửi yêu cầu thanh toán |
| Lịch sử | Xem toàn bộ lịch sử mượn/trả/đặt chỗ |

### Admin
| Tính năng | Mô tả |
|-----------|-------|
| Quản lý sách | CRUD sách, upload ảnh bìa, cập nhật số lượng |
| Quản lý danh mục | CRUD danh mục sách |
| Quản lý độc giả | Xem, sửa, reset mật khẩu, export Excel |
| Duyệt mượn/trả | Approve/Reject yêu cầu mượn và trả sách |
| Quản lý phạt | Duyệt thanh toán, từ chối phiếu phạt |

### Hệ thống
- **Phân quyền:** 2 role (admin / reader) xử lý qua middleware
- **Thông báo:** Tự động gửi notification khi có sự kiện (mượn/trả/phạt/đặt chỗ)

---

## 3. Kiến trúc & Tư duy kỹ thuật

### Mô hình: Laravel Monolith (MVC + Middleware)

```
Request → Routing → Middleware Chain → Controller → Model → View/JSON
```

### Request Lifecycle áp dụng

| Layer | Vai trò | Thực hiện trong dự án |
|-------|---------|----------------------|
| **Routing** | Định tuyến URI → Controller | `routes/web.php` - phân tách rõ public/user/admin routes |
| **Middleware** | Authentication & Authorization | `auth` → `role:reader/admin` → `valid.user` |
| **Controller** | Orchestration only | Không chứa business logic, chỉ điều phối |
| **Model** | Business logic & Data access | Eloquent ORM, relationships, accessors |
| **View** | Render data đã chuẩn bị | Blade templates, không query DB |

### Nguyên tắc đã áp dụng

- ✅ **Controller chỉ orchestration** - Không chứa business rules
- ✅ **Middleware xử lý validation chung** - `EnsureValidNguoiDung` loại bỏ duplicate `instanceof` checks
- ✅ **Business rules tập trung** - Model methods + `config/library.php`
- ✅ **Không query DB trong View** - Sử dụng Model Accessors
- ✅ **Config-driven values** - Các giá trị nghiệp vụ đọc từ config

---

## 4. Business Logic đáng chú ý

### 4.1 Giới hạn số sách mượn tối đa
```php
// config/library.php
'max_books_per_user' => 5,

// BorrowController - Check trước khi tạo phiếu mượn
if ($currentBorrows >= config('library.max_books_per_user', 5)) {
    return response()->json(['message' => 'Đã mượn tối đa số sách cho phép']);
}
```

### 4.2 Kiểm tra phạt chưa thanh toán
```php
$hasUnpaidPhat = Phat::where('idNguoiDung', $userId)
    ->where('trangThaiThanhToan', '!=', 'paid')
    ->exists();

if ($hasUnpaidPhat) {
    // Không cho mượn sách mới
}
```

### 4.3 Tính phạt trễ hạn
```php
// Model Phat - Centralized calculation
public static function calculateFine(Carbon $dueDate, Carbon $returnDate): array
{
    $daysLate = $returnDate->gt($dueDate) 
        ? (int) ceil($dueDate->diffInHours($returnDate) / 24) 
        : 0;
    
    return [
        'soNgayTre' => $daysLate,
        'soTienPhat' => $daysLate * config('library.fine_per_day', 5000)
    ];
}
```

### 4.4 Queue đặt chỗ + Recalculate khi hủy
```php
// Khi user hủy đặt chỗ → Cập nhật lại thứ tự hàng đợi
DatCho::where('idSach', $idSach)
    ->where('status', 'active')
    ->orderBy('ngayDat')
    ->get()
    ->each(function ($item, $index) {
        $item->update(['queueOrder' => $index + 1]);
    });
```

### 4.5 Transaction cho thao tác ghi nhiều bảng
```php
DB::transaction(function () use ($userId, $idSach, ...) {
    $phieuMuon = PhieuMuon::create([...]);
    PhieuMuonChiTiet::create([...]);
    ThongBao::create([...]);
});
```

---

## 5. Hiệu năng & Clean Code

| Kỹ thuật | Áp dụng |
|----------|---------|
| **Pagination** | Tất cả list endpoints sử dụng `->paginate()` với config |
| **Eager Loading** | `->with('sach', 'phieuMuon.nguoiDung')` tránh N+1 queries |
| **100% Eloquent** | Không sử dụng `DB::table()` trong codebase |
| **Model Accessors** | `getStatusKeyAttribute()`, `getFormattedBorrowDateAttribute()` |
| **Blade Components** | `<x-status-badge :status="..." />` |
| **Config tập trung** | `config/library.php` chứa tất cả giá trị nghiệp vụ |

### Config nghiệp vụ (`config/library.php`)
```php
return [
    'fine_per_day' => 5000,           // VNĐ
    'max_borrow_days' => 14,          // Ngày
    'reservation_expire_days' => 14,  // Ngày
    'max_books_per_user' => 5,        // Cuốn
    
    'pagination' => [
        'books' => 20,
        'readers' => 25,
        'borrow_history' => 15,
    ],
];
```

---

## 6. Công nghệ sử dụng

| Thành phần | Công nghệ |
|------------|-----------|
| Backend | PHP 8.x, Laravel 12 |
| Database | MySQL 8.x |
| Frontend | Blade Templates, CSS |
| Web Server | Nginx + PHP-FPM |
| Server | Ubuntu 24.04 VPS |
| Version Control | Git |

---

## 7. Hướng dẫn cài đặt & Chạy local

### Yêu cầu
- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js (optional, cho assets)

### Các bước

```bash
# Clone repository
git clone <repo-url>
cd library-management-group-6

# Cài đặt dependencies
composer install

# Cấu hình environment
cp .env.example .env
php artisan key:generate

# Cấu hình database trong .env
DB_DATABASE=library_db
DB_USERNAME=root
DB_PASSWORD=your_password

# Chạy migrations và seeders
php artisan migrate
php artisan db:seed

# Chạy development server
php artisan serve
```

Truy cập: `http://localhost:8000`

---

## 8. Triển khai (Deployment)

Dự án được deploy trên VPS Ubuntu 24.04:

| Thành phần | Cấu hình |
|------------|----------|
| Web Server | Nginx reverse proxy |
| PHP | PHP 8.2-FPM |
| Database | MySQL 8.0 |
| SSL | Let's Encrypt (HTTPS) |
| Process Manager | Systemd |

**Quy trình deploy:**
1. Pull code từ Git
2. `composer install --no-dev`
3. `php artisan migrate --force`
4. `php artisan config:cache`
5. `php artisan route:cache`
6. Restart PHP-FPM

---

## 9. Trạng thái dự án

| Tiêu chí | Trạng thái |
|----------|------------|
| Tính năng core | ✅ Hoàn thành |
| Business logic | ✅ Đầy đủ, nhất quán |
| Code quality | ✅ Junior-ready |
| Documentation | ✅ README + code comments |
| Tests | ⚠️ Chưa có (out of scope) |
| Production-ready | ⚠️ Cần thêm monitoring, logging |

**Đánh giá:** Đạt chuẩn PHP Internship / Junior Backend

---

## 10. Ghi chú cho nhà tuyển dụng

### Quá trình phát triển
Dự án được phát triển qua 2 giai đoạn:
1. **Giai đoạn 1:** Đồ án học phần - ưu tiên "chạy được + đủ chức năng"
2. **Giai đoạn 2:** Refactor theo Laravel Request Lifecycle - đạt chuẩn Junior

### Những điểm đã cải thiện
- Loại bỏ duplicate validation (instanceof checks) → Middleware
- Thống nhất 100% Eloquent ORM (không còn DB::table)
- Business rules tập trung vào Model + Config
- Pagination cho tất cả list endpoints
- Transaction cho multi-table writes
- Eager loading tránh N+1 queries

### Sẵn sàng giải thích
- Kiến trúc Laravel Request Lifecycle
- Quyết định kỹ thuật: tại sao dùng Middleware thay vì check trong Controller
- Business logic: flow mượn/trả/phạt/đặt chỗ
- Trade-offs: những gì simplified cho scope internship

---

## Liên hệ

- **Email:** [ngocchanvupham@gmail.com]
- **GitHub:** [PHAMNGOCCHANVU]

---


