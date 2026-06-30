<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Aplikasi Mobile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container">
    <h2 class="mb-4">Dashboard Mobile Apps</h2>

    @if(session('success'))
        <div class="alert alert-success fw-bold">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-secondary text-white shadow">
                <div class="card-header bg-primary text-white fw-bold">Tambah Aplikasi Baru</div>
                <div class="card-body">
                    <form action="{{ route('mobile-apps.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-light">Nama Aplikasi</label>
                            <input type="text" name="nama_aplikasi" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Developer</label>
                            <input type="text" name="developer" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Versi</label>
                            <input type="text" name="versi" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-warning">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Gambar Cover (Max 2MB)</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Data</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card bg-secondary text-white shadow">
                <div class="card-header bg-success text-white fw-bold">Daftar Aplikasi</div>
                <div class="card-body p-0">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama & Versi</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($apps as $app)
                            <tr>
                                <td>
                                    <img src="{{ asset('images/'.$app->gambar) }}" alt="img" width="80" class="rounded">
                                </td>
                                <td>
                                    <strong>{{ $app->nama_aplikasi }}</strong> <br>
                                    <small class="text-muted">v{{ $app->versi }} - by {{ $app->developer }}</small>
                                </td>
                                <td>{{ Str::limit($app->deskripsi, 50) }}</td>
                                <td>
                                    <form action="{{ route('mobile-apps.destroy', $app->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus bro?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">Belum ada data aplikasi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>