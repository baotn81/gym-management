@extends('layouts.app')

@section('title', 'Chi tiết Gói tập')
@section('page-title', 'Chi tiết Gói tập: ' . $package->name)

@section('content')
<div class="row g-3">
    <div class="col-md-5">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">{{ $package->name }}</h5>
                <p><strong>Thời hạn:</strong> {{ $package->duration_days }} ngày</p>
                <p><strong>Giá gói:</strong> <span class="text-primary fw-bold">{{ number_format($package->price, 0, ',', '.') }} đ</span></p>
                <p><strong>Trạng thái:</strong>
                    <span class="badge {{ $package->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $package->status === 'active' ? 'Đang hoạt động' : 'Ngừng áp dụng' }}
                    </span>
                </p>
                <p class="mb-0"><strong>Mô tả:</strong> {{ $package->description ?: 'Không có mô tả.' }}</p>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('packages.edit', $package) }}" class="btn btn-warning btn-sm">Sửa gói</a>
                @endif
                <a href="{{ route('packages.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card stat-card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Hội viên đã đăng ký gói này</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Hội viên</th>
                            <th>Bắt đầu</th>
                            <th>Kết thúc</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($package->registrations as $reg)
                            <tr>
                                <td>{{ $reg->member?->name ?? 'N/A' }}</td>
                                <td>{{ $reg->start_date?->format('d/m/Y') }}</td>
                                <td>{{ $reg->end_date?->format('d/m/Y') }}</td>
                                <td><span class="badge bg-info text-dark">{{ $reg->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Chưa có lượt đăng ký nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
