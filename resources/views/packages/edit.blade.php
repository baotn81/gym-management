@extends('layouts.app')

@section('title', 'Sửa Gói tập')
@section('page-title', 'Cập nhật Gói tập')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('packages.update', $package) }}" method="POST">
            @csrf
            @method('PUT')
            @include('packages._form', ['package' => $package])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Cập nhật</button>
                <a href="{{ route('packages.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
