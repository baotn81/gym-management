@extends('layouts.app')

@section('title', 'Quản lý Gói tập')
@section('page-title', 'Quản lý Gói tập')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <div class="row g-2 align-items-center justify-content-between mb-3">
            <div class="col-lg-8">
                <form action="{{ route('packages.index') }}" method="GET" class="row g-2">
                    <div class="col-sm-6">
                        <input type="text" name="keyword" class="form-control"
                               placeholder="Tìm theo tên hoặc mô tả gói tập..."
                               value="{{ $keyword ?? '' }}">
                    </div>
                    <div class="col-sm-3">
                        <select name="status" class="form-select">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Đang mở bán</option>
                            <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Ngừng áp dụng</option>
                        </select>
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tìm</button>
                        @if(($keyword ?? '') !== '' || ($status ?? '') !== '')
                            <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                        @endif
                    </div>
                </form>
            </div>
            @if(auth()->user()->isAdmin())
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('packages.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-lg me-1"></i>Thêm gói tập
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên gói tập</th>
                        <th>Thời hạn</th>
                        <th class="text-end">Giá gói</th>
                        <th>Lượt đăng ký</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $package)
                        <tr>
                            <td>#{{ $package->id }}</td>
                            <td class="fw-semibold">{{ $package->name }}</td>
                            <td>{{ $package->duration_days }} ngày</td>
                            <td class="text-end fw-semibold text-primary">{{ number_format($package->price, 0, ',', '.') }} đ</td>
                            <td><span class="badge bg-secondary">{{ $package->registrations_count }}</span></td>
                            <td>
                                <span class="badge {{ $package->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $package->status === 'active' ? 'Đang hoạt động' : 'Ngừng áp dụng' }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('packages.show', $package) }}" class="btn btn-info btn-sm text-white" title="Xem">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('packages.edit', $package) }}" class="btn btn-warning btn-sm" title="Sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('packages.destroy', $package) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa gói tập này?')">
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
                        <tr><td colspan="7" class="text-center text-muted py-4">Chưa có gói tập nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $packages->links() }}</div>
    </div>
</div>
@endsection
