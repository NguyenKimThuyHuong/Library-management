<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NguoiDung;
use App\Models\Sach;
use App\Models\PhieuMuonChiTiet;
use Illuminate\Support\Facades\Cache;

class DashBoardController extends Controller
{
    public function dashboard()
    {
        // Issue #5 & #8 fix: Cache stats and use simple where instead of whereRaw
        $stats = Cache::remember('admin.dashboard_stats', 300, function () {
            $totalBooks = Sach::sum('soLuong');

            $totalReaders = NguoiDung::where('vaiTro', 'reader')->count();

            // Issue #8 fix: Use simple where instead of whereRaw with LOWER/TRIM
            $booksBorrowed = PhieuMuonChiTiet::where('trangThaiCT', 'approved')
                ->where('ghiChu', 'borrow')
                ->whereNull('return_date')
                ->count();

            $booksAvailable = $totalBooks - $booksBorrowed;

            $booksOverdue = Sach::whereHas('muonChiTiets', function ($q) {
                $q->where('trangThaiCT', 'approved')
                    ->where('ghiChu', 'borrow')
                    ->whereNull('return_date')
                    ->where('due_date', '<', now());
            })->count();

            $topBooks = Sach::withCount(['muonChiTiets as timesBorrowed' => function ($q) {
                $q->where('trangThaiCT', 'approved')
                    ->where('ghiChu', 'borrow');
            }])
                ->orderByDesc('timesBorrowed')
                ->take(5)
                ->get();

            return [
                'totalBooks' => $totalBooks,
                'totalReaders' => $totalReaders,
                'booksBorrowed' => $booksBorrowed,
                'booksAvailable' => $booksAvailable,
                'booksOverdue' => $booksOverdue,
                'bookStatusData' => [
                    'Đang mượn' => $booksBorrowed,
                    'Sẵn có' => $booksAvailable,
                    'Quá hạn' => $booksOverdue
                ],
                'topBookLabels' => $topBooks->pluck('tenSach'),
                'topBookValues' => $topBooks->pluck('timesBorrowed'),
            ];
        });

        // Readers list with borrow count - use Eloquent consistently
        $readers = NguoiDung::where('vaiTro', 'reader')
            ->withCount(['phieuMuons as soSachDangMuon' => function ($query) {
                $query->whereHas('chiTietPhieuMuon', function ($q) {
                    $q->where('trangThaiCT', 'approved')
                        ->where('ghiChu', 'borrow')
                        ->whereNull('return_date');
                });
            }])
            ->get(['idNguoiDung', 'hoTen', 'email', 'soDienThoai']);

        return view('admin.dashboard-admin', array_merge($stats, ['readers' => $readers]));
    }
}
