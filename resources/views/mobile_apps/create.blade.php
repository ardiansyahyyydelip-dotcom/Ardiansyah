<h1>HALO INI TES BROWSER</h1>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Aplikasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<div class="container mt-5">
    <div class="card bg-secondary text-white p-4 shadow">
        <h3 class="mb-4">Tambah Aplikasi</h3>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mobile-apps.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Aplikasi</label>
                <input type="text" name="nama_aplikasi" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Developer</label>
                <input type="text" name="developer" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Versi</label>
                <input type="text" name="versi" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label text-warning fw-bold">Deskripsi (WAJIB MUNCUL DI LAYAR)</label>
                <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Gambar (Maksimal 2MB)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Data</button>
        </form>
    </div>
</div>
</body>
</html>