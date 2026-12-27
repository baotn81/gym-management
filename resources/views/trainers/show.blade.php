@extends('layouts.app')

@section('title', 'Chi tiết Huấn luyện viên')
@section('page-title', 'Hồ sơ Huấn luyện viên: ' . $trainer->name)

@section('content')
<div class="row g-3">
    <div class="col-md-5">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">{{ $trainer->name }}</h5>
                <p><strong>Điện thoại:</strong> {{ $trainer->phone ?: 'Chưa cập nhật' }}</p>
                <p><strong>Email:</strong> {{ $trainer->email ?: 'Chưa cập nhật' }}</p>
                <p><strong>Chuyên môn:</strong> {{ $trainer->specialization ?: 'Chưa cập nhật' }}</p>
                <p class="mb-0"><strong>Trạng thái:</strong>
                    <span class="badge {{ $trainer->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $trainer->status === 'active' ? 'Đang làm việc' : 'Tạm nghỉ' }}
                    </span>
                </p>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('trainers.edit', $trainer) }}" class="btn btn-warning btn-sm">Sửa</a>
                @endif
                <a href="{{ route('trainers.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card stat-card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Danh sách đăng ký phụ trách</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Hội viên</th>
                            <th>Gói tập</th>
                            <th>Thời hạn</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trainer->registrations as $reg)
                            <tr>
                                <td>{{ $reg->member?->name ?? 'N/A' }}</td>
                                <td>{{ $reg->package?->name ?? 'N/A' }}</td>
                                <td class="small">{{ $reg->start_date?->format('d/m/Y') }} - {{ $reg->end_date?->format('d/m/Y') }}</td>
                                <td><span class="badge bg-info text-dark">{{ $reg->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Chưa phụ trách đăng ký nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
