<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tên gói tập <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $package->name ?? '') }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Thời hạn (ngày) <span class="text-danger">*</span></label>
        <input type="number" name="duration_days" min="1" class="form-control" value="{{ old('duration_days', $package->duration_days ?? 30) }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Giá gói (VNĐ) <span class="text-danger">*</span></label>
        <input type="number" name="price" min="0" step="1000" class="form-control" value="{{ old('price', isset($package) ? (int) $package->price : 500000) }}" required>
    </div>

    <div class="col-md-8">
        <label class="form-label fw-semibold">Mô tả chi tiết</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $package->description ?? '') }}</textarea>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active" {{ old('status', $package->status ?? 'active') === 'active' ? 'selected' : '' }}>Đang hoạt động</option>
            <option value="inactive" {{ old('status', $package->status ?? '') === 'inactive' ? 'selected' : '' }}>Ngừng áp dụng</option>
        </select>
    </div>
</div>
