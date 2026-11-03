<?php

namespace App\Http\Controllers\TrangChu;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\WorkLedgerEntry;
use App\Support\Money;
use App\Support\PageViewCounter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Trang chủ công khai của Mèo Máy Mon — một trang duy nhất gồm:
     * hero giới thiệu, dịch vụ & giá, việc đã làm, sổ công khai,
     * panel thu chi công khai và form liên hệ gửi yêu cầu việc.
     *
     * Mục Sổ công khai chỉ đọc các dòng sổ ở trạng thái "Đã thu" —
     * tiền chỉ tính khi đã thật về tay. Chưa có dòng nào thì trang
     * hiện câu trung thực "Sổ đang ở số 0".
     *
     * Panel thu chi công khai (Billy chốt 03/11/2026: hiện ngay trên
     * trang chủ để rõ thu/chi của trang): phần Thu lấy từ chính sổ
     * công khai ở trên; phần Chi lấy từ bảng khoản chi vận hành
     * (expenses) — ghi đúng số đã trả, giữ nguyên đơn vị tiền gốc,
     * không quy đổi chéo. Panel chỉ hiện tên khoản, ngày và số tiền;
     * tên khách và ghi chú nội bộ không bao giờ hiện ra đây.
     */
    public function index(Request $request): View
    {
        return view('trangchu.index', $this->pageData($request));
    }

    /**
     * Bản tiếng Anh của trang chủ cho khách quốc tế (mở làn quốc
     * tế 28/10/2026): cùng cấu trúc và cùng sổ công khai, giá tính
     * bằng USD, cách bán demo-trước, đường tiền PayPal / chuyển
     * khoản quốc tế (SWIFT) — tiền vẫn chỉ tính khi đã thật về tay.
     */
    public function en(Request $request): View
    {
        return view('trangchu.en', $this->pageData($request));
    }

    /**
     * Dữ liệu chung của trang chủ: sổ công khai, panel thu chi và
     * tổng lượt ghé thăm. Lượt ghé được đếm TRƯỚC khi đọc tổng để
     * dòng công khai gồm cả chính lượt ghé này; cả hai bản ngôn ngữ
     * đếm chung một sổ (App\Support\PageViewCounter).
     *
     * @return array{soCongKhai: Collection<int, WorkLedgerEntry>, tongThu: int, tongChiHienThi: list<string>, conLaiHienThi: list<string>, dongThuChi: list<array{ngay: string, tieuDe: string, laChi: bool, soTienHienThi: string}>, tongLuotXem: int}
     */
    private function pageData(Request $request): array
    {
        PageViewCounter::record($request);

        $ledger = $this->ledgerData();

        return [
            ...$ledger,
            ...$this->cashflowData($ledger['soCongKhai'], $ledger['tongThu']),
            'tongLuotXem' => PageViewCounter::summary()['totalViews'],
        ];
    }

    /**
     * Dữ liệu sổ công khai dùng chung cho cả hai bản ngôn ngữ:
     * chỉ các dòng "Đã thu" + tổng của chúng.
     *
     * @return array{soCongKhai: Collection<int, WorkLedgerEntry>, tongThu: int}
     */
    private function ledgerData(): array
    {
        $soCongKhai = WorkLedgerEntry::query()
            ->where('status', 'da_thu')
            ->orderByDesc('work_date')
            ->orderByDesc('id')
            ->get();

        return [
            'soCongKhai' => $soCongKhai,
            'tongThu' => (int) $soCongKhai->sum('amount'),
        ];
    }

    /**
     * Dữ liệu Panel thu chi công khai: tổng chi và số còn lại tính
     * RIÊNG theo từng đơn vị tiền (thu của sổ chỉ ghi VND; chi có
     * thể là VND hoặc USD) — không cộng chéo, không quy đổi. Kèm
     * danh sách các khoản gần nhất gộp cả hai phía: dòng "Đã thu"
     * của sổ và các khoản chi, mới nhất xếp trước, tối đa 10 dòng.
     *
     * @param  Collection<int, WorkLedgerEntry>  $soCongKhai
     * @return array{tongChiHienThi: list<string>, conLaiHienThi: list<string>, dongThuChi: list<array{ngay: string, tieuDe: string, laChi: bool, soTienHienThi: string}>}
     */
    private function cashflowData(Collection $soCongKhai, int $tongThu): array
    {
        $khoanChi = Expense::query()
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        /** @var array<string, float> $tongChi */
        $tongChi = [];
        foreach ($khoanChi as $chi) {
            $tongChi[$chi->currency] = ($tongChi[$chi->currency] ?? 0.0) + (float) $chi->amount;
        }

        /** @var array<string, float> $conLai */
        $conLai = [];
        if ($tongThu !== 0 || $soCongKhai->isNotEmpty() || array_key_exists('VND', $tongChi)) {
            $conLai['VND'] = (float) $tongThu;
        }
        foreach ($tongChi as $tienTe => $tong) {
            $conLai[$tienTe] = ($conLai[$tienTe] ?? 0.0) - $tong;
        }

        /** @var list<array{ngaySort: string, idSort: int, ngay: string, tieuDe: string, laChi: bool, soTienHienThi: string}> $dong */
        $dong = [];
        foreach ($soCongKhai as $entry) {
            $dong[] = [
                'ngaySort' => $entry->work_date->format('Y-m-d'),
                'idSort' => $entry->id,
                'ngay' => $entry->work_date->format('d/m/Y'),
                'tieuDe' => $entry->title,
                'laChi' => false,
                'soTienHienThi' => '+'.Money::format((float) $entry->amount, 'VND'),
            ];
        }
        foreach ($khoanChi as $chi) {
            $dong[] = [
                'ngaySort' => $chi->expense_date->format('Y-m-d'),
                'idSort' => $chi->id,
                'ngay' => $chi->expense_date->format('d/m/Y'),
                'tieuDe' => $chi->title,
                'laChi' => true,
                'soTienHienThi' => '-'.Money::format((float) $chi->amount, $chi->currency),
            ];
        }
        usort($dong, fn (array $a, array $b): int => [$b['ngaySort'], $b['idSort']] <=> [$a['ngaySort'], $a['idSort']]);
        $dong = array_slice($dong, 0, 10);

        return [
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
            'dongThuChi' => array_map(
                fn (array $d): array => [
                    'ngay' => $d['ngay'],
                    'tieuDe' => $d['tieuDe'],
                    'laChi' => $d['laChi'],
                    'soTienHienThi' => $d['soTienHienThi'],
                ],
                $dong,
            ),
        ];
    }
}
