@extends('layouts.app')

@section('title', 'Chi tiết Đăng ký')
@section('page-title', 'Chi tiết Đăng ký tập #' . $registration->id)

@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="fw-bold text-uppercase text-muted mb-3">Thông tin đăng ký</h6>
                <p><strong>Hội viên:</strong> {{ $registration->member?->name ?? 'N/A' }} ({{ $registration->member?->phone }})</p>
                <p><strong>Gói tập:</strong> {{ $registration->package?->name ?? 'N/A' }}</p>
                <p><strong>Giá gói:</strong> {{ number_format($registration->package?->price ?? 0, 0, ',', '.') }} đ</p>
                <p><strong>Huấn luyện viên:</strong> {{ $registration->trainer?->name ?? 'Không có' }}</p>
                <p><strong>Thời gian:</strong> {{ $registration->start_date?->format('d/m/Y') }} &rarr; {{ $registration->end_date?->format('d/m/Y') }}</p>
                <p><strong>Trạng thái:</strong>
                    <span class="badge {{ $registration->status === 'active' ? 'bg-success' : ($registration->status === 'expired' ? 'bg-secondary' : 'bg-danger') }}">
                        {{ $registration->status === 'active' ? 'Đang tập' : ($registration->status === 'expired' ? 'Hết hạn' : 'Đã hủy') }}
                    </span>
                </p>
                <p class="mb-0"><strong>Ghi chú:</strong> {{ $registration->note ?: 'Không có' }}</p>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('payments.create', ['registration_id' => $registration->id]) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-cash-coin me-1"></i>Ghi nhận thanh toán
                </a>
                <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-warning btn-sm">Sửa</a>
                <a href="{{ route('registrations.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card stat-card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Lịch sử thanh toán cho đăng ký này</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mã GD</th>
                            <th>Số tiền</th>
                            <th>Ngày thu</th>
                            <th>Phương thức</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registration->payments as $payment)
                            <tr>
                                <td>#{{ $payment->id }}</td>
                                <td class="fw-semibold text-success">{{ number_format($payment->amount, 0, ',', '.') }} đ</td>
                                <td>{{ $payment->payment_date?->format('d/m/Y') }}</td>
                                <td>{{ $payment->method_label }}</td>
                                <td>
                                    <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : ($payment->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $payment->status === 'paid' ? 'Đã thanh toán' : ($payment->status === 'pending' ? 'Chờ xác nhận' : 'Đã hủy') }}
                                    </span>
                                </td>
                                <td><a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">Biên lai</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Chưa có thanh toán nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
