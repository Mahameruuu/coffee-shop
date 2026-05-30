<div class="mb-3">
    <label class="form-label">Nama Member</label>
    <input type="text" name="nama_member" class="form-control" value="{{ old('nama_member', $member->nama_member) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Total Poin</label>
    <input type="number" name="total_poin" class="form-control" value="{{ old('total_poin', $member->total_poin ?? 0) }}" min="0">
</div>
