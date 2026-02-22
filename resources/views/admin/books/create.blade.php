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
        <!-- Header with back button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="/admin/books" class="btn btn-outline-secondary mb-2">
                    <i class="bi bi-arrow-left"></i> Back to Book List
                </a>
                <h2 class="h3 text-primary mt-2">
                    <i class="bi bi-plus-circle"></i> Tambah Buku Baru
                </h2>
            </div>
        </div>

        <!-- Form Card -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary">
                            <i class="bi bi-book"></i> Form Tambah Buku
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="/admin/books" method="POST">
                            @csrf

                            <!-- Kode Buku -->
                            <div class="mb-3">
                                <label for="kode_buku" class="form-label fw-bold">Kode Buku <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                                    <input type="text" 
                                           class="form-control @error('kode_buku') is-invalid @enderror" 
                                           id="kode_buku" 
                                           name="kode_buku" 
                                           value="{{ old('kode_buku') }}"
                                           placeholder="Contoh: BK-001"
                                           required>
                                </div>
                                @error('kode_buku')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Masukkan kode unik untuk buku.</div>
                            </div>

                            <!-- Judul Buku -->
                            <div class="mb-3">
                                <label for="judul_buku" class="form-label fw-bold">Judul Buku <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-book"></i></span>
                                    <input type="text" 
                                           class="form-control @error('judul_buku') is-invalid @enderror" 
                                           id="judul_buku" 
                                           name="judul_buku" 
                                           value="{{ old('judul_buku') }}"
                                           placeholder="Masukkan judul buku"
                                           required>
                                </div>
                                @error('judul_buku')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Pengarang -->
                            <div class="mb-3">
                                <label for="pengarang" class="form-label fw-bold">Pengarang <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-pencil"></i></span>
                                    <input type="text" 
                                           class="form-control @error('pengarang') is-invalid @enderror" 
                                           id="pengarang" 
                                           name="pengarang" 
                                           value="{{ old('pengarang') }}"
                                           placeholder="Nama pengarang"
                                           required>
                                </div>
                                @error('pengarang')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Penerbit -->
                            <div class="mb-3">
                                <label for="penerbit" class="form-label fw-bold">Penerbit <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                                    <input type="text" 
                                           class="form-control @error('penerbit') is-invalid @enderror" 
                                           id="penerbit" 
                                           name="penerbit" 
                                           value="{{ old('penerbit') }}"
                                           placeholder="Nama penerbit"
                                           required>
                                </div>
                                @error('penerbit')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tahun -->
                            <div class="mb-4">
                                <label for="tahun" class="form-label fw-bold">Tahun <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                    <input type="text" 
                                           class="form-control @error('tahun') is-invalid @enderror" 
                                           id="tahun" 
                                           name="tahun" 
                                           value="{{ old('tahun') }}"
                                           placeholder="Contoh: 2024"
                                           required>
                                </div>
                                @error('tahun')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Masukkan tahun terbit (4 digit).</div>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save"></i> Simpan Buku
                                </button>
                                <a href="/admin/books" class="btn btn-outline-secondary px-4">
                                    <i class="bi bi-x-circle"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Card -->
                <div class="card mt-4 bg-light border-0">
                    <div class="card-body">
                        <h6 class="card-title text-primary">
                            <i class="bi bi-info-circle"></i> Petunjuk Pengisian
                        </h6>
                        <ul class="small text-muted mb-0">
                            <li>Isi semua field yang bertanda <span class="text-danger">*</span> (wajib diisi)</li>
                            <li>Kode buku harus unik dan tidak boleh sama dengan buku lain</li>
                            <li>Tahun harus berupa angka 4 digit (contoh: 2024)</li>
                            <li>Pastikan semua data yang dimasukkan sudah benar</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>