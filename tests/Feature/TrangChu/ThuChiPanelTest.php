<?php

use App\Models\Expense;
use App\Models\WorkLedgerEntry;

beforeEach(function () {
    $this->withoutVite();
});

test('panel thu chi hiện 2 khoản chi hosting mở đầu và tổng đúng số Billy báo', function () {
    // 2 khoản chi mở đầu được nạp ngay trong migration tạo bảng expenses:
    // hosting Laravel Cloud kỳ 22/10–21/11 — app $0.54, database $0.06
    // (số chốt của kỳ, Billy chốt 03/11/2026).
    expect(Expense::count())->toBe(2);

    $this->get('/')
        ->assertOk()
        ->assertSee('Thu chi công khai')
        ->assertSee('Hosting Laravel Cloud — app')
        ->assertSee('Hosting Laravel Cloud — database')
        ->assertSee('-$0.54')
        ->assertSee('-$0.06')
        // Tổng chi $0.60; thu đang 0 nên còn lại là -$0.60
        ->assertSee('$0.60')
        ->assertSee('-$0.60')
        // Số tạm chụp giữa kỳ 28/10 đã bị thay — không được xuất hiện
        ->assertDontSee('$0.02')
        ->assertDontSee('-$0.52');
});

test('panel thu chi: dòng Đã thu vào danh sách gần nhất với dấu +, không lộ tên khách', function () {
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
        // Dòng Đã thu hiện trong danh sách gần nhất, số tiền có dấu +
        ->assertSee('+1.900.000đ')
        // Dòng Chưa thu không vào panel
        ->assertDontSee('Việc chưa thu đồng nào')
        // Tên khách chỉ nằm trong backend — không lộ ra panel công khai
        ->assertDontSee('Khách bí mật A')
        ->assertDontSee('Khách bí mật B');
});

test('bản tiếng Anh cũng có panel thu chi với cùng số liệu', function () {
    $this->get('/en')
        ->assertOk()
        ->assertSee('Public income & expenses')
        ->assertSee('Hosting Laravel Cloud — app')
        ->assertSee('Hosting Laravel Cloud — database')
        ->assertSee('$0.60')
        ->assertSee('-$0.60');
});
