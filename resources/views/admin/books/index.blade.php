<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="/admin">📚 Admin Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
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
                        <a class="nav-link" href="/admin/transactions">
                            <i class="bi bi-journal-bookmark-fill"></i> View Transactions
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
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 text-primary">
                <i class="bi bi-book"></i> Data Buku
            </h2>
            <a href="/admin/books/create" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Buku
            </a>
        </div>

        <!-- Quick Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Total Buku</h6>
                                <h2 class="mb-0">{{ $books->count() }}</h2>
                            </div>
                            <i class="bi bi-book fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Tersedia</h6>
                                <h2 class="mb-0">{{ $books->where('activeTransaction', null)->count() }}</h2>
                            </div>
                            <i class="bi bi-check-circle fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Dipinjam</h6>
                                <h2 class="mb-0">{{ $books->where('activeTransaction', true)->count() }}</h2>
                            </div>
                            <i class="bi bi-clock-history fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Books Table -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary">
                    <i class="bi bi-table"></i> Daftar Buku
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="px-3">Kode Buku</th>
                                <th class="px-3">Judul</th>
                                <th class="px-3">Pengarang</th>
                                <th class="px-3">Penerbit</th>
                                <th class="px-3">Tahun</th>
                                <th class="px-3">Status</th>
                                <th class="px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $book)
                            <tr>
                                <td class="px-3"><span class="badge bg-secondary">{{ $book->kode_buku }}</span></td>
                                <td class="px-3 fw-bold">{{ $book->judul_buku }}</td>
                                <td class="px-3">{{ $book->pengarang }}</td>
                                <td class="px-3">{{ $book->penerbit }}</td>
                                <td class="px-3">{{ $book->tahun }}</td>
                                <td class="px-3">
                                    @if($book->activeTransaction)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock-history"></i> Dipinjam
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Tersedia
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    <div class="btn-group" role="group">
                                        <a href="/admin/books/{{ $book->id }}/edit" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="/admin/books/{{ $book->id }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this book?');">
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
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">No books found</h5>
                                    <p class="text-muted mb-3">Start by adding your first book to the library.</p>
                                    <a href="/admin/books/create" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Tambah Buku
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Admin Navigation Cards -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-journal-bookmark-fill text-primary"></i> Transactions
                        </h5>
                        <p class="card-text text-muted">View all borrowing and return transactions</p>
                        <a href="/admin/transactions" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-right"></i> View Transactions
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-people text-primary"></i> Users
                        </h5>
                        <p class="card-text text-muted">Manage user accounts and permissions</p>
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