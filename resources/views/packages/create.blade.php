@extends('layouts.app')

@section('title', 'Thêm Gói tập')
@section('page-title', 'Thêm Gói tập mới')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('packages.store') }}" method="POST">
            @csrf
            @include('packages._form', ['package' => null])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Lưu gói tập</button>
                <a href="{{ route('packages.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
