<?php
require 'koneksi.php';

// Halaman edit: mengambil id dari query string, lalu mengambil data yang ada
// Alur:
// - jika id tidak valid atau data tidak ditemukan, redirect ke daftar
// - jika request POST, lakukan validasi dan update record menggunakan prepared statement
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Ambil data mahasiswa berdasarkan id untuk mengisi form
$stmt = $mysqli->prepare("SELECT id,nama,nim,prodi FROM mahasiswa WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    // jika record tidak ditemukan, kembali ke daftar
    header('Location: index.php');
    exit;
}
$row = $res->fetch_assoc();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input dari form dan escape untuk keperluan tampilan kembali
    $nama = e($_POST['nama'] ?? '');
    $nim  = e($_POST['nim'] ?? '');
    $prodi= e($_POST['prodi'] ?? '');

    // Validasi sederhana
    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if ($nim === '') $errors[] = 'NIM wajib diisi.';
    if ($prodi === '') $errors[] = 'Prodi wajib diisi.';

    if (!$errors) {
        // Update menggunakan prepared statement untuk mencegah SQL injection
        $u = $mysqli->prepare("UPDATE mahasiswa SET nama=?,nim=?,prodi=? WHERE id=?");
        $u->bind_param('sssi', $nama, $nim, $prodi, $id);
        if ($u->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal update: ' . $u->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Mahasiswa</title>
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
        <h1>Edit Mahasiswa</h1>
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
            <input type="text" id="nama" name="nama" value="<?php echo e($_POST['nama'] ?? $row['nama']); ?>" required>

            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="<?php echo e($_POST['nim'] ?? $row['nim']); ?>" required>

            <label for="prodi">Prodi</label>
            <input type="text" id="prodi" name="prodi" value="<?php echo e($_POST['prodi'] ?? $row['prodi']); ?>" required>

            <button type="submit">Update</button>
        </form>
    </div>
    <footer style="text-align: center; padding: 20px; background: #f8fafc; margin-top: 40px;">
        <p>&copy; 2026 CRUD Data Mahasiswa</p>
    </footer>
</body>
</html>