<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin - Data Users</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <!-- Navbar -->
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
                        <a class="nav-link" href="/admin/transactions">
                            <i class="bi bi-journal-bookmark-fill"></i> Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/admin/users">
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
        <!-- Page Header with Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 text-primary">
                <i class="bi bi-people"></i> Data Users
            </h2>
            <a href="/admin/users/create" class="btn btn-success">
                <i class="bi bi-person-plus"></i> Tambah User
            </a>
        </div>

        <!-- Quick Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Total Users</h6>
                                <h2 class="mb-0">{{ $users->count() }}</h2>
                            </div>
                            <i class="bi bi-people fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Murid</h6>
                                <h2 class="mb-0">{{ $users->where('role', 'murid')->count() }}</h2>
                            </div>
                            <i class="bi bi-person fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Admin</h6>
                                <h2 class="mb-0">{{ $users->where('role', 'admin')->count() }}</h2>
                            </div>
                            <i class="bi bi-shield-lock fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary">
                    <i class="bi bi-table"></i> Daftar Users
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="px-3">ID</th>
                                <th class="px-3">NIS</th>
                                <th class="px-3">Nama</th>
                                <th class="px-3">Kelas</th>
                                <th class="px-3">Jurusan</th>
                                <th class="px-3">Username</th>
                                <th class="px-3">Role</th>
                                <th class="px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td class="px-3"><span class="badge bg-secondary">#{{ $user->id }}</span></td>
                                <td class="px-3"><strong>{{ $user->nis }}</strong></td>
                                <td class="px-3">{{ $user->nama_anggota }}</td>
                                <td class="px-3">{{ strtoupper(str_replace('_', ' ', $user->kelas)) }}</td>
                                <td class="px-3">{{ strtoupper($user->jurusan) }}</td>
                                <td class="px-3"><i class="bi bi-person-badge me-1"></i>{{ $user->username }}</td>
                                <td class="px-3">
                                    @if($user->role == 'admin')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-shield-lock"></i> Admin
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="bi bi-person"></i> Murid
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    <div class="d-flex gap-2">
                                        @if($user->role == 'admin')
                                            <!-- Disabled Edit Button for Admin -->
                                            <button class="btn btn-secondary btn-sm" 
                                                    onclick="alert('Tidak dapat mengedit admin!')">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>

                                            <!-- Disabled Delete Button for Admin -->
                                            <button class="btn btn-secondary btn-sm" 
                                                    onclick="alert('Tidak dapat menghapus admin!')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        @else
                                            <!-- Edit Button for Regular Users -->
                                            <a href="/admin/users/{{ $user->id }}/edit" 
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>

                                            <!-- Delete Button for Regular Users -->
                                            <form action="/admin/users/{{ $user->id }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">Belum ada user</h5>
                                    <p class="text-muted mb-3">Mulai dengan menambahkan user baru.</p>
                                    <a href="/admin/users/create" class="btn btn-primary">
                                        <i class="bi bi-person-plus"></i> Tambah User
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Navigation Cards -->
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
                            <i class="bi bi-journal-bookmark-fill text-primary"></i> Kelola Transaksi
                        </h5>
                        <p class="card-text text-muted">Lihat dan kelola data transaksi peminjaman</p>
                        <a href="/admin/transactions" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-right"></i> View Transactions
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