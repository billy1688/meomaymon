<?php

namespace App\Support;

/**
 * Định dạng số tiền để hiển thị công khai.
 *
 * Lệ của trang: số tiền đơn vị nào ghi nguyên đơn vị đó, KHÔNG quy
 * đổi chéo (ví dụ khoản chi hosting hoá đơn USD thì hiện nguyên
 * "$0.54" chứ không đổi sang đồng). VND viết theo kiểu Việt
 * (1.900.000đ), USD giữ ký hiệu $ và 2 số lẻ ($0.54, -$0.54).
 */
class Money
{
    public static function format(float $amount, string $currency): string
    {
        if ($currency === 'USD') {
            return ($amount < 0 ? '-$' : '$').number_format(abs($amount), 2, '.', ',');
        }

        return number_format($amount, 0, ',', '.').'đ';
    }
}
