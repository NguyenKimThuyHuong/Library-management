<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Phat;

/**
 * TrangLichSuMuonTraController - Refactored Round 2
 * 
 * Changes:
 * - Removed all instanceof NguoiDung checks (handled by valid.user middleware)
 * - Added pagination to list endpoints
 */
class TrangLichSuMuonTraController extends Controller
{
    /**
     * Trang chính lịch sử mượn trả
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $tongMuon = $user->muonChiTiets()->count();

        $daTra = $user->muonChiTiets()
            ->where('trangThaiCT', 'approved')
            ->where('phieu_muon_chi_tiet.ghiChu', 'return')
            ->count();

        $tongPhat = Phat::where('idNguoiDung', $user->idNguoiDung)
            ->where('trangThaiThanhToan', 'pending')
            ->sum('soTienPhat');

        $activeTab = $request->query('tab', 'tatca');

        return view('user.tranglichmuontra', compact(
            'activeTab',
            'tongMuon',
            'daTra',
            'tongPhat'
        ));
    }

    /**
     * Nội dung tab "Tất cả" - with pagination
     */
    public function contentAll()
    {
        $user = Auth::user();

        $muonChiTiets = $user->muonChiTiets()
            ->with('sach')
            ->paginate(config('library.pagination.borrow_history', 15));
        
        $datChos = $user->datChos()->with('sach')->get();

        return view('user.content-all-lsmn', compact('muonChiTiets', 'datChos'));
    }

    /**
     * Nội dung tab "Đang mượn" - with pagination
     */
    public function contentDangMuon()
    {
        $user = Auth::user();

        $muonChiTiets = $user->muonChiTiets()
            ->where('trangThaiCT', 'approved')
            ->where('phieu_muon_chi_tiet.ghiChu', 'borrow')
            ->with('sach')
            ->paginate(config('library.pagination.borrow_history', 15));

        return view('user.content-dangmuon-lsmn', compact('muonChiTiets'));
    }

    /**
     * Nội dung tab "Đã trả" - with pagination
     */
    public function contentDaTra()
    {
        $user = Auth::user();

        $muonChiTiets = $user->muonChiTiets()
            ->where('trangThaiCT', 'approved')
            ->where('phieu_muon_chi_tiet.ghiChu', 'return')
            ->with('sach')
            ->paginate(config('library.pagination.borrow_history', 15));

        return view('user.content-datra-lsmn', compact('muonChiTiets'));
    }

    /**
     * Nội dung tab "Trả trễ" - with pagination
     */
    public function contentTraTre()
    {
        $user = Auth::user();

        $muonChiTiets = $user->muonChiTiets()
            ->where('trangThaiCT', 'approved')
            ->whereNotNull('return_date')
            ->whereColumn('return_date', '>', 'due_date')
            ->with(['sach', 'phieuMuon'])
            ->paginate(config('library.pagination.borrow_history', 15));

        return view('user.content-tratre-lsmn', compact('muonChiTiets'));
    }

    /**
     * Nội dung tab "Đặt chỗ"
     */
    public function contentDatCho()
    {
        $user = Auth::user();

        $datChos = $user->datChos()
            ->with('sach')
            ->where('status', 'approved')
            ->paginate(config('library.pagination.borrow_history', 15));

        return view('user.content-datcho', compact('datChos'));
    }
}
