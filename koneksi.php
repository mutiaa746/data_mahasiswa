<?php
// koneksi.php
// File ini bertanggung jawab untuk membuat koneksi ke database MySQL
// Gunakan konfigurasi default XAMPP (user: root, password: '') kecuali sudah diubah

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'data_mahasiswa';

// Membuat instance mysqli untuk digunakan di file lain
$mysqli = new mysqli($host, $user, $pass, $db);

// Jika koneksi gagal, hentikan eksekusi dan tampilkan pesan singkat
if ($mysqli->connect_errno) {
    // connect_error = pesan error MySQL; die() menghentikan skrip
    die('Gagal koneksi MySQL: ' . $mysqli->connect_error);
}

// Fungsi helper sederhana: e($str)
// - Tujuan: mengamankan output/masukan dari XSS dengan htmlspecialchars
// - Trim digunakan untuk menghapus spasi di depan/akhir
// - ENT_QUOTES memastikan tanda kutip tunggal/dobel di-escape
// Contoh penggunaan: echo e($row['nama']);
function e($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}
