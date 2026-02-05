<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Tema Biru-Pink sesuai CV */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #fce4ec 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card-header {
            background: white;
            border-bottom: 3px solid #f06292; /* Garis Pink */
            padding: 20px;
        }
        h4 { color: #1565c0; font-weight: bold; } /* Judul Biru */
        
        .btn-tambah {
            background: #d81b60; /* Tombol Pink */
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            border: none;
        }
        .btn-tambah:hover { background: #ad1457; color: white; }

        .table-hover tbody tr:hover {
            background-color: #fce4ec; /* Hover baris jadi pink muda */
        }
        .badge-kelas {
            background-color: #e3f2fd;
            color: #1565c0;
            border: 1px solid #90caf9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Daftar Mahasiswa</h4>
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-tambah">
                    + Tambah Baru
                </a>
            </div>
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success m-3 rounded-4 border-0" style="background: #d4edda; color: #155724;">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8f9fa; color: #555;">
                            <tr>
                                <th class="ps-4">NIM</th>
                                <th>Nama Lengkap</th>
                                <th>Kelas</th>
                                <th>Mata Kuliah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mahasiswas as $m)
                            <tr>
                                <td class="ps-4 fw-bold text-secondary">{{ $m->nim }}</td>
                                <td style="color: #d81b60; font-weight: 600;">{{ $m->nama }}</td>
                                <td><span class="badge badge-kelas px-3 py-2 rounded-pill">{{ $m->kelas }}</span></td>
                                <td>{{ $m->matakuliah }}</td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit</a>
                                    <a href="#" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="80" class="mb-3 opacity-50">
                                    <br>Belum ada data mahasiswa.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>