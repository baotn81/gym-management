@extends('layouts.app')

@section('title', 'Sửa Huấn luyện viên')
@section('page-title', 'Cập nhật Huấn luyện viên')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('trainers.update', $trainer) }}" method="POST">
            @csrf
            @method('PUT')
            @include('trainers._form', ['trainer' => $trainer])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Cập nhật</button>
                <a href="{{ route('trainers.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
