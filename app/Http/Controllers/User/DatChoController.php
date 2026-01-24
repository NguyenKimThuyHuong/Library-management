<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\DatCho;
use App\Models\Sach;
use App\Models\ThongBao;
use App\Models\PhieuMuonChiTiet;

/**
 * DatChoController - Refactored Round 2
 * 
 * Changes:
 * - Removed all instanceof NguoiDung checks (handled by valid.user middleware)
 * - Replaced DB::table() with Eloquent Models
 */
class DatChoController extends Controller
{
    /**
     * Trang chính Đặt chỗ sách
     */
    public function index()
    {
        return view('user.datchosach');
    }

    /**
     * Nội dung Đặt chỗ của tôi (AJAX)
     */
    public function contentDatChoSach()
    {
        $user = Auth::user();

        $datChos = $user->datChos()
            ->where('status', 'active')
            ->with('sach')
            ->get();

        return view('user.content-datchosach', compact('datChos'));
    }

    /**
     * Nội dung Sách hot (AJAX)
     */
    public function contentSachHot()
    {
        $sachsHot = Sach::with('danhMuc')
            ->withCount(['datChos as dat_chos_count' => function ($query) {
                $query->whereIn('status', ['active'])
                    ->select(DB::raw('count(distinct idNguoiDung)'));
            }])
            ->where('soLuong', 0)
            ->orderByDesc('dat_chos_count')
            ->take(6)
            ->get();

        if ($sachsHot->count() < 6) {
            $sachsHot = Sach::with('danhMuc')
                ->withCount(['datChos as dat_chos_count' => function ($query) {
                    $query->whereIn('status', ['active'])
                        ->select(DB::raw('count(distinct idNguoiDung)'));
                }])
                ->where('soLuong', 0)
                ->get();
        }

        return view('user.content-sachhot', compact('sachsHot'));
    }

    /**
     * Action Đặt chỗ - Uses Eloquent instead of DB::table()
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

        // Check active borrow using Eloquent
        $hasActiveBorrow = PhieuMuonChiTiet::whereHas('phieuMuon')
            ->where('idSach', $idSach)
            ->where('trangThaiCT', 'approved')
            ->where('ghiChu', 'borrow')
            ->exists();

        $activeReservations = DatCho::where('idSach', $idSach)
            ->where('status', 'active')
            ->count();

        $queueOrder = 1 + $activeReservations + ($hasActiveBorrow ? 1 : 0);
        $expireDate = $today->copy()->addDays(config('library.reservation_expire_days', 14));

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

        return response()->json([
            'success' => true,
            'message' => 'Bạn đã đặt chỗ sách thành công!'
        ]);
    }

    /**
     * Action Hủy đặt chỗ
     */
    public function cancel($idDatCho)
    {
        $user = Auth::user();

        $datCho = DatCho::where('idDatCho', $idDatCho)
            ->where('idNguoiDung', $user->idNguoiDung)
            ->first();

        if (!$datCho) {
            return response()->json(['message' => 'Không tìm thấy đặt chỗ.'], 404);
        }

        $sach = $datCho->sach;

        ThongBao::create([
            'idNguoiDung' => $user->idNguoiDung,
            'idSach' => $datCho->idSach,
            'idDatCho' => $idDatCho,
            'loaiThongBao' => 'cancel',
            'noiDung' => "Bạn đã hủy đặt chỗ sách {$sach->tenSach}.",
            'thoiGianGui' => now(),
            'trangThai' => 'unread'
        ]);

        // Update using Eloquent
        DatCho::where('idNguoiDung', $user->idNguoiDung)
            ->where('idSach', $datCho->idSach)
            ->update(['status' => 'cancelled']);

        DatCho::where('idSach', $datCho->idSach)
            ->where('status', 'active')
            ->orderBy('ngayDat')
            ->get()
            ->each(function ($item, $index) {
                $item->update(['queueOrder' => $index + 1]);
            });

        return response()->json(['message' => 'Bạn đã hủy đặt chỗ sách thành công!']);
    }
}
