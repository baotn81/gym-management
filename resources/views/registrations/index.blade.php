@extends('layouts.app')

@section('title', 'Quản lý Đăng ký tập')
@section('page-title', 'Quản lý Đăng ký gói tập')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <div class="row g-2 align-items-center justify-content-between mb-3">
            <div class="col-lg-8">
                <form action="{{ route('registrations.index') }}" method="GET" class="row g-2">
                    <div class="col-sm-6">
                        <input type="text" name="keyword" class="form-control"
                               placeholder="Tìm theo hội viên, SĐT hoặc gói tập..."
                               value="{{ $keyword ?? '' }}">
                    </div>
                    <div class="col-sm-3">
                        <select name="status" class="form-select">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Đang tập</option>
                            <option value="expired" {{ ($status ?? '') === 'expired' ? 'selected' : '' }}>Hết hạn</option>
                            <option value="cancelled" {{ ($status ?? '') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tìm</button>
                        @if(($keyword ?? '') !== '' || ($status ?? '') !== '')
                            <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('registrations.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i>Đăng ký gói tập
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Hội viên</th>
                        <th>Gói tập</th>
                        <th>HLV</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Đã thu</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $registration)
                        @php
                            $paidTotal = $registration->payments->where('status', 'paid')->sum('amount');
                        @endphp
                        <tr>
                            <td>#{{ $registration->id }}</td>
                            <td class="fw-semibold">
                                {{ $registration->member?->name ?? 'N/A' }}
                                <div class="small text-muted">{{ $registration->member?->phone }}</div>
                            </td>
                            <td>
                                {{ $registration->package?->name ?? 'N/A' }}
                                <div class="small text-primary">{{ number_format($registration->package?->price ?? 0, 0, ',', '.') }} đ</div>
                            </td>
                            <td>{{ $registration->trainer?->name ?? 'Không có' }}</td>
                            <td>{{ $registration->start_date?->format('d/m/Y') }}</td>
                            <td>{{ $registration->end_date?->format('d/m/Y') }}</td>
                            <td class="fw-semibold text-success">{{ number_format($paidTotal, 0, ',', '.') }} đ</td>
                            <td>
                                <span class="badge {{ $registration->status === 'active' ? 'bg-success' : ($registration->status === 'expired' ? 'bg-secondary' : 'bg-danger') }}">
                                    {{ $registration->status === 'active' ? 'Đang tập' : ($registration->status === 'expired' ? 'Hết hạn' : 'Đã hủy') }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('registrations.show', $registration) }}" class="btn btn-info btn-sm text-white" title="Chi tiết">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('payments.create', ['registration_id' => $registration->id]) }}" class="btn btn-success btn-sm" title="Thu tiền">
                                    <i class="bi bi-cash"></i>
                                </a>
                                <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-warning btn-sm" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Xóa đăng ký này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">Chưa có đăng ký tập nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $registrations->links() }}</div>
    </div>
</div>
@endsection
