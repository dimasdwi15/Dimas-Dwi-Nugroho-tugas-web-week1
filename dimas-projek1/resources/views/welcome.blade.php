<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | Dimas Dwi Nugroho</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
            color: #333;
        }

        header {
            background-color: #1e293b;
            color: #fff;
            padding: 40px 20px;
            text-align: center;
        }

        section {
            padding: 40px 20px;
            max-width: 900px;
            margin: auto;
        }

        h2 {
            color: #1e293b;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 5px;
        }

        .card {
            background: #fff;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        footer {
            background-color: #1e293b;
            color: #fff;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Dimas Dwi Nugroho</h1>
        <p>Mahasiswa Teknik Informatika</p>
        <p>NIM E41242289 | Golongan F</p>
    </header>

    <!-- Tentang Saya -->
    <section>
        <h2>Tentang Saya</h2>
        <div class="card">
            <p>
                Saya adalah mahasiswa Jurusan Teknologi Informasi, Program Studi Teknik Informatika.
                Saya memiliki minat dalam pengembangan aplikasi, pemrograman web, dan teknologi digital.
                Website ini dibuat sebagai portofolio sederhana untuk menampilkan profil dan kemampuan saya.
            </p>
        </div>
    </section>

    <!-- Pendidikan -->
    <section>
        <h2>Pendidikan</h2>
        <div class="card">
            <ul>
                <li>Jurusan : Teknologi Informasi</li>
                <li>Program Studi : Teknik Informatika</li>
                <li>Golongan : F</li>
            </ul>
        </div>
    </section>

    <!-- Keahlian -->
    <section>
        <h2>Keahlian</h2>
        <div class="card">
            <ul>
                <li>HTML & CSS</li>
                <li>PHP Dasar</li>
                <li>Laravel Dasar</li>
                <li>MySQL</li>
            </ul>
        </div>
    </section>

    <!-- Kontak -->
    <section>
        <h2>Kontak</h2>
        <div class="card">
            <p>Email : dimas@email.com</p>
            <p>Instagram : @dimasdn</p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© {{ date('Y') }} Dimas Dwi Nugroho</p>
    </footer>

</body>
</html>
