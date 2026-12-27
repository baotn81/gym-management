@extends('layouts.app')

@section('title', 'Ghi nhận Thanh toán')
@section('page-title', 'Ghi nhận Thanh toán mới')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('payments.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Đăng ký gói tập <span class="text-danger">*</span></label>
                    <select name="registration_id" id="registration_id" class="form-select" required>
                        <option value="">-- Chọn đăng ký --</option>
                        @foreach($registrations as $reg)
                            @php
                                $packagePrice = (float) ($reg->package?->price ?? 0);
                                $paid = (float) $reg->payments->where('status', 'paid')->sum('amount');
                                $remaining = max(0, $packagePrice - $paid);
                                $suggestedAmount = $remaining > 0 ? $remaining : $packagePrice;
                            @endphp
                            <option value="{{ $reg->id }}"
                                    data-amount="{{ (int) $suggestedAmount }}"
                                    {{ (string) old('registration_id', $selectedRegistrationId) === (string) $reg->id ? 'selected' : '' }}>
                                #{{ $reg->id }} - {{ $reg->member?->name ?? 'N/A' }} | {{ $reg->package?->name ?? 'N/A' }} ({{ number_format($packagePrice, 0, ',', '.') }} đ)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Số tiền (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" id="amount" min="0" step="1000" class="form-control"
                           value="{{ old('amount') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ngày thanh toán <span class="text-danger">*</span></label>
                    <input type="date" name="payment_date" class="form-control"
                           value="{{ old('payment_date', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phương thức <span class="text-danger">*</span></label>
                    <select name="method" class="form-select" required>
                        <option value="cash" {{ old('method', 'cash') === 'cash' ? 'selected' : '' }}>Tiền mặt</option>
                        <option value="bank_transfer" {{ old('method') === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản</option>
                        <option value="card" {{ old('method') === 'card' ? 'selected' : '' }}>Thẻ ngân hàng</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="paid" {{ old('status', 'paid') === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                        <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Ghi chú</label>
                    <textarea name="note" rows="2" class="form-control">{{ old('note') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Lưu thanh toán</button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const regSelect = document.getElementById('registration_id');
    const amountInput = document.getElementById('amount');

    function fillSuggestedAmount() {
        if (amountInput.value !== '') {
            return;
        }
        const selected = regSelect.options[regSelect.selectedIndex];
        const suggested = selected?.dataset?.amount;
        if (suggested) {
            amountInput.value = suggested;
        }
    }

    regSelect.addEventListener('change', function () {
        const selected = regSelect.options[regSelect.selectedIndex];
        if (selected?.dataset?.amount) {
            amountInput.value = selected.dataset.amount;
        }
    });

    fillSuggestedAmount();
</script>
@endpush
