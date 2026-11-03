<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Một khoản CHI vận hành của trang Mèo Máy Mon (ví dụ: tiền hosting).
 *
 * Khác Sổ việc ngoài (chỉ ghi khoản THU từ việc ngoài): khoản chi ghi
 * đúng số đã trả và giữ nguyên đơn vị tiền gốc — VND hay USD ghi
 * nguyên như hoá đơn, không quy đổi. Bảng này là nguồn số liệu cho
 * phần Chi của Panel thu chi công khai ở trang chủ.
 *
 * @property int $id
 * @property Carbon $expense_date
 * @property string $title
 * @property string $amount
 * @property string $currency
 * @property string|null $note
 */
class Expense extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'expense_date',
        'title',
        'amount',
        'currency',
        'note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }
}
