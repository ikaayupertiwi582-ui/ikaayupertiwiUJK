<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Andika Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

{{-- NAVBAR --}}
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">🍞 Andika Bakery</span>
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">📊 Dashboard</a>
        <a href="{{ route('bahan-baku.index') }}" class="btn btn-light btn-sm">🥐 Bahan Baku</a>
        <a href="{{ route('supplier.index') }}" class="btn btn-info btn-sm">🚚 Supplier</a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">

    {{-- GREETING --}}
    <div class="mb-4">
        <h4 class="fw-bold">Selamat datang, {{ auth()->user()->name }}! 👋</h4>
        <p class="text-muted">Berikut ringkasan inventori Andika Bakery hari ini.</p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-dark text-white">
                <div class="card-body">
                    <div class="fs-4">📦</div>
                    <div class="fs-2 fw-bold">{{ $totalBahan }}</div>
                    <div class="text-white-50">Total Bahan Baku</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <div class="fs-4">🚚</div>
                    <div class="fs-2 fw-bold">{{ $totalSupplier }}</div>
                    <div class="text-white-50">Total Supplier</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning">
                <div class="card-body">
                    <div class="fs-4">⚠️</div>
                    <div class="fs-2 fw-bold">{{ $stokMenipis }}</div>
                    <div class="text-dark">Stok Menipis</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-danger text-white">
                <div class="card-body">
                    <div class="fs-4">🚨</div>
                    <div class="fs-2 fw-bold">{{ $stokHabis }}</div>
                    <div class="text-white-50">Stok Habis</div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL ALERT --}}
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h6 class="mb-0">⚠️ Bahan Baku yang Perlu Perhatian</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alertBahan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td>{{ $item->stok_minimum }}</td>
                        <td>
                            @if($item->stok == 0)
                                <span class="badge bg-danger">Habis</span>
                            @else
                                <span class="badge bg-warning text-dark">Menipis</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-success">
                            ✅ Semua stok dalam kondisi aman!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>