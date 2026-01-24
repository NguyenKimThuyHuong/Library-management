<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\PhieuMuonChiTiet;
use App\Models\PhieuMuon;
use App\Models\Sach;
use App\Models\DanhMuc;
use App\Models\Phat;
use App\Models\NguoiDung;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;


class HomepageLoginController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Issue #5 fix: Cache static stats (1 hour) - rarely change
        $staticStats = Cache::remember('homepage.static_stats', 3600, function () {
            return [
                'tongSach' => Sach::sum('soLuong'),
                'tongNguoiDung' => NguoiDung::where('vaiTro', 'reader')->count(),
                'tongPhieuMuon' => PhieuMuon::count(),
                'danhMucs' => DanhMuc::withCount('sach')->get(),
            ];
        });

        // Cache dynamic stats (5 minutes) - change more frequently
        $dynamicStats = Cache::remember('homepage.dynamic_stats', 300, function () {
            return [
                'sachYeuThich' => Sach::withCount('muonChiTiets')
                    ->orderByDesc('muon_chi_tiets_count')
                    ->take(4)
                    ->get(),
                'sachMoi' => Sach::latest()->take(6)->get(),
                'luotMuonHomNay' => PhieuMuonChiTiet::whereDate('created_at', Carbon::today())->count(),
                'sachDangMuon' => PhieuMuonChiTiet::where('ghiChu', 'borrow')
                    ->where('trangThaiCT', 'approved')
                    ->whereNull('return_date')
                    ->count(),
            ];
        });

        // User-specific data (no cache - changes per user)
        $userStats = [
            'tongPhat' => 0,
            'phieuMuonCuaToi' => collect(),
        ];

        if ($user) {
            $userStats['tongPhat'] = Phat::where('idNguoiDung', $user->idNguoiDung)
                ->where('trangThaiThanhToan', 'pending')
                ->sum('soTienPhat');

            $userStats['phieuMuonCuaToi'] = PhieuMuon::with(['chiTietPhieuMuon.sach'])
                ->where('idNguoiDung', $user->idNguoiDung)
                ->latest()
                ->take(5)
                ->get();
        }

        return view('user.homepage-login-user', array_merge(
            ['user' => $user],
            $staticStats,
            $dynamicStats,
            $userStats
        ));
    }
}
