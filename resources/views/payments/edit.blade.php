@extends('layouts.app')

@section('title', 'Cập nhật Thanh toán')
@section('page-title', 'Cập nhật Thanh toán #' . $payment->id)

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('payments.update', $payment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Đăng ký gói tập <span class="text-danger">*</span></label>
                    <select name="registration_id" class="form-select" required>
                        @foreach($registrations as $reg)
                            <option value="{{ $reg->id }}" {{ (string) old('registration_id', $payment->registration_id) === (string) $reg->id ? 'selected' : '' }}>
                                #{{ $reg->id }} - {{ $reg->member?->name ?? 'N/A' }} | {{ $reg->package?->name ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Số tiền (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" min="0" step="1000" class="form-control"
                           value="{{ old('amount', (int) $payment->amount) }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ngày thanh toán <span class="text-danger">*</span></label>
                    <input type="date" name="payment_date" class="form-control"
                           value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phương thức <span class="text-danger">*</span></label>
                    <select name="method" class="form-select" required>
                        <option value="cash" {{ old('method', $payment->method) === 'cash' ? 'selected' : '' }}>Tiền mặt</option>
                        <option value="bank_transfer" {{ old('method', $payment->method) === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản</option>
                        <option value="card" {{ old('method', $payment->method) === 'card' ? 'selected' : '' }}>Thẻ ngân hàng</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="paid" {{ old('status', $payment->status) === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                        <option value="pending" {{ old('status', $payment->status) === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                        <option value="cancelled" {{ old('status', $payment->status) === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Ghi chú</label>
                    <textarea name="note" rows="2" class="form-control">{{ old('note', $payment->note) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Cập nhật</button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
