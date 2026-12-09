<?php

use App\Http\Controllers\Admin\BusinessController as AdminBusinessController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\RegionController as AdminRegionController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Owner\AnalyticsController as OwnerAnalyticsController;
use App\Http\Controllers\Owner\BusinessController as OwnerBusinessController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\PromotionController as OwnerPromotionController;
use App\Http\Controllers\Owner\ReviewController as OwnerReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\BusinessController as PublicBusinessController;
use App\Http\Controllers\Public\ExploreController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MapController;
use App\Http\Controllers\User\BookmarkController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ReportController;
use App\Http\Controllers\User\ReviewController as UserReviewController;
use App\Http\Controllers\User\SubmissionController as UserSubmissionController;
use App\Http\Controllers\Webhook\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', HomeController::class)->name('home');
Route::get('/jelajahi', [ExploreController::class, 'index'])->name('explore.index');
Route::get('/hidden-gems', [ExploreController::class, 'hiddenGems'])->name('hidden-gems.index');
Route::get('/peta', [MapController::class, 'index'])->name('map.index');
Route::get('/bisnis/{business:slug}', [PublicBusinessController::class, 'show'])->name('businesses.show');
Route::get('/bisnis/{business:slug}/klik/{type}', [PublicBusinessController::class, 'trackClick'])->name('businesses.click');

// Midtrans Webhook (CSRF exempt in bootstrap/app.php)
Route::post('/webhooks/midtrans', [MidtransWebhookController::class, 'handle'])->name('webhooks.midtrans');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Profile (All authenticated roles)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Public Interactions (Bookmarks, Reviews, Reports) - any active authenticated user
    Route::middleware(['role:user,owner,admin', 'throttle:interactions'])->group(function () {
        Route::post('/bisnis/{business:slug}/bookmark', [BookmarkController::class, 'toggle'])->name('businesses.bookmark.toggle');
        Route::post('/bisnis/{business:slug}/ulasan', [UserReviewController::class, 'store'])->name('businesses.reviews.store');
        Route::patch('/ulasan/{review}', [UserReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/ulasan/{review}', [UserReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::post('/bisnis/{business:slug}/lapor', [ReportController::class, 'store'])->name('businesses.reports.store');
    });

    // User Portal (strictly role:user for user dashboard, or user submissions/bookmarks)
    Route::prefix('user')->name('user.')->middleware('role:user')->group(function () {
        Route::get('/dashboard', UserDashboardController::class)->name('dashboard');
        Route::get('/bookmark', [BookmarkController::class, 'index'])->name('bookmarks.index');
        Route::get('/ulasan', [UserReviewController::class, 'index'])->name('reviews.index');
        Route::get('/pengajuan', [UserSubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/pengajuan/buat', [UserSubmissionController::class, 'create'])->name('submissions.create');
        Route::post('/pengajuan', [UserSubmissionController::class, 'store'])->name('submissions.store');
        Route::get('/pengajuan/{submission}', [UserSubmissionController::class, 'show'])->name('submissions.show');
        Route::get('/pengajuan/{submission}/edit', [UserSubmissionController::class, 'edit'])->name('submissions.edit');
        Route::put('/pengajuan/{submission}', [UserSubmissionController::class, 'update'])->name('submissions.update');
    });

    // Owner Portal (role:owner)
    Route::prefix('owner')->name('owner.')->middleware('role:owner')->group(function () {
        Route::get('/dashboard', OwnerDashboardController::class)->name('dashboard');
        Route::get('/bisnis', [OwnerBusinessController::class, 'index'])->name('businesses.index');
        Route::get('/bisnis/buat', [OwnerBusinessController::class, 'create'])->name('businesses.create');
        Route::post('/bisnis', [OwnerBusinessController::class, 'store'])->name('businesses.store');
        Route::get('/bisnis/{business}/edit', [OwnerBusinessController::class, 'edit'])->name('businesses.edit');
        Route::put('/bisnis/{business}', [OwnerBusinessController::class, 'update'])->name('businesses.update');
        Route::post('/bisnis/{business}/ajukan-hapus', [OwnerBusinessController::class, 'requestDeletion'])->name('businesses.request-deletion');

        Route::post('/bisnis/{business}/foto', [OwnerBusinessController::class, 'storePhoto'])->name('businesses.photos.store');
        Route::delete('/bisnis/{business}/foto/{photo}', [OwnerBusinessController::class, 'destroyPhoto'])->name('businesses.photos.destroy');
        Route::post('/bisnis/{business}/produk', [OwnerBusinessController::class, 'storeProduct'])->name('businesses.products.store');
        Route::delete('/bisnis/{business}/produk/{product}', [OwnerBusinessController::class, 'destroyProduct'])->name('businesses.products.destroy');
        Route::put('/bisnis/{business}/jam-operasional', [OwnerBusinessController::class, 'updateHours'])->name('businesses.hours.update');

        Route::get('/ulasan', [OwnerReviewController::class, 'index'])->name('reviews.index');
        Route::post('/ulasan/{review}/balas', [OwnerReviewController::class, 'reply'])->name('reviews.reply');

        Route::get('/promosi', [OwnerPromotionController::class, 'index'])->name('promotions.index');
        Route::post('/promosi/checkout', [OwnerPromotionController::class, 'checkout'])->name('promotions.checkout');
        Route::get('/transaksi/{transaction}', [OwnerPromotionController::class, 'showTransaction'])->name('transactions.show');
        Route::get('/transaksi/{transaction}/status', [OwnerPromotionController::class, 'status'])->name('transactions.status');
        Route::post('/transaksi/{transaction}/simulasi', [OwnerPromotionController::class, 'simulate'])->name('transactions.simulate');
        Route::post('/transaksi/{transaction}/cek-status', [OwnerPromotionController::class, 'syncMidtransStatus'])->name('transactions.sync-status');
        Route::post('/transaksi/{transaction}/muat-ulang-midtrans', [OwnerPromotionController::class, 'refreshMidtransToken'])->name('transactions.refresh-midtrans');
        Route::post('/transaksi/{transaction}/upload-bukti', [OwnerPromotionController::class, 'uploadProof'])->name('transactions.upload-proof');

        Route::get('/analitik', [OwnerAnalyticsController::class, 'index'])->name('analytics.index');
    });

    // Admin Portal (role:admin)
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::get('/bisnis', [AdminBusinessController::class, 'index'])->name('businesses.index');
        Route::get('/bisnis/{business}', [AdminBusinessController::class, 'show'])->name('businesses.show');
        Route::post('/bisnis/{business}/verifikasi', [AdminBusinessController::class, 'verify'])->name('businesses.verify');

        Route::get('/pengajuan', [AdminSubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/pengajuan/{submission}', [AdminSubmissionController::class, 'show'])->name('submissions.show');
        Route::post('/pengajuan/{submission}/status', [AdminSubmissionController::class, 'updateStatus'])->name('submissions.status');

        Route::get('/ulasan', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::post('/ulasan/{review}/moderasi', [AdminReviewController::class, 'moderate'])->name('reviews.moderate');

        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::post('/laporan/{report}/tindaklanjut', [AdminReportController::class, 'resolve'])->name('reports.resolve');

        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/pengguna/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::post('/pengguna/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');

        Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/wilayah', [AdminRegionController::class, 'index'])->name('regions.index');
        Route::post('/wilayah', [AdminRegionController::class, 'store'])->name('regions.store');
        Route::put('/wilayah/{region}', [AdminRegionController::class, 'update'])->name('regions.update');
        Route::delete('/wilayah/{region}', [AdminRegionController::class, 'destroy'])->name('regions.destroy');

        Route::get('/paket-promosi', [AdminPackageController::class, 'index'])->name('packages.index');
        Route::post('/paket-promosi', [AdminPackageController::class, 'store'])->name('packages.store');
        Route::put('/paket-promosi/{package}', [AdminPackageController::class, 'update'])->name('packages.update');
        Route::delete('/paket-promosi/{package}', [AdminPackageController::class, 'destroy'])->name('packages.destroy');

        Route::get('/promosi', [AdminPromotionController::class, 'index'])->name('promotions.index');
        Route::post('/promosi/cek-kedaluwarsa', [AdminPromotionController::class, 'expireCheck'])->name('promotions.expire-check');
        Route::post('/transaksi/{transaction}/verifikasi', [AdminPromotionController::class, 'verifyTransaction'])->name('transactions.verify');

        Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
