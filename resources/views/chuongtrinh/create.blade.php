@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-3">🎓 Thêm chương trình đào tạo</h3>

    <form method="POST" action="/chuong-trinh">
        @csrf

        {{-- Tên ngành --}}
        <div class="mb-3">
            <label>Tên ngành</label>
            <input type="text" name="ten_nganh" class="form-control"
                   placeholder="VD: Công nghệ thông tin">
        </div>

        {{-- Trình độ --}}
        <div class="mb-3">
            <label>Trình độ</label>
<select name="trinh_do" id="trinh_do" class="form-control">                <option value="">-- Chọn trình độ --</option>
<option value="cao_dang">Cao đẳng (3 năm - 6 học kỳ)</option>
<option value="trung_cap">Trung cấp (2.5 năm - 5 học kỳ)</option>
            </select>
        </div>

        {{-- Số học kỳ --}}
        <div class="mb-3">
            <label>Số học kỳ</label>
            <input type="number" name="so_hoc_ky" class="form-control"
                   placeholder="VD: 6">
        </div>
<script>
document.getElementById('trinh_do').addEventListener('change', function() {
    let soHocKy = document.querySelector('input[name="so_hoc_ky"]');

    if (this.value === 'cao_dang') soHocKy.value = 6;
    if (this.value === 'trung_cap') soHocKy.value = 5;
});
</script>
        <button class="btn btn-success">💾 Lưu</button>
        <a href="/chuong-trinh" class="btn btn-secondary">← Quay lại</a>
    </form>

</div>

@endsection