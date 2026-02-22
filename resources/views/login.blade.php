<x-predash>
<div class="container mt-5" style="max-width: 400px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center py-3">
            <h4 class="mb-0">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </h4>
        </div>
        <div class="card-body p-4">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="/login" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="loginus" class="form-label">Username</label>
                    <input type="text" 
                           class="form-control" 
                           id="loginus" 
                           name="loginus" 
                           placeholder="Masukkan username"
                           required>
                </div>

                <div class="mb-3">
                    <label for="loginpw" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="loginpw" 
                           name="loginpw" 
                           placeholder="Masukkan password"
                           required>
                </div>

                <div class="mb-3 text-end">
                    <a href="/reg" class="text-decoration-none">Belum punya akun? Register</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </form>
        </div>
    </div>
</div>
</x-predash>