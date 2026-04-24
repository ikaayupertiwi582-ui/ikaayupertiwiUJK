<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow" style="max-width: 600px; margin: auto;">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">+ Tambah Bahan Baku</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('bahan-baku.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Tepung Terigu" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option>Tepung & Pati</option>
                        <option>Pemanis</option>
                        <option>Lemak & Minyak</option>
                        <option>Susu & Telur</option>
                        <option>Ragi & Pengembang</option>
                        <option>Coklat & Kacang</option>
                        <option>Lainnya</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="0" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Satuan</label>
                        <select name="satuan" class="form-select" required>
                            <option>kg</option>
                            <option>gram</option>
                            <option>liter</option>
                            <option>ml</option>
                            <option>pcs</option>
                            <option>bks</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Harga per Unit (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="0" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control" placeholder="0" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('bahan-baku.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>