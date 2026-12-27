@extends('layouts.app')

@section('title', 'Thêm Hội viên')
@section('page-title', 'Thêm Hội viên mới')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('members.store') }}" method="POST">
            @csrf
            @include('members._form', ['member' => null])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Lưu hội viên
                </button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
