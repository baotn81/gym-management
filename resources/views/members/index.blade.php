@extends('layouts.app')

@section('title', 'Quản lý Hội viên')
@section('page-title', 'Quản lý Hội viên')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <div class="row g-2 align-items-center justify-content-between mb-3">
            <div class="col-lg-8">
                <form action="{{ route('members.index') }}" method="GET" class="row g-2">
                    <div class="col-sm-6">
                        <input type="text" name="keyword" class="form-control"
                               placeholder="Tìm theo tên, SĐT hoặc email..."
                               value="{{ $keyword ?? '' }}">
                    </div>
                    <div class="col-sm-3">
                        <select name="gender" class="form-select">
                            <option value="">-- Tất cả giới tính --</option>
                            <option value="Nam" {{ ($gender ?? '') === 'Nam' ? 'selected' : '' }}>Nam</option>
                            <option value="Nữ" {{ ($gender ?? '') === 'Nữ' ? 'selected' : '' }}>Nữ</option>
                            <option value="Khác" {{ ($gender ?? '') === 'Khác' ? 'selected' : '' }}>Khác</option>
                        </select>
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>Tìm
                        </button>
                        @if(($keyword ?? '') !== '' || ($gender ?? '') !== '')
                            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('members.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i>Thêm hội viên
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Giới tính</th>
                        <th>Gói hiện tại</th>
                        <th>Số lượt ĐK</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>#{{ $member->id }}</td>
                            <td class="fw-semibold">{{ $member->name }}</td>
                            <td>{{ $member->phone ?: '-' }}</td>
                            <td>{{ $member->email ?: '-' }}</td>
                            <td>{{ $member->gender ?: '-' }}</td>
                            <td>
                                @if($member->package)
                                    <span class="badge bg-info text-dark">{{ $member->package }}</span>
                                @else
                                    <span class="text-muted small">Chưa đăng ký</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $member->registrations_count }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('members.show', $member) }}" class="btn btn-info btn-sm text-white" title="Xem chi tiết">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa hội viên này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Không tìm thấy hội viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $members->links() }}
        </div>
    </div>
</div>
@endsection
