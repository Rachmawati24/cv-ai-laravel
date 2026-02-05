<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul 1 - Laravel 12</title>
    <style>
        /* Latar belakang dengan gradasi lembut */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fce4ec 0%, #e3f2fd 100%); 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Kotak utama (Card) */
        .card {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            border: 2px solid #fff;
        }

        /* Judul Selamat Datang */
        h1 {
            color: #1565c0; /* Biru gelap agar kontras */
            font-size: 2rem;
            margin-bottom: 15px;
        }

        /* Teks Nama Mahasiswa */
        .nama-mahasiswa {
            color: #d81b60; /* Pink gelap yang cantik */
            font-weight: 800;
            display: block;
            margin-top: 5px;
            font-size: 2.2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
        }

        /* Detail Mata Kuliah */
        .info-box {
            margin: 25px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 5px solid #64b5f6; /* Aksen biru di samping */
        }

        .info-box p {
            margin: 5px 0;
            color: #444;
            font-size: 1.1rem;
        }

        .highlight-mk {
            color: #1976d2; /* Biru terang */
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Footer teks miring */
        .footer-note {
            color: #888;
            font-size: 0.9rem;
            font-style: italic;
            margin-top: 20px;
        }

        /* Animasi masuk */
        .card {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Selamat Datang,</h1>
        <span class="nama-mahasiswa">Rachmawati Sya'adah</span>
        
        <div class="info-box">
            <p>Mata Kuliah:</p>
            <p class="highlight-mk">Pemrograman Web Lanjut</p>
        </div>

        <p class="footer-note">
            Ini adalah halaman pertama saya di Laravel 12 dengan bantuan AI.
        </p>
    </div>

</body>
</html>