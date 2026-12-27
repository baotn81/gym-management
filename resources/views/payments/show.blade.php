@extends('layouts.app')

@section('title', 'Biên lai Thanh toán')
@section('page-title', 'Biên lai Thanh toán #' . $payment->id)

@section('content')
<div class="card stat-card mx-auto" style="max-width: 720px;">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">PHIẾU THU PHÒNG GYM</h4>
                <div class="text-muted small">Mã giao dịch: #{{ $payment->id }}</div>
            </div>
            <div class="text-end">
                <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : ($payment->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }} fs-6">
                    {{ $payment->status === 'paid' ? 'ĐÃ THANH TOÁN' : ($payment->status === 'pending' ? 'CHỜ XÁC NHẬN' : 'ĐÃ HỦY') }}
                </span>
                <div class="small text-muted mt-1">Ngày: {{ $payment->payment_date?->format('d/m/Y') }}</div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-6">
                <div class="text-muted small">Hội viên</div>
                <div class="fw-bold">{{ $payment->registration?->member?->name ?? 'N/A' }}</div>
                <div class="small">{{ $payment->registration?->member?->phone }}</div>
                <div class="small">{{ $payment->registration?->member?->email }}</div>
            </div>
            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                <div class="text-muted small">Phương thức thanh toán</div>
                <div class="fw-semibold">{{ $payment->method_label }}</div>
                <div class="text-muted small mt-2">Huấn luyện viên</div>
                <div>{{ $payment->registration?->trainer?->name ?? 'Không có' }}</div>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Nội dung</th>
                    <th>Thời hạn</th>
                    <th class="text-end">Số tiền</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gói tập: <strong>{{ $payment->registration?->package?->name ?? 'N/A' }}</strong></td>
                    <td>{{ $payment->registration?->start_date?->format('d/m/Y') }} - {{ $payment->registration?->end_date?->format('d/m/Y') }}</td>
                    <td class="text-end fw-bold text-success">{{ number_format($payment->amount, 0, ',', '.') }} đ</td>
                </tr>
            </tbody>
        </table>

        @if($payment->note)
            <p class="small text-muted"><strong>Ghi chú:</strong> {{ $payment->note }}</p>
        @endif

        <div class="mt-4 d-flex gap-2 no-print">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i>In biên lai
            </button>
            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning">Sửa</a>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
</div>
@endsection
