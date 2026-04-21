<?php
require 'koneksi.php';

// Perilaku:
// - Default pengunjung diarahkan ke `landing.php` agar tampilan awal bersih.
// - Jika ingin menampilkan daftar mahasiswa, buka: index.php?list=1
//   (atau klik tombol "Lihat Daftar Mahasiswa" pada landing page)
if (!isset($_GET['list'])) {
    header('Location: landing.php');
    exit;
}

// Ambil semua data mahasiswa dari tabel `mahasiswa` untuk ditampilkan di tabel.
// ORDER BY id DESC => menampilkan data terbaru di paling atas.
$res = $mysqli->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>CRUD Data Mahasiswa</title>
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
        <h1>Data Mahasiswa</h1>
        <p><a class="button add" href="tambah.php">Tambah Mahasiswa</a></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && $res->num_rows): $no=1; ?>
                    <?php while($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo e($row['nama']); ?></td>
                            <td><?php echo e($row['nim']); ?></td>
                            <td><?php echo e($row['prodi']); ?></td>
                            <td>
                                <a class="button edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                                <a class="button danger" href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus data ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">Belum ada data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <footer style="text-align: center; padding: 20px; background: #f8fafc; margin-top: 40px;">
        <p>&copy; 2026 CRUD Data Mahasiswa</p>
    </footer>
</body>
</html>