@extends('layouts.app')

@section('title', 'Quản lý Thanh toán')
@section('page-title', 'Quản lý Thanh toán & Doanh thu')

@section('content')
<div class="card stat-card mb-3">
    <div class="card-body">
        <form action="{{ route('payments.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Tìm kiếm</label>
                <input type="text" name="keyword" class="form-control"
                       placeholder="Tên hội viên, SĐT, gói tập..."
                       value="{{ $keyword ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Phương thức</label>
                <select name="method" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="cash" {{ ($method ?? '') === 'cash' ? 'selected' : '' }}>Tiền mặt</option>
                    <option value="bank_transfer" {{ ($method ?? '') === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản</option>
                    <option value="card" {{ ($method ?? '') === 'card' ? 'selected' : '' }}>Thẻ ngân hàng</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="paid" {{ ($status ?? '') === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                    <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="cancelled" {{ ($status ?? '') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Từ ngày</label>
                <input type="date" name="from_date" class="form-control" value="{{ $fromDate ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Đến ngày</label>
                <input type="date" name="to_date" class="form-control" value="{{ $toDate ?? '' }}">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <span class="text-muted">Tổng doanh thu đã thu (theo bộ lọc):</span>
                <span class="fs-5 fw-bold text-success ms-1">{{ number_format($filteredPaidTotal, 0, ',', '.') }} đ</span>
            </div>
            <div class="d-flex gap-2">
                @if(($keyword ?? '') !== '' || ($method ?? '') !== '' || ($status ?? '') !== '' || ($fromDate ?? '') !== '' || ($toDate ?? '') !== '')
                    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                @endif
                <a href="{{ route('payments.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i>Ghi nhận thanh toán
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Mã GD</th>
                        <th>Hội viên</th>
                        <th>Gói tập</th>
                        <th class="text-end">Số tiền</th>
                        <th>Ngày thu</th>
                        <th>Phương thức</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>#{{ $payment->id }}</td>
                            <td class="fw-semibold">
                                {{ $payment->registration?->member?->name ?? 'N/A' }}
                                <div class="small text-muted">{{ $payment->registration?->member?->phone }}</div>
                            </td>
                            <td>{{ $payment->registration?->package?->name ?? 'N/A' }}</td>
                            <td class="text-end fw-bold text-success">{{ number_format($payment->amount, 0, ',', '.') }} đ</td>
                            <td>{{ $payment->payment_date?->format('d/m/Y') }}</td>
                            <td>{{ $payment->method_label }}</td>
                            <td>
                                <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : ($payment->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $payment->status === 'paid' ? 'Đã thanh toán' : ($payment->status === 'pending' ? 'Chờ xác nhận' : 'Đã hủy') }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('payments.show', $payment) }}" class="btn btn-info btn-sm text-white" title="Biên lai">
                                    <i class="bi bi-receipt"></i>
                                </a>
                                <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning btn-sm" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Xóa giao dịch thanh toán này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Chưa có giao dịch thanh toán nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
