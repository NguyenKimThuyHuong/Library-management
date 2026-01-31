<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\ThongBao;
use App\Models\Sach;
use App\Models\PhieuMuon;
use App\Models\PhieuMuonChiTiet;
use App\Models\DatCho;
use App\Models\Phat;
use App\Models\PhieuTra;
use Illuminate\Support\Facades\Log;

/**
 * BorrowController - Refactored Round 2
 * 
 * Changes:
 * - Removed all instanceof NguoiDung checks (handled by valid.user middleware)
 * - Replaced DB::table() with Eloquent Models
 * - Uses config('library.*') for business constants
 */
class BorrowController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'sachdangmuon');
        $user = Auth::user();

        $muonChiTiets = $muonChiTietsMoi = $datChos = collect();

        if ($activeTab === 'sachdangmuon') {
            $muonChiTiets = $user->muonChiTiets()
                ->where('trangThaiCT', 'approved')
                ->where('phieu_muon_chi_tiet.ghiChu', 'borrow')
                ->with('sach')
                ->get();
        }

        if ($activeTab === 'muonsachmoi') {
            $muonChiTietsMoi = $user->muonChiTiets()
                ->where('trangThaiCT', 'pending')
                ->where('phieu_muon_chi_tiet.ghiChu', 'borrow')
                ->with('sach')
                ->get();
        }

        if ($activeTab === 'datcho') {
            $datChos = $user->datChos()->with('sach')->get();
        }

        return view('user.trangmuontra(sachdangmuon)', [
            'activeTab' => $activeTab,
            'muonChiTiets' => $muonChiTiets,
            'muonChiTietsMoi' => $muonChiTietsMoi,
            'datChos' => $datChos
        ]);
    }

    /**
     * Nội dung tab Sách đang mượn (AJAX)
     */
    public function contentSachdangMuon()
    {
        $user = Auth::user();

        $muonChiTiets = $user->muonChiTiets()
            ->where('phieu_muon_chi_tiet.trangThaiCT', 'approved')
            ->where('phieu_muon_chi_tiet.ghiChu', 'borrow')
            ->with('sach', 'phieuMuon.nguoiDung')
            ->get();

        $soSachDangMuon = $muonChiTiets->count();
        $activeTab = 'sachdangmuon';
        $books = collect();

        return view('user.content-mtra-sachdangmuon', compact('muonChiTiets', 'soSachDangMuon', 'activeTab', 'books'));
    }

    /**
     * Nội dung tab Mượn sách mới (AJAX)
     */
    public function contentMuonSachMoi()
    {
        $books = Sach::where('trangThai', 'available')
            ->paginate(config('library.pagination.search_results', 12));

        $activeTab = 'muonsachmoi';
        return view('user.content-mtra-muonsachmoi', compact('books', 'activeTab'));
    }

    /**
     * Action trả sách
     */
    public function returnBook($idChiTiet)
    {
        $user = Auth::user();

        $chiTiet = PhieuMuonChiTiet::with(['sach', 'phieuMuon'])
            ->where('idPhieuMuonChiTiet', $idChiTiet)
            ->whereHas('phieuMuon', fn($q) => $q->where('idNguoiDung', $user->idNguoiDung))
            ->first();

        if (!$chiTiet) {
            return response()->json(['message' => 'Không tìm thấy thông tin sách cần trả.'], 404);
        }

        $returnDate = now();
        $dueDate = Carbon::parse($chiTiet->due_date);
        $borrowDate = Carbon::parse($chiTiet->borrow_date);

        // Calculate fine using Model method
        $phat = null;
        $fineData = Phat::calculateFine($dueDate, $returnDate);

        if ($fineData['soNgayTre'] > 0) {
            $phat = Phat::create([
                'idPhieuMuonChiTiet' => $chiTiet->idPhieuMuonChiTiet,
                'idNguoiDung' => $user->idNguoiDung,
                'soNgayTre' => $fineData['soNgayTre'],
                'soTienPhat' => $fineData['soTienPhat'],
                'trangThaiThanhToan' => 'pending',
                'ghiChu' => "Trả sách muộn {$fineData['soNgayTre']} ngày."
            ]);

            Log::info("Tạo phiếu phạt:", $phat->toArray());

            ThongBao::create([
                'idNguoiDung' => $user->idNguoiDung,
                'idSach' => $chiTiet->idSach,
                'loaiThongBao' => "Phạt trễ hạn",
                'noiDung' => "Bạn bị phạt {$fineData['soTienPhat']} VNĐ vì trả sách '{$chiTiet->sach->tenSach}' trễ {$fineData['soNgayTre']} ngày.",
                'thoiGianGui' => now(),
                'trangThai' => 'unread'
            ]);
        }

        try {
            $chiTiet->update([
                'trangThaiCT' => 'pending',
                'ghiChu' => 'return',
                'return_date' => $returnDate,
            ]);
        } catch (\Throwable $e) {
            Log::error("❌ Lỗi update chi tiết phiếu mượn: " . $e->getMessage());
            return response()->json(['message' => 'Có lỗi xảy ra khi trả sách'], 500);
        }

        $phieuTra = PhieuTra::create([
            'idPhieuMuonChiTiet' => $chiTiet->idPhieuMuonChiTiet,
            'idNguoiDung' => $user->idNguoiDung,
            'idSach' => $chiTiet->idSach,
            'ngayTra' => $returnDate,
            'ngayMuon' => $borrowDate,
            'hanTra' => $dueDate,
            'trangThai' => 'pending',
            'ghiChu' => "Đang chờ xử lý.",
        ]);

        Log::info("📗 Tạo phiếu trả:", $phieuTra->toArray());

        ThongBao::create([
            'idNguoiDung' => $user->idNguoiDung,
            'idSach' => $chiTiet->idSach,
            'idPhieuMuon' => $chiTiet->phieuMuon->idPhieuMuon,
            'loaiThongBao' => "Thông báo trả sách",
            'noiDung' => "Bạn đã gửi yêu cầu trả sách '{$chiTiet->sach->tenSach}'.",
            'thoiGianGui' => now(),
            'trangThai' => 'unread'
        ]);

        return response()->json([
            'message' => 'Yêu cầu trả sách đã được gửi, vui lòng chờ quản trị viên duyệt.',
            'data' => [
                'phieuTra' => $phieuTra,
                'phat' => $phat ?? null
            ]
        ]);
    }

    /**
     * Nội dung tab Đặt chỗ (AJAX)
     */
    public function contentDatCho()
    {
        $user = Auth::user();
        $datChos = $user->datChos()->with('sach')->get();

        return view('user.content-datcho', [
            'datChos' => $datChos,
            'activeTab' => 'datcho'
        ]);
    }

    /**
     * Action mượn sách - Uses Eloquent instead of DB::table()
     */
    public function borrow($idSach)
    {
        $user = Auth::user();
        $userId = $user->idNguoiDung;

        // TASK 3: Check stock availability before allowing borrow request
        $sach = Sach::find($idSach);
        if (!$sach) {
            return response()->json([
                'success' => false,
                'message' => '❌ Sách không tồn tại.'
            ]);
        }

        if ($sach->soLuong <= 0) {
            return response()->json([
                'success' => false,
                'message' => '❌ Sách đã hết, không thể mượn. Vui lòng đặt chỗ để được thông báo khi có sách.'
            ]);
        }

        if ($sach->trangThai !== 'available') {
            return response()->json([
                'success' => false,
                'message' => '❌ Sách hiện không khả dụng.'
            ]);
        }

        // Check unpaid fines
        $hasUnpaidPhat = Phat::where('idNguoiDung', $userId)
            ->where('trangThaiThanhToan', '!=', 'paid')
            ->exists();

        if ($hasUnpaidPhat) {
            return response()->json([
                'success' => false,
                'message' => '❌ Bạn còn tiền phạt chưa duyệt thanh toán, không thể mượn sách mới.'
            ]);
        }

        // Check already borrowed
        $alreadyBorrowed = PhieuMuonChiTiet::whereHas('phieuMuon', fn($q) => $q->where('idNguoiDung', $userId))
            ->where('idSach', $idSach)
            ->whereIn('trangThaiCT', ['pending', 'approved'])
            ->where('ghiChu', 'borrow')
            ->whereNull('return_date')
            ->exists();

        if ($alreadyBorrowed) {
            return response()->json([
                'success' => false,
                'message' => '❌ Bạn đã mượn cuốn sách này rồi.'
            ]);
        }

        // Check max books per user
        $currentBorrows = PhieuMuonChiTiet::whereHas('phieuMuon', fn($q) => $q->where('idNguoiDung', $userId))
            ->where('trangThaiCT', 'approved')
            ->where('ghiChu', 'borrow')
            ->whereNull('return_date')
            ->count();

        $maxBooks = config('library.max_books_per_user', 5);
        if ($currentBorrows >= $maxBooks) {
            return response()->json([
                'success' => false,
                'message' => "❌ Bạn đã mượn tối đa {$maxBooks} cuốn sách. Vui lòng trả sách trước khi mượn thêm."
            ]);
        }

        $today = Carbon::today();
        $dueDate = $today->copy()->addDays(config('library.max_borrow_days', 14));

        DB::transaction(function () use ($userId, $idSach, $today, $dueDate, $user) {
            // Create PhieuMuon using Eloquent
            $phieuMuon = PhieuMuon::create([
                'idNguoiDung' => $userId,
                'ngayMuon' => $today,
                'hanTra' => $dueDate,
                'trangThai' => 'pending',
                'ghiChu' => "Phiếu mượn của {$user->hoTen}",
            ]);

            // Create PhieuMuonChiTiet using Eloquent
            PhieuMuonChiTiet::create([
                'idPhieuMuon' => $phieuMuon->idPhieuMuon,
                'idSach' => $idSach,
                'borrow_date' => $today,
                'due_date' => $dueDate,
                'trangThaiCT' => 'pending',
                'ghiChu' => 'borrow',
            ]);

            $sach = Sach::find($idSach);
            ThongBao::create([
                'idNguoiDung' => $userId,
                'idSach' => $idSach,
                'idPhieuMuon' => $phieuMuon->idPhieuMuon,
                'loaiThongBao' => 'borrow',
                'noiDung' => "Yêu cầu mượn sách {$sach->tenSach} đã được gửi, vui lòng chờ quản trị viên duyệt",
                'thoiGianGui' => now(),
                'trangThai' => 'unread'
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Yêu cầu mượn sách đã được gửi, vui lòng chờ quản trị viên duyệt.'
        ]);
    }

    /**
     * Action đặt chỗ - Uses Eloquent instead of DB::table()
     */
    public function reserve($idSach)
    {
        $user = Auth::user();
        $userId = $user->idNguoiDung;
        $today = Carbon::today();

        // Check already reserved using Eloquent
        $alreadyReserved = DatCho::where('idNguoiDung', $userId)
            ->where('idSach', $idSach)
            ->where('status', 'active')
            ->exists();

        if ($alreadyReserved) {
            return response()->json([
                'success' => false,
                'message' => '❌ Bạn đã đặt chỗ sách này rồi.'
            ]);
        }

        $queueOrder = DatCho::where('idSach', $idSach)->count() + 1;
        $expireDate = $today->copy()->addDays(config('library.reservation_expire_days', 14));

        DB::transaction(function () use ($userId, $idSach, $today, $queueOrder, $expireDate) {
            // Create DatCho using Eloquent
            $datCho = DatCho::create([
                'idNguoiDung' => $userId,
                'idSach' => $idSach,
                'ngayDat' => $today,
                'queueOrder' => $queueOrder,
                'status' => 'active',
                'thoiGianHetHan' => $expireDate,
            ]);

            $sach = Sach::find($idSach);
            ThongBao::create([
                'idNguoiDung' => $userId,
                'idSach' => $idSach,
                'idDatCho' => $datCho->idDatCho,
                'loaiThongBao' => 'reserve',
                'noiDung' => "Bạn đã đặt chỗ sách {$sach->tenSach} thành công! Hết hạn: {$expireDate->format('d/m/Y')}",
                'thoiGianGui' => now(),
                'trangThai' => 'unread'
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Bạn đã đặt chỗ sách thành công!'
        ]);
    }
}
