<x-app-layout>
    <x-slot name="header">
        <div class="az-page-header" style="margin-bottom: 0;">
            <h2 class="az-page-title">Chi tiết thu chi</h2>
            <div class="az-page-actions">
                <a href="{{ route('admin.soviec.index') }}" class="btn btn-outline-secondary">Sổ việc ngoài</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')

            <div class="alert alert-info">
                Đây là <strong>bảng chi tiết thu chi của trang</strong> — chỉ xem ở khu quản trị.
                Trang chủ công khai chỉ hiện <strong>3 số tổng</strong> của panel Thu chi
                (Tổng thu / Tổng chi / Còn lại), không hiển thị chi tiết từng khoản
                (Billy chốt 03/11/2026, hướng A). Phía Thu là các dòng <strong>Đã thu</strong>
                của Sổ việc ngoài — kèm tên khách và ghi chú nội bộ, tuyệt đối không đưa ra
                trang công khai. Tổng tính <strong>theo từng đơn vị tiền</strong>, không quy đổi chéo.
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-3 mb-4">
                <div class="row g-3 text-center">
                    <div class="col-md-4">
                        <div class="small text-uppercase fw-semibold text-body-secondary mb-1">Tổng thu</div>
                        <div class="fs-5 fw-bold text-success">{{ number_format($tongThu, 0, ',', '.') }}đ</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-uppercase fw-semibold text-body-secondary mb-1">Tổng chi</div>
                        <div class="fs-5 fw-bold text-danger">
                            @forelse($tongChiHienThi as $dongTien)
                                <div>{{ $dongTien }}</div>
                            @empty
                                0đ
                            @endforelse
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-uppercase fw-semibold text-body-secondary mb-1">Còn lại</div>
                        <div class="fs-5 fw-bold">
                            @forelse($conLaiHienThi as $dongTien)
                                <div>{{ $dongTien }}</div>
                            @empty
                                0đ
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-nowrap">Ngày</th>
                                <th style="min-width: 200px;">Khoản</th>
                                <th>Khách</th>
                                <th>Loại</th>
                                <th class="text-end text-nowrap">Số tiền</th>
                                <th>Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dongThuChi as $dong)
                                <tr>
                                    <td class="text-nowrap">{{ $dong['ngay'] }}</td>
                                    <td>{{ $dong['tieuDe'] }}</td>
                                    <td>{{ $dong['khach'] }}</td>
                                    <td>
                                        @if($dong['laChi'])
                                            <span class="badge text-bg-danger">Chi</span>
                                        @else
                                            <span class="badge text-bg-success">Thu</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap fw-semibold {{ $dong['laChi'] ? 'text-danger' : 'text-success' }}">{{ $dong['soTienHienThi'] }}</td>
                                    <td class="small text-body-secondary">{{ $dong['ghiChu'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-body-secondary">Chưa có khoản thu, khoản chi nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
