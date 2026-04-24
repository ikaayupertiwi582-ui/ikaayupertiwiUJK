<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow" style="max-width: 600px; margin: auto;">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Bahan Baku</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('bahan-baku.update', $bahanBaku->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="nama" class="form-control" value="{{ $bahanBaku->nama }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option {{ $bahanBaku->kategori == 'Tepung & Pati' ? 'selected' : '' }}>Tepung & Pati</option>
                        <option {{ $bahanBaku->kategori == 'Pemanis' ? 'selected' : '' }}>Pemanis</option>
                        <option {{ $bahanBaku->kategori == 'Lemak & Minyak' ? 'selected' : '' }}>Lemak & Minyak</option>
                        <option {{ $bahanBaku->kategori == 'Susu & Telur' ? 'selected' : '' }}>Susu & Telur</option>
                        <option {{ $bahanBaku->kategori == 'Ragi & Pengembang' ? 'selected' : '' }}>Ragi & Pengembang</option>
                        <option {{ $bahanBaku->kategori == 'Coklat & Kacang' ? 'selected' : '' }}>Coklat & Kacang</option>
                        <option {{ $bahanBaku->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ $bahanBaku->stok }}" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Satuan</label>
                        <select name="satuan" class="form-select" required>
                            <option {{ $bahanBaku->satuan == 'kg' ? 'selected' : '' }}>kg</option>
                            <option {{ $bahanBaku->satuan == 'gram' ? 'selected' : '' }}>gram</option>
                            <option {{ $bahanBaku->satuan == 'liter' ? 'selected' : '' }}>liter</option>
                            <option {{ $bahanBaku->satuan == 'ml' ? 'selected' : '' }}>ml</option>
                            <option {{ $bahanBaku->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                            <option {{ $bahanBaku->satuan == 'bks' ? 'selected' : '' }}>bks</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Harga per Unit (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="{{ $bahanBaku->harga }}" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control" value="{{ $bahanBaku->stok_minimum }}" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('bahan-baku.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>