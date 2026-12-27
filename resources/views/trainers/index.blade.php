@extends('layouts.app')

@section('title', 'Quản lý Huấn luyện viên')
@section('page-title', 'Quản lý Huấn luyện viên (HLV)')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <div class="row g-2 align-items-center justify-content-between mb-3">
            <div class="col-lg-8">
                <form action="{{ route('trainers.index') }}" method="GET" class="row g-2">
                    <div class="col-sm-6">
                        <input type="text" name="keyword" class="form-control"
                               placeholder="Tìm theo tên, SĐT hoặc chuyên môn..."
                               value="{{ $keyword ?? '' }}">
                    </div>
                    <div class="col-sm-3">
                        <select name="status" class="form-select">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Đang làm việc</option>
                            <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Tạm nghỉ</option>
                        </select>
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tìm</button>
                        @if(($keyword ?? '') !== '' || ($status ?? '') !== '')
                            <a href="{{ route('trainers.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                        @endif
                    </div>
                </form>
            </div>
            @if(auth()->user()->isAdmin())
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('trainers.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-lg me-1"></i>Thêm HLV
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Chuyên môn</th>
                        <th>Số học viên</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainers as $trainer)
                        <tr>
                            <td>#{{ $trainer->id }}</td>
                            <td class="fw-semibold">{{ $trainer->name }}</td>
                            <td>{{ $trainer->phone ?: '-' }}</td>
                            <td>{{ $trainer->email ?: '-' }}</td>
                            <td>{{ $trainer->specialization ?: '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $trainer->registrations_count }}</span></td>
                            <td>
                                <span class="badge {{ $trainer->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $trainer->status === 'active' ? 'Đang làm việc' : 'Tạm nghỉ' }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('trainers.show', $trainer) }}" class="btn btn-info btn-sm text-white" title="Xem">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('trainers.edit', $trainer) }}" class="btn btn-warning btn-sm" title="Sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('trainers.destroy', $trainer) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa huấn luyện viên này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Chưa có huấn luyện viên nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $trainers->links() }}</div>
    </div>
</div>
@endsection
