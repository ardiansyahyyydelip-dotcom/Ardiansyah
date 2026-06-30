<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Aplikasi Mobile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        .card-custom {
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            border: none;
            overflow: hidden;
        }
        .card-header-custom {
            background: transparent;
            border-bottom: 2px dashed #e9ecef;
            padding: 2rem 2rem 1rem 2rem;
        }
        .form-control, .form-select {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
            border-color: #667eea;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); /* Warna gradient beda buat Edit (Orange/Kuning) */
            color: white;
            border-radius: 0.75rem;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(253, 160, 133, 0.4);
            color: white;
        }
        .btn-light-custom {
            background: #f8f9fa;
            border-radius: 0.75rem;
            border: 1px solid #dee2e6;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-light-custom:hover {
            background: #e2e6ea;
            transform: translateY(-3px);
        }
        .file-upload-wrapper {
            background: #f8f9fa;
            border: 2px dashed #cbd5e1;
            border-radius: 1rem;
            padding: 1rem;
            transition: all 0.3s;
        }
        .file-upload-wrapper:hover {
            border-color: #fda085;
            background: #fff5f2;
        }
        .current-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4 border-0" role="alert">
                        <strong><i class="bi bi-exclamation-octagon-fill me-2"></i>Waduh, ada yang kurang pas nih:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card card-custom">
                    <div class="card-header-custom text-center">
                        <div class="d-inline-block bg-warning bg-opacity-10 text-warning rounded-circle p-3 mb-3">
                            <i class="bi bi-pencil-square fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-0">Edit Data Aplikasi</h3>
                        <p class="text-muted mt-2">Perbarui informasi aplikasi <strong>{{ $app->nama_aplikasi }}</strong>.</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 pt-4">
                        <form action="{{ route('mobile-apps.update', $app->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-4">
                                <label class="fw-semibold mb-2 text-dark">Icon / Gambar Aplikasi Saat Ini</label>
                                <div class="file-upload-wrapper d-flex align-items-center gap-3">
                                    <img src="{{ asset('images/'.$app->gambar) }}" alt="Current Icon" class="current-image">
                                    <div class="w-100">
                                        <input type="file" name="gambar" class="form-control" style="background: transparent; border: none;">
                                        <small class="text-muted mt-1 d-block ms-3"><i>*Biarkan kosong jika tidak ingin mengganti gambar.</i></small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" name="nama_aplikasi" class="form-control" id="namaAplikasi" placeholder="Nama" value="{{ $app->nama_aplikasi }}" required>
                                        <label for="namaAplikasi"><i class="bi bi-app-indicator me-2 text-muted"></i>Nama Aplikasi</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" name="developer" class="form-control" id="developerName" placeholder="Developer" value="{{ $app->developer }}" required>
                                        <label for="developerName"><i class="bi bi-code-slash me-2 text-muted"></i>Developer</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="form-floating">
                                    <input type="text" name="versi" class="form-control" id="versiApp" placeholder="Versi" value="{{ $app->versi }}" required>
                                    <label for="versiApp"><i class="bi bi-tag me-2 text-muted"></i>Versi Rilis</label>
                                </div>
                            </div>

                            <div class="mb-5">
                                <div class="form-floating">
                                    <textarea name="deskripsi" class="form-control" id="descApp" placeholder="Deskripsi" style="height: 120px" required>{{ $app->deskripsi }}</textarea>
                                    <label for="descApp"><i class="bi bi-card-text me-2 text-muted"></i>Deskripsi Singkat</label>
                                </div>
                            </div>

                            <div class="d-flex gap-3 mt-2">
                                <a href="{{ route('mobile-apps.index') }}" class="btn btn-light-custom px-4 py-3 w-100 text-center text-decoration-none text-dark">
                                    <i class="bi bi-arrow-left me-2"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-gradient px-4 py-3 w-100">
                                    <i class="bi bi-save2 me-2"></i>Update Data
                                </button>
                            </div>
                            
                        </form>
                    </div>
                </div>
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>