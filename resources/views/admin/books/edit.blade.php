<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin - Tambah Buku</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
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
        <!-- Header with back button -->
        <div class="mb-4">
            <a href="/admin/books" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Buku
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <!-- Form Card -->
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="card-title mb-0">
                            <i class="bi bi-plus-circle"></i> Tambah Buku Baru
                        </h4>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="/admin/books" method="POST">
                            @csrf

                            <!-- Kode Buku -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-upc-scan text-primary"></i> Kode Buku
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="kode_buku" 
                                       placeholder="Masukkan kode buku"
                                       value="{{ old('kode_buku') }}"
                                       required>
                                @error('kode_buku')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Judul Buku -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-book text-primary"></i> Judul Buku
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="judul_buku" 
                                       placeholder="Masukkan judul buku"
                                       value="{{ old('judul_buku') }}"
                                       required>
                                @error('judul_buku')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Penulis -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-pencil text-primary"></i> Penulis
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="pengarang" 
                                       placeholder="Masukkan nama penulis"
                                       value="{{ old('pengarang') }}"
                                       required>
                                @error('pengarang')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Penerbit -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-building text-primary"></i> Penerbit
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="penerbit" 
                                       placeholder="Masukkan nama penerbit"
                                       value="{{ old('penerbit') }}"
                                       required>
                                @error('penerbit')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tahun Terbit -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-calendar text-primary"></i> Tahun Terbit
                                </label>
                                <input type="number" 
                                       class="form-control form-control-lg" 
                                       name="tahun" 
                                       placeholder="Contoh: 2024"
                                       min="1900" 
                                       max="{{ date('Y') }}"
                                       value="{{ old('tahun') }}"
                                       required>
                                @error('tahun')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Masukkan tahun antara 1900 - {{ date('Y') }}</div>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save"></i> Simpan Buku
                                </button>
                                <a href="/admin/books" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="card mt-3 bg-light border-0">
                    <div class="card-body py-2">
                        <p class="small text-muted mb-0">
                            <i class="bi bi-info-circle text-primary"></i> 
                            Semua field harus diisi. Pastikan data yang dimasukkan sudah benar.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>