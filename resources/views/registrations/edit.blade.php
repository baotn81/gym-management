@extends('layouts.app')

@section('title', 'Cập nhật Đăng ký tập')
@section('page-title', 'Cập nhật Đăng ký #' . $registration->id)

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('registrations.update', $registration) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hội viên <span class="text-danger">*</span></label>
                    <select name="member_id" class="form-select" required>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ (string) old('member_id', $registration->member_id) === (string) $member->id ? 'selected' : '' }}>
                                {{ $member->name }} ({{ $member->phone ?: 'Chưa có SĐT' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Gói tập <span class="text-danger">*</span></label>
                    <select name="package_id" class="form-select" required>
                        @foreach($packages as $package)
                            <option value="{{ $package->id }}" {{ (string) old('package_id', $registration->package_id) === (string) $package->id ? 'selected' : '' }}>
                                {{ $package->name }} ({{ number_format($package->price, 0, ',', '.') }} đ)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Huấn luyện viên</label>
                    <select name="trainer_id" class="form-select">
                        <option value="">-- Không chọn HLV --</option>
                        @foreach($trainers as $trainer)
                            <option value="{{ $trainer->id }}" {{ (string) old('trainer_id', $registration->trainer_id) === (string) $trainer->id ? 'selected' : '' }}>
                                {{ $trainer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ngày bắt đầu <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control"
                           value="{{ old('start_date', $registration->start_date?->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ngày kết thúc <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control"
                           value="{{ old('end_date', $registration->end_date?->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $registration->status) === 'active' ? 'selected' : '' }}>Đang tập</option>
                        <option value="expired" {{ old('status', $registration->status) === 'expired' ? 'selected' : '' }}>Hết hạn</option>
                        <option value="cancelled" {{ old('status', $registration->status) === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Ghi chú</label>
                    <textarea name="note" rows="2" class="form-control">{{ old('note', $registration->note) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Cập nhật</button>
                <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
