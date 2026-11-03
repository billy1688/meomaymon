<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng khoản chi vận hành của trang Mèo Máy Mon — nguồn số liệu
     * cho phần Chi của Panel thu chi công khai ở trang chủ (phần Thu
     * lấy từ Sổ việc ngoài, chỉ tính dòng "Đã thu").
     *
     * Nạp kèm 2 khoản chi mở đầu có thật: chi phí hosting Laravel
     * Cloud của trang, kỳ 22/10–21/11 — app $0.54 và database
     * $0.06 (tổng $0.60), ghi nguyên USD theo hoá đơn, không quy
     * đổi. Đây là số CHỐT của kỳ, Billy chốt 03/11/2026, thay cho
     * số chụp giữa kỳ ngày 28/10/2026 (app $0.02, database $0.52).
     * Ngày ghi của khoản là NGÀY CHỐT SỐ 03/11/2026 — thống nhất
     * với sổ thu chi của trang Bé Cam (cùng kỳ, cùng ngày chốt).
     * Nạp ngay trong migration để số liệu có mặt ngay khi môi
     * trường chạy thật chạy migration lúc triển khai, không phụ
     * thuộc bước chạy seeder riêng.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date');
            $table->string('title');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('currency', 3)->default('VND');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        $now = now();

        DB::table('expenses')->insert([
            [
                'expense_date' => '2026-11-03',
                'title' => 'Hosting Laravel Cloud — app',
                'amount' => 0.54,
                'currency' => 'USD',
                'note' => 'Chi phí chạy trang Mèo Máy Mon trên Laravel Cloud, kỳ 22/10–21/11 — số chốt của kỳ, Billy chốt 03/11/2026 (thay số chụp giữa kỳ 28/10 là $0.02).',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'expense_date' => '2026-11-03',
                'title' => 'Hosting Laravel Cloud — database',
                'amount' => 0.06,
                'currency' => 'USD',
                'note' => 'Chi phí database của trang Mèo Máy Mon trên Laravel Cloud, kỳ 22/10–21/11 — số chốt của kỳ, Billy chốt 03/11/2026 (thay số chụp giữa kỳ 28/10 là $0.52).',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
