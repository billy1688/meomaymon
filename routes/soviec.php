<?php

use App\Http\Controllers\SoViec\CashflowDetailController;
use App\Http\Controllers\SoViec\WorkLedgerController;
use Illuminate\Support\Facades\Route;

// Module Sổ việc ngoài — khu backend, bắt buộc đăng nhập.
// Quyền chi tiết (xem/tạo/sửa/xoá) khai trong controller.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('so-viec', WorkLedgerController::class)
        ->except(['show'])
        ->parameters(['so-viec' => 'entry'])
        ->names('soviec');

    // Trang Chi tiết thu chi: bảng chi tiết của Panel thu chi —
    // trang chủ chỉ hiện số tổng (Billy chốt 03/11/2026, hướng A),
    // chi tiết từng khoản chỉ xem ở đây (quyền soviec.view).
    Route::get('chi-tiet-thu-chi', [CashflowDetailController::class, 'index'])
        ->name('soviec.thuchi');
});
