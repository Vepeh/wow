<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin - Tambah User</title>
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
        <!-- Header with back button -->
        <div class="mb-4">
            <a href="/admin/users" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Users
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <!-- Form Card -->
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="card-title mb-0">
                            <i class="bi bi-person-plus"></i> Tambah User Baru
                        </h4>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="/admin/users" method="POST">
                            @csrf

                            <!-- NIS -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-upc-scan text-primary"></i> NIS
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="nis" 
                                       placeholder="Masukkan NIS"
                                       value="{{ old('nis') }}"
                                       required>
                                @error('nis')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-person text-primary"></i> Nama Lengkap
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="nama_anggota" 
                                       placeholder="Masukkan nama lengkap"
                                       value="{{ old('nama_anggota') }}"
                                       required>
                                @error('nama_anggota')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <!-- Kelas -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-building text-primary"></i> Kelas
                                    </label>
                                    <select name="kelas" class="form-select form-select-lg">
                                        <option value="x_tel1" {{ old('kelas') == 'x_tel1' ? 'selected' : '' }}>X TEL 1</option>
                                        <option value="x_tel2" {{ old('kelas') == 'x_tel2' ? 'selected' : '' }}>X TEL 2</option>
                                        <option value="x_tel3" {{ old('kelas') == 'x_tel3' ? 'selected' : '' }}>X TEL 3</option>
                                    </select>
                                </div>

                                <!-- Jurusan -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-gear text-primary"></i> Jurusan
                                    </label>
                                    <select name="jurusan" class="form-select form-select-lg">
                                        <option value="rpl" {{ old('jurusan') == 'rpl' ? 'selected' : '' }}>RPL</option>
                                        <option value="tkj" {{ old('jurusan') == 'tkj' ? 'selected' : '' }}>TKJ</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-person-badge text-primary"></i> Username
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       name="username" 
                                       placeholder="Masukkan username"
                                       value="{{ old('username') }}"
                                       required>
                                @error('username')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-lock text-primary"></i> Password
                                </label>
                                <input type="password" 
                                       class="form-control form-control-lg" 
                                       name="password" 
                                       placeholder="Masukkan password"
                                       required>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Role -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-shield text-primary"></i> Role
                                </label>
                                <select name="role" class="form-select form-select-lg">
                                    <option value="murid" {{ old('role') == 'murid' ? 'selected' : '' }}>Murid</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                @error('role')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Form Actions -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-save"></i> Simpan User
                                </button>
                                <a href="/admin/users" class="btn btn-outline-secondary btn-lg px-4">
                                    <i class="bi bi-x-circle"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>