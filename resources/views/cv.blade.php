<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Pribadi - Rachmawati Sya'adah</title>
    <style>
        /* 1. Pengaturan Dasar & Warna Background Soft Blue-Pink */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #444;
            background: linear-gradient(135deg, #fce4ec 0%, #e3f2fd 100%); 
            margin: 0;
            padding: 40px 20px;
        }

        /* 2. Container Utama */
        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* 3. Header & Foto Profil */
        header {
            text-align: center;
            border-bottom: 3px solid #f06292; /* Garis pink */
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #64b5f6; /* Border biru */
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }

        header h1 {
            margin: 0;
            color: #1565c0; /* Biru gelap */
            font-size: 2.2rem;
        }

        header p {
            margin: 5px 0 0;
            color: #f06292; /* Pink */
            font-weight: bold;
            font-size: 1.1rem;
        }

        /* 4. Pengaturan Judul Section (h2) */
        h2 {
            display: flex;
            align-items: center;
            color: #1976d2;
            border-left: 5px solid #f06292;
            padding-left: 15px;
            margin: 30px 0 15px 0;
            font-size: 1.4rem;
        }

        /* 5. List & Detail */
        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
        }

        li::before {
            content: "✦";
            position: absolute;
            left: 0;
            color: #f06292;
        }

        /* 6. Skill Tags */
        .skills span {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 5px 15px;
            border-radius: 20px;
            margin: 5px 5px 5px 0;
            font-size: 0.9rem;
            border: 1px solid #bbdefb;
        }

        .contact-info {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            border: 1px dashed #64b5f6;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <img src="{{ asset('img/foto.jpg') }}" alt="Foto Profil" class="profile-img">
        <h1>Rachmawati Sya'adah</h1>
        <p>Mahasiswa Sistem Informasi</p>
    </header>

    <main>
        <section>
            <h2>Tentang Saya</h2>
            <p>Saya adalah mahasiswa Sistem Informasi yang memiliki ketertarikan pada pengembangan website, pengolahan data, dan teknologi informasi. Memiliki semangat belajar tinggi dan mampu bekerja secara tim maupun individu.</p>
        </section>

        <section>
            <h2>Pendidikan</h2>
            <ul>
                <li><strong>S1 Sistem Informasi</strong> - STMIK IKMI Cirebon (2024 - Sekarang)</li>
            </ul>
        </section>

        <section>
            <h2>Keahlian</h2>
            <div class="skills">
                <span>Laravel Dasar</span>
                <span>HTML & CSS</span>
                <span>PHP</span>
                <span>Analisis Data</span>
            </div>
        </section>

        <section>
            <h2>Kontak</h2>
            <div class="contact-info">
                <p><strong>Email:</strong> rachmawatisyaadah31@email.com</p>
                <p><strong>Telepon:</strong> 0895405648050</p>
                <p><strong>Alamat:</strong> Jl. Ir. H. Juanda, Kab. Cirebon, Jawa Barat</p>
            </div>
        </section>
    </main>
</div>

</body>
</html>