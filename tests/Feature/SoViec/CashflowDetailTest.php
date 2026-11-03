<?php

use App\Models\User;
use App\Models\WorkLedgerEntry;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(RolePermissionSeeder::class);
});

// Trang CHI TIẾT THU CHI trong module Sổ việc ngoài (Billy chốt
// 03/11/2026, hướng A): bảng chi tiết của Panel thu chi chỉ nằm
// ở khu quản trị — trang chủ chỉ còn 3 số tổng. Trang dùng quyền
// soviec.view, không tạo module/quyền riêng (lệ dự án meomaymon).

test('khách chưa đăng nhập không vào được trang chi tiết thu chi', function () {
    $this->get('/admin/chi-tiet-thu-chi')->assertRedirect('/login');
});

test('người dùng không có quyền soviec.view bị chặn 403', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/admin/chi-tiet-thu-chi')
        ->assertForbidden();
});

test('người có quyền soviec.view xem được chi tiết khoản chi hosting, ngày ghi đã thống nhất 03/11', function () {
    $user = User::factory()->create();
    $user->givePermissionTo('soviec.view');

    $response = $this->actingAs($user)->get('/admin/chi-tiet-thu-chi');

    $response->assertOk();
    $response->assertSee('Hosting Laravel Cloud — app');
    $response->assertSee('-$0.54');
    $response->assertSee('Hosting Laravel Cloud — database');
    $response->assertSee('-$0.06');
    // Ngày ghi thống nhất là ngày chốt số 03/11/2026 ở cả hai trang.
    $response->assertSee('03/11/2026');
    $response->assertDontSee('28/10/2026');
    // Tổng chi theo USD.
    $response->assertSee('$0.60');
});

test('dòng Đã thu hiện ở trang chi tiết kèm tên khách — thông tin nội bộ chỉ ở backend', function () {
    WorkLedgerEntry::create([
        'work_date' => '2026-11-01',
        'title' => 'Việc đã thu tiền thật',
        'client' => 'Khách bí mật A',
        'amount' => 1900000,
        'status' => 'da_thu',
    ]);

    $user = User::factory()->create();
    $user->givePermissionTo('soviec.view');

    $response = $this->actingAs($user)->get('/admin/chi-tiet-thu-chi');

    $response->assertOk();
    $response->assertSee('Việc đã thu tiền thật');
    $response->assertSee('Khách bí mật A');
    $response->assertSee('+1.900.000đ');
});
