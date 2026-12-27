<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Họ tên <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $member->name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $member->email ?? '') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Giới tính</label>
        <select name="gender" class="form-select">
            <option value="">-- Chọn giới tính --</option>
            @foreach(['Nam', 'Nữ', 'Khác'] as $genderOption)
                <option value="{{ $genderOption }}" {{ old('gender', $member->gender ?? '') === $genderOption ? 'selected' : '' }}>
                    {{ $genderOption }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Ngày sinh</label>
        <input type="date" name="birthday" class="form-control"
               value="{{ old('birthday', isset($member?->birthday) ? $member->birthday->format('Y-m-d') : '') }}">
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Địa chỉ</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $member->address ?? '') }}" placeholder="Số nhà, đường, quận/huyện, Đà Nẵng...">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Gói tập (tóm tắt nhanh)</label>
        <input type="text" name="package" list="packageSuggestions" class="form-control"
               value="{{ old('package', $member->package ?? '') }}" placeholder="Hoặc tạo ở mục Đăng ký tập">
        <datalist id="packageSuggestions">
            @foreach($packages as $pkg)
                <option value="{{ $pkg->name }}">
            @endforeach
        </datalist>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Ngày bắt đầu</label>
        <input type="date" name="start_date" class="form-control"
               value="{{ old('start_date', isset($member?->start_date) ? $member->start_date->format('Y-m-d') : '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Ngày kết thúc</label>
        <input type="date" name="end_date" class="form-control"
               value="{{ old('end_date', isset($member?->end_date) ? $member->end_date->format('Y-m-d') : '') }}">
    </div>
</div>
