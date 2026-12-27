@extends('layouts.app')

@section('title', 'Chi tiết Hội viên')
@section('page-title', 'Hồ sơ Hội viên: ' . $member->name)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Thông tin cá nhân</h6>
                <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-warning">Sửa</a>
            </div>
            <div class="card-body">
                <p><strong>Mã HV:</strong> #{{ $member->id }}</p>
                <p><strong>Họ tên:</strong> {{ $member->name }}</p>
                <p><strong>Điện thoại:</strong> {{ $member->phone ?: 'Chưa cập nhật' }}</p>
                <p><strong>Email:</strong> {{ $member->email ?: 'Chưa cập nhật' }}</p>
                <p><strong>Giới tính:</strong> {{ $member->gender ?: 'Chưa cập nhật' }}</p>
                <p><strong>Ngày sinh:</strong> {{ $member->birthday?->format('d/m/Y') ?: 'Chưa cập nhật' }}</p>
                <p><strong>Địa chỉ:</strong> {{ $member->address ?: 'Chưa cập nhật' }}</p>
                <p><strong>Gói hiện tại:</strong> {{ $member->package ?: 'Chưa đăng ký' }}</p>
                <p class="mb-0"><strong>Hiệu lực:</strong>
                    {{ $member->start_date?->format('d/m/Y') ?? '-' }} &rarr; {{ $member->end_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('registrations.create', ['member_id' => $member->id]) }}" class="btn btn-primary w-100">
                    <i class="bi bi-clipboard-plus me-1"></i>Đăng ký gói tập mới
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card stat-card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Lịch sử đăng ký tập &amp; thanh toán</h6>
                <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-secondary">Danh sách HV</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Mã ĐK</th>
                                <th>Gói tập</th>
                                <th>HLV</th>
                                <th>Thời gian</th>
                                <th>Đã thanh toán</th>
                                <th>Trạng thái</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->registrations as $reg)
                                <tr>
                                    <td>#{{ $reg->id }}</td>
                                    <td class="fw-semibold">{{ $reg->package?->name ?? 'N/A' }}</td>
                                    <td>{{ $reg->trainer?->name ?? 'Không có' }}</td>
                                    <td class="small">{{ $reg->start_date?->format('d/m/Y') }} - {{ $reg->end_date?->format('d/m/Y') }}</td>
                                    <td class="text-success fw-semibold">{{ number_format($reg->payments->where('status', 'paid')->sum('amount'), 0, ',', '.') }} đ</td>
                                    <td>
                                        <span class="badge {{ $reg->status === 'active' ? 'bg-success' : ($reg->status === 'expired' ? 'bg-secondary' : 'bg-danger') }}">
                                            {{ $reg->status === 'active' ? 'Đang tập' : ($reg->status === 'expired' ? 'Hết hạn' : 'Đã hủy') }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('registrations.show', $reg) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">Hội viên chưa có đăng ký gói tập nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
