<h3>✏️ Sửa khóa học</h3>

<form method="POST">
@csrf @method('PUT')

<input name="ten_khoa" value="{{ $item->ten_khoa }}" class="form-control mb-2">

<input name="nam_bat_dau" value="{{ $item->nam_bat_dau }}" class="form-control mb-2">

<select name="trinh_do" class="form-control mb-2">
<option value="cao_dang" {{ $item->trinh_do == 'cao_dang' ? 'selected' : '' }}>Cao đẳng</option>
<option value="trung_cap" {{ $item->trinh_do == 'trung_cap' ? 'selected' : '' }}>Trung cấp</option>
</select>

<button class="btn btn-success">Cập nhật</button>

</form>