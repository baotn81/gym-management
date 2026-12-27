<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Họ tên HLV <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $trainer->name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $trainer->phone ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $trainer->email ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Chuyên môn</label>
        <input type="text" name="specialization" class="form-control"
               value="{{ old('specialization', $trainer->specialization ?? '') }}" placeholder="VD: Thể hình, Yoga, Cardio...">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Trạng thái <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active" {{ old('status', $trainer->status ?? 'active') === 'active' ? 'selected' : '' }}>Đang làm việc</option>
            <option value="inactive" {{ old('status', $trainer->status ?? '') === 'inactive' ? 'selected' : '' }}>Tạm nghỉ</option>
        </select>
    </div>
</div>
