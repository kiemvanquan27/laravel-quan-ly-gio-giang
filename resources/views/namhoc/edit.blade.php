<h3>✏️ Sửa năm học</h3>

<form method="POST">
@csrf @method('PUT')

<input name="ten_nam" value="{{ $item->ten_nam }}" class="form-control">

<button class="btn btn-success mt-2">Cập nhật</button>

</form>