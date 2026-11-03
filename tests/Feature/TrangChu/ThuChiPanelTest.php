<?php

use App\Models\Expense;
use App\Models\WorkLedgerEntry;

beforeEach(function () {
    $this->withoutVite();
});

// Panel THU CHI ở trang chủ — sau khi Billy chốt lại trưa
// 03/11/2026 theo HƯỚNG A: trang chủ chỉ hiện 3 SỐ TỔNG (Tổng
// thu / Tổng chi / Còn lại), KHÔNG hiển thị chi tiết từng khoản.
// Bảng chi tiết đầy đủ nằm ở khu quản trị, trong module Sổ việc
// ngoài (trang Chi tiết thu chi — test ở
// tests/Feature/SoViec/CashflowDetailTest.php).

test('panel thu chi chỉ hiện số tổng, không hiện chi tiết 2 khoản chi hosting', function () {
    // 2 khoản chi mở đầu được nạp ngay trong migration tạo bảng expenses:
    // hosting Laravel Cloud kỳ 22/10–21/11 — app $0.54, database $0.06
    // (số chốt của kỳ, Billy chốt 03/11/2026, ngày ghi thống nhất 03/11/2026).
    expect(Expense::count())->toBe(2);

    $this->get('/')
        ->assertOk()
        ->assertSee('Thu chi công khai')
        // Tổng chi $0.60; thu đang 0 nên còn lại là -$0.60
        ->assertSee('$0.60')
        ->assertSee('-$0.60')
        // Chi tiết từng khoản KHÔNG được xuất hiện trên frontend
        ->assertDontSee('Hosting Laravel Cloud — app')
        ->assertDontSee('Hosting Laravel Cloud — database')
        ->assertDontSee('-$0.54')
        ->assertDontSee('-$0.06')
        // Số tạm chụp giữa kỳ 28/10 đã bị thay — không được xuất hiện
        ->assertDontSee('$0.02')
        ->assertDontSee('-$0.52');
});

test('dòng Đã thu tính vào tổng thu của panel, không lộ tên khách ra trang chủ', function () {
    WorkLedgerEntry::create([
        'work_date' => '2026-11-01',
        'title' => 'Việc đã thu tiền thật',
        'client' => 'Khách bí mật A',
        'amount' => 1900000,
        'status' => 'da_thu',
    ]);
    WorkLedgerEntry::create([
        'work_date' => '2026-11-02',
        'title' => 'Việc chưa thu đồng nào',
        'client' => 'Khách bí mật B',
        'amount' => 7900000,
        'status' => 'chua_thu',
    ]);

    $this->get('/')
        ->assertOk()
        // Tổng thu của panel (và Sổ công khai) = 1.900.000đ
        ->assertSee('1.900.000đ')
        // Dòng Chưa thu không tính, không hiện
        ->assertDontSee('Việc chưa thu đồng nào')
        // Tên khách chỉ nằm trong backend — không lộ ra trang công khai
        ->assertDontSee('Khách bí mật A')
        ->assertDontSee('Khách bí mật B');
});

test('bản tiếng Anh cũng chỉ hiện số tổng thu chi, không hiện chi tiết khoản', function () {
    $this->get('/en')
        ->assertOk()
        ->assertSee('Public income & expenses')
        ->assertSee('$0.60')
        ->assertSee('-$0.60')
        ->assertDontSee('Hosting Laravel Cloud — app')
        ->assertDontSee('Hosting Laravel Cloud — database');
});
