<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin - Data Transaksi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <!-- Navbar (preserved) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="/admin">📚 Admin Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/books">
                            <i class="bi bi-book"></i> Data Buku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/admin/transactions">
                            <i class="bi bi-journal-bookmark-fill"></i> Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/users">
                            <i class="bi bi-people"></i> Manage Users
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3">
                        <i class="bi bi-shield-lock"></i> Admin: {{ auth()->user()->username }}
                    </span>
                    <form action="/logout" method="post" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header with Add Button (matching Kelola Buku style) -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 text-primary">
                <i class="bi bi-journal-bookmark-fill"></i> Data Transaksi
            </h2>
            <a href="/admin/transactions/create" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Transaksi
            </a>
        </div>

        <!-- Quick Stats Cards (matching the admin style) -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Total Transaksi</h6>
                                <h2 class="mb-0">{{ $transactions->count() }}</h2>
                            </div>
                            <i class="bi bi-journal-bookmark-fill fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Sedang Dipinjam</h6>
                                <h2 class="mb-0">{{ $transactions->where('status', 'dipinjam')->count() }}</h2>
                            </div>
                            <i class="bi bi-clock-history fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Selesai</h6>
                                <h2 class="mb-0">{{ $transactions->where('status', 'dikembalikan')->count() }}</h2>
                            </div>
                            <i class="bi bi-check-circle fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Buku Dipinjam</h6>
                                <h2 class="mb-0">{{ $transactions->where('status', 'dipinjam')->pluck('book_id')->unique()->count() }}</h2>
                            </div>
                            <i class="bi bi-book fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transactions Table (matching the buku table style) -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary">
                    <i class="bi bi-table"></i> Daftar Transaksi
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="px-3">ID</th>
                                <th class="px-3">NIS</th>
                                <th class="px-3">Nama Siswa</th>
                                <th class="px-3">Kelas</th>
                                <th class="px-3">Jurusan</th>
                                <th class="px-3">Judul Buku</th>
                                <th class="px-3">Tgl Pinjam</th>
                                <th class="px-3">Tgl Kembali</th>
                                <th class="px-3">Status</th>
                                <th class="px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td class="px-3"><span class="badge bg-secondary">#{{ $trx->id }}</span></td>
                                <td class="px-3"><strong>{{ $trx->user->nis }}</strong></td>
                                <td class="px-3">{{ $trx->user->nama_anggota }}</td>
                                <td class="px-3">{{ $trx->user->kelas }}</td>
                                <td class="px-3">{{ $trx->user->jurusan }}</td>
                                <td class="px-3">
                                    <i class="bi bi-book text-primary me-1"></i>
                                    {{ $trx->book->judul_buku }}
                                </td>
                                <td class="px-3">
                                    <span class="badge bg-info">
                                        <i class="bi bi-calendar"></i>
                                        {{ $trx->tanggal_dipinjam->format('d-m-Y') }}
                                    </span>
                                </td>
                                <td class="px-3">
                                    @if($trx->tanggal_dikembalikan)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i>
                                            {{ $trx->tanggal_dikembalikan->format('d-m-Y') }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    @if($trx->status == 'dipinjam')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock-history"></i> Dipinjam
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Dikembalikan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    <div class="d-flex gap-2">
                                        <!-- Edit Button -->
                                        <a href="/admin/transactions/{{ $trx->id }}/edit" 
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="/admin/transactions/{{ $trx->id }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">Belum ada transaksi</h5>
                                    <p class="text-muted mb-3">Mulai dengan menambahkan transaksi baru.</p>
                                    <a href="/admin/transactions/create" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Tambah Transaksi
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Navigation Cards (matching the buku menu style) -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-book text-primary"></i> Kelola Buku
                        </h5>
                        <p class="card-text text-muted">Lihat dan kelola daftar buku perpustakaan</p>
                        <a href="/admin/books" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-right"></i> View Books
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-people text-primary"></i> Kelola Users
                        </h5>
                        <p class="card-text text-muted">Atur data anggota dan user perpustakaan</p>
                        <a href="/admin/users" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-right"></i> Manage Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>