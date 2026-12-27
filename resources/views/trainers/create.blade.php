@extends('layouts.app')

@section('title', 'Thêm Huấn luyện viên')
@section('page-title', 'Thêm Huấn luyện viên mới')

@section('content')
<div class="card stat-card">
    <div class="card-body p-4">
        <form action="{{ route('trainers.store') }}" method="POST">
            @csrf
            @include('trainers._form', ['trainer' => null])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Lưu HLV</button>
                <a href="{{ route('trainers.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
