<?php
require 'koneksi.php';
?>
<!doctype html>
<html lang="id">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Selamat Datang - CRUD Data Mahasiswa</title>
        <link rel="stylesheet" href="../assets/style.css">
        <style>/* small inline fallback font-smoothing */
            body{ -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale }
        </style>
</head>
<body>
        <div class="container">
            <header class="header">
            <div class="brand">
                <div class="logo" aria-hidden="true">DM</div>
                <div>
                    <div style="font-weight:800;font-size:18px">CRUD Data Mahasiswa</div>
                    <div style="font-size:13px;color:var(--muted)">Sistem sederhana untuk manajemen data mahasiswa</div>
                </div>
            </div>
                    <nav class="nav" aria-label="Main navigation">
                        <!-- Link ke daftar lengkap (index.php?list=1) dan halaman tambah -->
                        <a href="index.php?list=1">Daftar</a>
                        <a href="tambah.php">Tambah</a>
                    </nav>
        </header>

        <main class="hero" role="main">
            <div class="content">
                <h1>Kelola Data Mahasiswa dengan Mudah</h1>
                <p>Tambahkan, edit, dan hapus data mahasiswa. Dibangun untuk latihan CRUD menggunakan PHP &amp; MySQL di XAMPP.</p>

                <div class="buttons">
                    <a class="button add" href="index.php?list=1">Lihat Daftar Mahasiswa</a>
                    <a class="button back" href="tambah.php">Tambah Mahasiswa</a>
                </div>

        
            </div>

                    <aside>
                        <div class="card quick-list">
                            <strong>Preview 5 Mahasiswa Terakhir</strong>
                            <table>
                                <thead>
                                    <tr><th>No</th><th>Nama</th><th>NIM</th></tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Query untuk mengambil 5 data terakhir untuk preview di landing page.
                                    // LIMIT 5 agar tidak memuat seluruh tabel dan tetap cepat.
                                    $q = $mysqli->query("SELECT nama,nim FROM mahasiswa ORDER BY id DESC LIMIT 5");
                                    if ($q && $q->num_rows) {
                                        $i=1;
                                        while($r = $q->fetch_assoc()){
                                            // Gunakan helper e() untuk menghindari XSS saat menampilkan data
                                            echo '<tr><td>'.($i++).'</td><td>'.e($r['nama']).'</td><td>'.e($r['nim']).'</td></tr>';
                                        }
                                    } else {
                                        // Jika belum ada data, tampilkan pesan informatif
                                        echo '<tr><td colspan="3">Belum ada data.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </aside>
        </main>

        <footer class="footer">
            <p>&copy; 2026 CRUD Data Mahasiswa. Dibuat dengan PHP & MySQL.</p>
        </footer>
    </div>
</body>
</html>
