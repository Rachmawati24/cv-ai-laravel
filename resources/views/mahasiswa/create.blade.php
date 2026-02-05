<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #e3f2fd 0%, #fce4ec 100%); min-height: 100vh; padding: 40px 0; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .card-header { background: #1565c0; color: white; border-radius: 20px 20px 0 0 !important; }
        .btn-pink { background: #d81b60; color: white; border: none; }
        .btn-pink:hover { background: #ad1457; color: white; }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center py-3">
                        <h4 class="mb-0">Tambah Data Mahasiswa</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <form action="{{ route('mahasiswa.store') }}" method="POST">
                            @csrf <div class="mb-3">
                                <label class="form-label fw-bold text-primary">NIM</label>
                                <input type="text" name="nim" class="form-control" placeholder="Contoh: 121212" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">Kelas</label>
                                <input type="text" name="kelas" class="form-control" placeholder="Contoh: 4KA21" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary">Mata Kuliah</label>
                                <input type="text" name="matakuliah" class="form-control" placeholder="Contoh: Web Lanjut" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-pink btn-lg">Simpan Data</button>
                                <a href="{{ route('mahasiswa.index') }}" class="btn btn-light text-muted">Batal</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>