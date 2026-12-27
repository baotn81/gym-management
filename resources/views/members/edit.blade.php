@extends('layouts.app')

@section('title', 'Cập nhật Hội viên')
@section('page-title', 'Cập nhật thông tin Hội viên')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('members.update', $member) }}" method="POST">
            @csrf
            @method('PUT')
            @include('members._form', ['member' => $member])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Cập nhật
                </button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
