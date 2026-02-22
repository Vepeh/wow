<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin - Edit Transaksi</title>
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
        <!-- Header with back button -->
        <div class="mb-4">
            <a href="/admin/transactions" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Transaksi
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <!-- Form Card -->
                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark py-3">
                        <h4 class="card-title mb-0">
                            <i class="bi bi-pencil-square"></i> Edit Transaksi #{{ $transaction->id }}
                        </h4>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="/admin/transactions/{{ $transaction->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- User Selection -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-person text-primary"></i> User / Anggota
                                    </label>
                                    <select name="user_id" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih User --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ ($transaction->user_id == $user->id) ? 'selected' : '' }}>
                                                {{ $user->nama_anggota }} ({{ $user->nis }}) - {{ $user->kelas }} {{ $user->jurusan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Book Selection -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-book text-primary"></i> Buku
                                    </label>
                                    <select name="book_id" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih Buku --</option>
                                        @foreach($books as $book)
                                            <option value="{{ $book->id }}"
                                                {{ ($transaction->book_id == $book->id) ? 'selected' : '' }}
                                                {{ ($book->activeTransaction && $transaction->book_id != $book->id) ? 'disabled' : '' }}>
                                                {{ $book->judul_buku }}
                                                @if($book->activeTransaction && $transaction->book_id != $book->id)
                                                    (Sedang Dipinjam)
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('book_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <!-- Tanggal Pinjam -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-calendar-plus text-primary"></i> Tanggal Pinjam
                                    </label>
                                    <input type="date" 
                                           name="tanggal_dipinjam" 
                                           class="form-control form-control-lg"
                                           value="{{ $transaction->tanggal_dipinjam->format('Y-m-d') }}"
                                           required>
                                    @error('tanggal_dipinjam')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Tanggal Kembali -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-calendar-check text-primary"></i> Tanggal Kembali
                                    </label>
                                    <input type="date" 
                                           name="tanggal_dikembalikan" 
                                           class="form-control form-control-lg"
                                           value="{{ $transaction->tanggal_dikembalikan ? $transaction->tanggal_dikembalikan->format('Y-m-d') : '' }}">
                                    <div class="form-text">Kosongkan jika belum dikembalikan</div>
                                    @error('tanggal_dikembalikan')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-flag text-primary"></i> Status
                                </label>
                                <select name="status" class="form-select form-select-lg">
                                    <option value="dipinjam" {{ $transaction->status == 'dipinjam' ? 'selected' : '' }}>
                                        Dipinjam
                                    </option>
                                    <option value="dikembalikan" {{ $transaction->status == 'dikembalikan' ? 'selected' : '' }}>
                                        Dikembalikan
                                    </option>
                                </select>
                                @error('status')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Transaction Info -->
                            <div class="alert alert-info d-flex align-items-center mb-4">
                                <i class="bi bi-info-circle-fill fs-4 me-2"></i>
                                <div>
                                    <strong>Informasi Transaksi:</strong><br>
                                    Dibuat pada: {{ $transaction->created_at->format('d-m-Y H:i') }}
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-warning btn-lg px-5">
                                    <i class="bi bi-save"></i> Update Transaksi
                                </button>
                                <a href="/admin/transactions" class="btn btn-outline-secondary btn-lg px-4">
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