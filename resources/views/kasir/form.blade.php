<div class="mb-3">
    <label class="form-label">Nama Kasir</label>
    <input type="text" name="nama_kasir" class="form-control" value="{{ old('nama_kasir', $kasir->nama_kasir) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">ID Cabang</label>
    <input type="number" name="id_cabang" class="form-control" value="{{ old('id_cabang', $kasir->id_cabang) }}">
</div>
