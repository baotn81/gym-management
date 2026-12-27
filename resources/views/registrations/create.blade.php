@extends('layouts.app')

@section('title', 'Đăng ký gói tập')
@section('page-title', 'Đăng ký gói tập cho Hội viên')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('registrations.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hội viên <span class="text-danger">*</span></label>
                    <select name="member_id" class="form-select" required>
                        <option value="">-- Chọn hội viên --</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ (string) old('member_id', $selectedMemberId) === (string) $member->id ? 'selected' : '' }}>
                                {{ $member->name }} ({{ $member->phone ?: 'Chưa có SĐT' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Gói tập <span class="text-danger">*</span></label>
                    <select name="package_id" id="package_id" class="form-select" required>
                        <option value="">-- Chọn gói tập --</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->id }}"
                                    data-days="{{ $package->duration_days }}"
                                    data-price="{{ (int) $package->price }}"
                                    {{ (string) old('package_id') === (string) $package->id ? 'selected' : '' }}>
                                {{ $package->name }} - {{ $package->duration_days }} ngày ({{ number_format($package->price, 0, ',', '.') }} đ)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Huấn luyện viên (tùy chọn)</label>
                    <select name="trainer_id" class="form-select">
                        <option value="">-- Không chọn HLV --</option>
                        @foreach($trainers as $trainer)
                            <option value="{{ $trainer->id }}" {{ (string) old('trainer_id') === (string) $trainer->id ? 'selected' : '' }}>
                                {{ $trainer->name }} ({{ $trainer->specialization ?: 'Đa năng' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngày bắt đầu <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" id="start_date" class="form-control"
                           value="{{ old('start_date', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngày kết thúc (tự tính theo gói)</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Ghi chú</label>
                    <textarea name="note" rows="2" class="form-control" placeholder="Mục tiêu tập luyện hoặc lưu ý...">{{ old('note') }}</textarea>
                </div>

                <div class="col-12">
                    <div class="p-3 bg-light border rounded">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="pay_now" name="pay_now" value="1" {{ old('pay_now', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="pay_now">
                                Ghi nhận thanh toán ngay <span id="pricePreview" class="text-success"></span>
                            </label>
                        </div>
                        <div class="mt-2" id="paymentMethodWrap">
                            <label class="form-label small fw-semibold mb-1">Phương thức thanh toán</label>
                            <select name="payment_method" class="form-select w-auto">
                                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Tiền mặt</option>
                                <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản</option>
                                <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Thẻ ngân hàng</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle me-1"></i>Xác nhận đăng ký</button>
                <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const packageSelect = document.getElementById('package_id');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const pricePreview = document.getElementById('pricePreview');
    const payNowCheckbox = document.getElementById('pay_now');
    const paymentMethodWrap = document.getElementById('paymentMethodWrap');

    function updateCalculatedDates() {
        const selectedOption = packageSelect.options[packageSelect.selectedIndex];
        const days = parseInt(selectedOption?.dataset?.days || '0', 10);
        const price = parseInt(selectedOption?.dataset?.price || '0', 10);

        if (price > 0) {
            pricePreview.textContent = '(' + price.toLocaleString('vi-VN') + ' đ)';
        } else {
            pricePreview.textContent = '';
        }

        if (days > 0 && startDateInput.value) {
            const start = new Date(startDateInput.value);
            start.setDate(start.getDate() + days);
            endDateInput.value = start.toISOString().split('T')[0];
        }
    }

    function togglePaymentMethod() {
        paymentMethodWrap.style.display = payNowCheckbox.checked ? 'block' : 'none';
    }

    packageSelect.addEventListener('change', updateCalculatedDates);
    startDateInput.addEventListener('change', updateCalculatedDates);
    payNowCheckbox.addEventListener('change', togglePaymentMethod);

    updateCalculatedDates();
    togglePaymentMethod();
</script>
@endpush
