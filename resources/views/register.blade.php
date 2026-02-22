<x-predash>
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white text-center py-3">
            <h4 class="mb-0">
                <i class="bi bi-person-plus"></i> Register
            </h4>
        </div>
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nis" class="form-label">NIS</label>
                    <input type="text" 
                           class="form-control" 
                           id="nis" 
                           name="nis" 
                           value="{{ old('nis') }}"
                           placeholder="Masukkan NIS"
                           required>
                </div>

                <div class="mb-3">
                    <label for="nama_anggota" class="form-label">Nama Lengkap</label>
                    <input type="text" 
                           class="form-control" 
                           id="nama_anggota" 
                           name="nama_anggota" 
                           value="{{ old('nama_anggota') }}"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <select name="kelas" class="form-control" id="kelas">
                            <option value="x_tel1">X TEL 1</option>
                            <option value="x_tel2">X TEL 2</option>
                            <option value="x_tel3">X TEL 3</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-control" id="jurusan">
                            <option value="rpl">RPL</option>
                            <option value="tkj">TKJ</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" 
                           class="form-control" 
                           id="username" 
                           name="username" 
                           value="{{ old('username') }}"
                           placeholder="Pilih username"
                           required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Buat password"
                           required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Ulangi password"
                           required>
                </div>

                <div class="mb-3 text-end">
                    <a href="/" class="text-decoration-none">Sudah punya akun? Login</a>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-person-plus"></i> Daftar
                </button>
            </form>
        </div>
    </div>
</div>
</x-predash>