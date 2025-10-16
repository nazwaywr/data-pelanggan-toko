<form action="{{ route('customers.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Daftar</label>
        <input type="date" name="tanggal_daftar" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
