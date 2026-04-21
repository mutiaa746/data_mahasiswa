<?php
require 'koneksi.php';

// Hapus record mahasiswa berdasarkan id yang diberikan melalui query string
// Catatan: untuk keamanan lebih lanjut sebaiknya ada konfirmasi di sisi client
// (sudah ada confirm() di index.php saat menekan tombol hapus).
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    // Prepared statement untuk menghapus record
    $d = $mysqli->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $d->bind_param('i', $id);
    $d->execute();
}

// Setelah hapus (atau jika id tidak valid), redirect kembali ke daftar
header('Location: index.php');
exit;
