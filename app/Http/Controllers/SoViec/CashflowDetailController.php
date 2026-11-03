<?php

namespace App\Http\Controllers\SoViec;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\WorkLedgerEntry;
use App\Support\Money;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class CashflowDetailController extends Controller implements HasMiddleware
{
    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:soviec.view', only: ['index']),
        ];
    }

    /**
     * Bảng CHI TIẾT thu chi của trang — chỉ ở khu quản trị, nằm
     * trong module Sổ việc ngoài (trang này dùng quyền soviec.view,
     * không tạo module/quyền riêng — lệ riêng của dự án meomaymon
     * ghi trong AGENTS.md).
     *
     * Billy chốt trưa 03/11/2026 (hướng A): trang chủ chỉ hiện 3 số
     * tổng của Panel thu chi, KHÔNG hiển thị chi tiết từng khoản.
     * Chi tiết xem tại trang này: phía Thu là các dòng "Đã thu" của
     * Sổ việc ngoài (kèm tên khách + ghi chú — thông tin nội bộ,
     * tuyệt đối không ra trang công khai), phía Chi là các khoản
     * trong bảng expenses. Tổng khớp đúng trang chủ: tính riêng
     * theo từng đơn vị tiền, không quy đổi chéo.
     */
    public function index(): View
    {
        $dongDaThu = WorkLedgerEntry::query()
            ->where('status', 'da_thu')
            ->orderByDesc('work_date')
            ->orderByDesc('id')
            ->get();

        $khoanChi = Expense::query()
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        $tongThu = (int) $dongDaThu->sum('amount');

        /** @var array<string, float> $tongChi */
        $tongChi = [];
        foreach ($khoanChi as $chi) {
            $tongChi[$chi->currency] = ($tongChi[$chi->currency] ?? 0.0) + (float) $chi->amount;
        }

        /** @var array<string, float> $conLai */
        $conLai = [];
        if ($tongThu !== 0 || $dongDaThu->isNotEmpty() || array_key_exists('VND', $tongChi)) {
            $conLai['VND'] = (float) $tongThu;
        }
        foreach ($tongChi as $tienTe => $tong) {
            $conLai[$tienTe] = ($conLai[$tienTe] ?? 0.0) - $tong;
        }

        /** @var list<array{ngaySort: string, idSort: int, ngay: string, tieuDe: string, khach: ?string, laChi: bool, soTienHienThi: string, ghiChu: ?string}> $dong */
        $dong = [];
        foreach ($dongDaThu as $entry) {
            $dong[] = [
                'ngaySort' => $entry->work_date->format('Y-m-d'),
                'idSort' => $entry->id,
                'ngay' => $entry->work_date->format('d/m/Y'),
                'tieuDe' => $entry->title,
                'khach' => $entry->client,
                'laChi' => false,
                'soTienHienThi' => '+'.Money::format((float) $entry->amount, 'VND'),
                'ghiChu' => $entry->note,
            ];
        }
        foreach ($khoanChi as $chi) {
            $dong[] = [
                'ngaySort' => $chi->expense_date->format('Y-m-d'),
                'idSort' => $chi->id,
                'ngay' => $chi->expense_date->format('d/m/Y'),
                'tieuDe' => $chi->title,
                'khach' => null,
                'laChi' => true,
                'soTienHienThi' => '-'.Money::format((float) $chi->amount, $chi->currency),
                'ghiChu' => $chi->note,
            ];
        }
        usort($dong, fn (array $a, array $b): int => [$b['ngaySort'], $b['idSort']] <=> [$a['ngaySort'], $a['idSort']]);

        return view('soviec.thuchi', [
            'dongThuChi' => $dong,
            'tongThu' => $tongThu,
            'tongChiHienThi' => array_map(
                fn (string $tienTe, float $tong): string => Money::format($tong, $tienTe),
                array_keys($tongChi),
                array_values($tongChi),
            ),
            'conLaiHienThi' => array_map(
                fn (string $tienTe, float $tong): string => Money::format($tong, $tienTe),
                array_keys($conLai),
                array_values($conLai),
            ),
        ]);
    }
}
