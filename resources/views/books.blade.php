<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">📚 Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/my-book">
                            <i class="bi bi-journal-bookmark-fill"></i> Manage Transactions
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3">
                        <i class="bi bi-person-circle"></i> Welcome, {{ auth()->user()->username }}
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
        <!-- Back to Home link -->
        <div class="mb-3">
            <a href="/home" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Back to Book List
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h2 class="h4 mb-0 text-primary">
                    <i class="bi bi-journal-bookmark-fill"></i> My Transaction History
                </h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="px-3">Judul Buku</th>
                                <th class="px-3">Tanggal Pinjam</th>
                                <th class="px-3">Tanggal Kembali</th>
                                <th class="px-3">Status</th>
                                <th class="px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td class="px-3 fw-bold">
                                    <i class="bi bi-book text-primary me-2"></i>
                                    {{ $trx->book->judul_buku }}
                                </td>

                                <td class="px-3">
                                    @if($trx->tanggal_dipinjam)
                                        <span class="badge bg-info">
                                            <i class="bi bi-calendar-check"></i>
                                            {{ \Carbon\Carbon::parse($trx->tanggal_dipinjam)->format('d-m-Y H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td class="px-3">
                                    @if($trx->tanggal_dikembalikan)
                                        <span class="badge bg-success">
                                            <i class="bi bi-calendar-check"></i>
                                            {{ \Carbon\Carbon::parse($trx->tanggal_dikembalikan)->format('d-m-Y H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td class="px-3">
                                    @if($trx->status == 'dipinjam')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock-history"></i> Dipinjam
                                        </span>
                                    @elseif($trx->status == 'dikembalikan')
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Dikembalikan
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($trx->status) }}</span>
                                    @endif
                                </td>

                                <td class="px-3">
                                    @if($trx->status == 'dipinjam')
                                        <form action="{{ url('/kembali/' . $trx->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-arrow-return-left"></i> Return Book
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted fst-italic">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">No transactions found</h5>
                                    <p class="text-muted mb-0">You haven't borrowed any books yet.</p>
                                    <a href="/" class="btn btn-primary mt-3">
                                        <i class="bi bi-book"></i> Browse Books
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>