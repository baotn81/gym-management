@extends('layouts.app')

@section('title', 'Tổng quan - Quản lý Phòng Gym')
@section('page-title', 'Bảng điều khiển & Thống kê tổng hợp')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Tổng hội viên</div>
                        <div class="fs-3 fw-bold mt-1">{{ number_format($totalMembers) }}</div>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </span>
                </div>
                <div class="mt-2 small text-muted">
                    <a href="{{ route('members.index') }}" class="text-decoration-none">Xem danh sách hội viên &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Đăng ký đang tập</div>
                        <div class="fs-3 fw-bold mt-1">{{ number_format($activeRegistrations) }} <span class="fs-6 text-muted fw-normal">/ {{ $totalRegistrations }}</span></div>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-3">
                        <i class="bi bi-clipboard2-check-fill fs-4"></i>
                    </span>
                </div>
                <div class="mt-2 small">
                    @if($expiringSoonCount > 0)
                        <span class="text-warning fw-semibold"><i class="bi bi-clock-history me-1"></i>{{ $expiringSoonCount }} sắp hết hạn (7 ngày)</span>
                    @else
                        <span class="text-muted">Không có gói sắp hết hạn</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Gói tập &amp; HLV</div>
                        <div class="fs-3 fw-bold mt-1">{{ $activePackages }} <span class="fs-6 text-muted fw-normal">gói</span> / {{ $activeTrainers }} <span class="fs-6 text-muted fw-normal">HLV</span></div>
                    </div>
                    <span class="badge bg-info bg-opacity-10 text-info p-2 rounded-3">
                        <i class="bi bi-box-seam-fill fs-4"></i>
                    </span>
                </div>
                <div class="mt-2 small text-muted">
                    Tổng {{ $totalPackages }} gói tập &amp; {{ $totalTrainers }} huấn luyện viên
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Tổng doanh thu</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($totalRevenue, 0, ',', '.') }} đ</div>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning p-2 rounded-3">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </span>
                </div>
                <div class="mt-2 small text-muted">
                    Tháng này: <strong>{{ number_format($monthlyRevenue, 0, ',', '.') }} đ</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card stat-card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Doanh thu 6 tháng gần nhất</h6>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-primary">Chi tiết thanh toán</a>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="110"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2 text-success"></i>Doanh thu theo phương thức</h6>
            </div>
            <div class="card-body">
                <canvas id="methodChart" height="175"></canvas>
                <ul class="list-group list-group-flush mt-3 small">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>Tiền mặt</span>
                        <strong>{{ number_format($revenueByMethod['cash'], 0, ',', '.') }} đ</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>Chuyển khoản</span>
                        <strong>{{ number_format($revenueByMethod['bank_transfer'], 0, ',', '.') }} đ</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>Thẻ ngân hàng</span>
                        <strong>{{ number_format($revenueByMethod['card'], 0, ',', '.') }} đ</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-trophy me-2 text-warning"></i>Gói tập phổ biến</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tên gói</th>
                                <th class="text-end">Giá</th>
                                <th class="text-center">Lượt ĐK</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPackages as $pkg)
                                <tr>
                                    <td>{{ $pkg->name }}</td>
                                    <td class="text-end">{{ number_format($pkg->price, 0, ',', '.') }} đ</td>
                                    <td class="text-center"><span class="badge bg-primary">{{ $pkg->registrations_count }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Chưa có gói tập</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-info"></i>Đăng ký mới nhất</h6>
                <a href="{{ route('registrations.create') }}" class="btn btn-sm btn-primary">+ Đăng ký</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle small">
                        <thead class="table-light">
                            <tr>
                                <th>Hội viên</th>
                                <th>Gói tập</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRegistrations as $reg)
                                <tr>
                                    <td>{{ $reg->member?->name ?? 'N/A' }}</td>
                                    <td>{{ $reg->package?->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge {{ $reg->status === 'active' ? 'bg-success' : ($reg->status === 'expired' ? 'bg-secondary' : 'bg-danger') }}">
                                            {{ $reg->status === 'active' ? 'Đang tập' : ($reg->status === 'expired' ? 'Hết hạn' : 'Đã hủy') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Chưa có đăng ký</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-receipt me-2 text-success"></i>Thanh toán gần đây</h6>
                <a href="{{ route('payments.create') }}" class="btn btn-sm btn-success">+ Thu tiền</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle small">
                        <thead class="table-light">
                            <tr>
                                <th>Hội viên</th>
                                <th class="text-end">Số tiền</th>
                                <th>Ngày</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPayments as $pay)
                                <tr>
                                    <td>{{ $pay->registration?->member?->name ?? 'N/A' }}</td>
                                    <td class="text-end fw-semibold text-success">{{ number_format($pay->amount, 0, ',', '.') }} đ</td>
                                    <td>{{ $pay->payment_date?->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Chưa có giao dịch</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const monthlyLabels = @json(collect($monthlySeries)->pluck('label'));
    const monthlyTotals = @json(collect($monthlySeries)->pluck('total'));

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: monthlyTotals,
                backgroundColor: 'rgba(37, 99, 235, 0.75)',
                borderColor: 'rgb(37, 99, 235)',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    new Chart(document.getElementById('methodChart'), {
        type: 'doughnut',
        data: {
            labels: ['Tiền mặt', 'Chuyển khoản', 'Thẻ ngân hàng'],
            datasets: [{
                data: [
                    {{ $revenueByMethod['cash'] }},
                    {{ $revenueByMethod['bank_transfer'] }},
                    {{ $revenueByMethod['card'] }}
                ],
                backgroundColor: ['#10b981', '#2563eb', '#f59e0b']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endpush
