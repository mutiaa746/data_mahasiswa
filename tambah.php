<?php
require 'koneksi.php';

// Form handling untuk menambah data mahasiswa
// Alur:
// - Jika method POST, ambil data dari form, lakukan validasi sederhana.
// - Jika valid, gunakan prepared statement (mysqli->prepare) untuk meng-insert.
// - Setelah berhasil menyimpan, redirect kembali ke daftar (index.php).
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan escape sementara input dari POST menggunakan helper e().
    // e() membantu menjaga agar output aman dari XSS saat ditampilkan kembali.
    $nama = e($_POST['nama'] ?? '');
    $nim  = e($_POST['nim'] ?? '');
    $prodi= e($_POST['prodi'] ?? '');

    // Validasi sederhana: cek field tidak kosong
    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if ($nim === '') $errors[] = 'NIM wajib diisi.';
    if ($prodi === '') $errors[] = 'Prodi wajib diisi.';

    if (!$errors) {
        // Prepared statement mencegah SQL injection dan lebih aman
        $stmt = $mysqli->prepare("INSERT INTO mahasiswa (nama,nim,prodi) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $nama, $nim, $prodi);
        if ($stmt->execute()) {
            // Redirect setelah POST (Post/Redirect/Get pattern)
            header('Location: index.php');
            exit;
        } else {
            // Jika gagal, tambahkan pesan error ke array untuk ditampilkan
            $errors[] = 'Gagal menyimpan data: ' . $stmt->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header style="background: var(--primary); color: #fff; padding: 20px 0; text-align: center;">
        <h1>CRUD Data Mahasiswa</h1>
        <nav>
            <a href="landing.php" style="color: #fff; margin: 0 10px;">Home</a>
            <a href="index.php?list=1" style="color: #fff; margin: 0 10px;">Daftar Mahasiswa</a>
        </nav>
    </header>
    <div class="container">
        <h1>Tambah Mahasiswa</h1>
        <div class="back-link"><a class="button back" href="index.php?list=1">← Kembali ke Daftar</a></div>

        <?php if ($errors): ?>
            <div class="error">
                <ul>
                    <?php foreach($errors as $err): ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?php echo e($_POST['nama'] ?? ''); ?>" required>

            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="<?php echo e($_POST['nim'] ?? ''); ?>" required>

            <label for="prodi">Prodi</label>
            <input type="text" id="prodi" name="prodi" value="<?php echo e($_POST['prodi'] ?? ''); ?>" required>

            <button type="submit">Simpan</button>
        </form>
    </div>
    <footer style="text-align: center; padding: 20px; background: #f8fafc; margin-top: 40px;">
        <p>&copy; 2026 CRUD Data Mahasiswa</p>
    </footer>
</body>
</html>