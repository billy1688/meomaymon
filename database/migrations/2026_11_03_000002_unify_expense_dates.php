<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Thống nhất NGÀY GHI của 2 khoản chi hosting mở đầu: migration
     * tạo bảng expenses ghi ngày 28/10/2026 (ngày chụp số giữa kỳ),
     * trong khi số tiền là số CHỐT của kỳ do Billy báo 03/11/2026
     * và sổ thu chi của trang Bé Cam ghi ngày chốt số 03/11/2026.
     * Đổi ngày ghi của 2 khoản này thành 03/11/2026 cho hai trang
     * nhất quán (cùng kỳ 22/10–21/11, cùng ngày chốt số).
     */
    public function up(): void
    {
        DB::table('expenses')
            ->whereIn('title', [
                'Hosting Laravel Cloud — app',
                'Hosting Laravel Cloud — database',
            ])
            ->where('currency', 'USD')
            ->update(['expense_date' => '2026-11-03']);
    }

    public function down(): void
    {
        // Không tự đổi ngược dữ kiện sổ khi rollback.
    }
};
