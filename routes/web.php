<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BorrowReturnController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashBoardController;
use App\Http\Controllers\Admin\FineMoneyController;
use App\Http\Controllers\Admin\ReaderController;
use App\Http\Controllers\Admin\SignupController;
use App\Http\Controllers\HomepageLoginController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\User\BorrowController;
use App\Http\Controllers\User\DatChoController;
use App\Http\Controllers\User\HelpController;
use App\Http\Controllers\User\HomepageUserController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\SearchBookController;
use App\Http\Controllers\User\ThanhToanController;
use App\Http\Controllers\User\TrangLichSuMuonTraController;
use App\Http\Controllers\User\UserInfoController;
use App\Http\Controllers\User\UserSettingController;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomepageLoginController::class, 'index']);
Route::get('/user/homepage-login-user', [HomepageLoginController::class, 'index'])
    ->name('user.homepage.login');

Route::redirect('/login', '/admin/login-admin')->name('login');

// Public/static user pages (no user-specific data)
Route::prefix('user')->group(function () {
    Route::view('/signup-successful-user', 'user.signup-successful-user');

    // Auth pages
    Route::get('/login-user', [UserAuthController::class, 'showLoginForm'])->name('user.login');
    Route::post('/login-user', [UserAuthController::class, 'login'])->name('user.login.submit');

    Route::get('/signup-user', [UserAuthController::class, 'showSignupForm'])->name('user.signup');
    Route::post('/signup-user', [UserAuthController::class, 'signup'])->name('user.signup.submit');

    Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');
});

/*
|--------------------------------------------------------------------------
| User routes (authenticated readers)
|--------------------------------------------------------------------------
*/

Route::prefix('user')->middleware(['auth', 'role:reader', 'valid.user'])->group(function () {
    // Pages (HTML)
    Route::get('/homepage-user', [HomepageUserController::class, 'index'])
        ->name('user.homepage-user');

    Route::get('/search-book-user', [SearchBookController::class, 'index'])
        ->name('user.search-book-user');

    // Normalize dirty URI; keep original route name to avoid changing views
    Route::get('/trang-muon-tra', [BorrowController::class, 'index'])
        ->name('user.trangmuontra(sachdangmuon)');
    Route::redirect('/trangmuontra(sachdangmuon)', '/user/trang-muon-tra');

    Route::get('/content-mtra-sachdangmuon', [BorrowController::class, 'contentSachdangMuon'])
        ->name('user.content-mtra-sachdangmuon');
    Route::get('/content-mtra-muonsachmoi', [BorrowController::class, 'contentMuonSachMoi'])
        ->name('user.content-mtra-muonsachmoi');

    Route::get('/datchosach', [DatChoController::class, 'index'])->name('user.datchosach');
    Route::get('/content-datchosach', [DatChoController::class, 'contentDatChoSach']);
    Route::get('/content-sachhot', [DatChoController::class, 'contentSachHot']);

    Route::get('/tranglichmuontra', [TrangLichSuMuonTraController::class, 'index'])->name('user.tranglichmuontra');
    Route::get('/content-all-lsmn', [TrangLichSuMuonTraController::class, 'contentAll']);
    Route::get('/content-datra-lsmn', [TrangLichSuMuonTraController::class, 'contentDaTra']);
    Route::get('/content-dangmuon-lsmn', [TrangLichSuMuonTraController::class, 'contentDangMuon']);
    Route::get('/content-tratre-lsmn', [TrangLichSuMuonTraController::class, 'contentTraTre']);
    Route::get('/content-datcho', [TrangLichSuMuonTraController::class, 'contentDatCho']);

    Route::get('/info-user', [UserInfoController::class, 'show'])->name('user.info-user');
    Route::post('/info/update', [UserInfoController::class, 'update'])->name('user.info.update');

    Route::get('/setting-user', [UserSettingController::class, 'showChangePasswordForm'])->name('user.setting-user');
    Route::post('/setting-user/change-password', [UserSettingController::class, 'changePassword'])
        ->name('user.setting-user.change-password');

    Route::get('/trangphat', [ThanhToanController::class, 'index'])->name('user.trangphat');
    Route::get('/content-trangphat', [ThanhToanController::class, 'contentThanhToan'])->name('user.content-trangphat');
    Route::view('/content-trangphat-thanhtoan', 'user.content-trangphat-thanhtoan');
    Route::post('/xac-nhan-thanh-toan', [ThanhToanController::class, 'xacNhanThanhToan'])
        ->name('user.xac-nhan-thanh-toan');

    Route::get('/help-user', [HelpController::class, 'index'])->name('user.help');

    // Actions (JSON)
    Route::post('/return-book-btn/{idChiTiet}', [BorrowController::class, 'returnBook'])->name('user.return-book');
    Route::post('/datchosach/reserve/{idSach}', [DatChoController::class, 'reserve'])->name('user.datcho.reserve');
    Route::post('/datchosach/cancel/{idDatCho}', [DatChoController::class, 'cancel'])->name('user.datcho.cancel');
});

// Actions without /user prefix (legacy URIs used by existing JS)
Route::middleware(['auth', 'role:reader'])->group(function () {
    Route::post('/borrow-book/{id}', [BorrowController::class, 'borrow'])->name('borrow.book');
    Route::post('/reserve-book/{id}', [BorrowController::class, 'reserve'])->name('reserve.book');
    Route::post('/notification/read/{id}', [NotificationController::class, 'markAsRead'])->name('notification.read');
});

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    // Public admin auth
    Route::get('/login-admin', [AdminAuthController::class, 'showLoginForm'])->name('admin.login-admin');
    Route::post('/login-admin', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Pages (HTML)
    Route::view('/homepage-admin', 'admin.homepage-admin')->name('admin.homepage-admin');

    Route::get('/dashboard-admin', [DashBoardController::class, 'dashboard'])->name('admin.dashboard-admin');

    // Admin signup (canonical)
    Route::get('/signup-admin', [SignupController::class, 'showForm'])->name('admin.signup-admin');
    Route::post('/signup-admin', [SignupController::class, 'register'])->name('admin.signup.submit');
    Route::view('/signup-successful-admin', 'admin.signup-successful-admin')->name('admin.signup-successful-admin');

    // Book management
    Route::get('/book-management-admin', [BookController::class, 'index'])->name('admin.books.index');
    Route::post('/book-management-admin', [BookController::class, 'store'])->name('admin.books.store');
    Route::put('/book-management-admin/{id}', [BookController::class, 'update'])->name('admin.books.update');
    Route::delete('/book-management-admin/{id}', [BookController::class, 'destroy'])->name('admin.books.destroy');

    // Category management
    Route::get('/category-management-admin', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/category-management-admin', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::put('/category-management-admin/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/category-management-admin/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Reader management
    Route::get('/reader-management-admin', [ReaderController::class, 'index'])->name('admin.readers');
    Route::get('/reader-management-admin/export', [ReaderController::class, 'export'])->name('admin.readers.export');
    Route::put('/reader-management-admin/resetpw/{id}', [ReaderController::class, 'resetPassword'])->name('admin.readers.resetpw');
    Route::put('/reader-management-admin/{id}', [ReaderController::class, 'update'])->name('admin.reader.update');
    Route::delete('/reader-management-admin/{id}', [ReaderController::class, 'destroy'])->name('admin.reader.destroy');

    // Borrow/return management (JSON actions)
    Route::get('/borrow-return-management-admin', [BorrowReturnController::class, 'manageBorrowReturns'])
        ->name('admin.borrow-returns');
    Route::post('/approve-return/{idChiTiet}', [BorrowReturnController::class, 'approveReturn'])->name('admin.approve-return');
    Route::post('/approve-borrow/{idChiTiet}', [BorrowReturnController::class, 'approveBorrow'])->name('admin.approve-borrow');

    // Fine management
    Route::get('/finemoney-management-admin', [FineMoneyController::class, 'index'])->name('admin.finemoney.index');
    Route::post('/fines/{id}/update-status', [FineMoneyController::class, 'approveFine'])->name('admin.fines.approve');
    Route::post('/fines/{id}/reject', [FineMoneyController::class, 'rejectFine'])->name('admin.fines.reject');
});
