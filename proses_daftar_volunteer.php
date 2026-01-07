<?php
session_start();
include 'koneksi.php';

// 1. Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

// 2. Ambil ID kegiatan dari URL
$kegiatan_id = $_GET['id'];

// 3. Ambil data user dari database
$user_id = $_SESSION['user_id'];

$user = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$data = mysqli_fetch_assoc($user);

// 4. Simpan ke tabel pendaftaran
mysqli_query($conn, "INSERT INTO pendaftaran
(kegiatan_id, nik, nama, telepon, umur, email)
VALUES
(
 '$kegiatan_id',
 '{$data['nik']}',
 '{$data['nama']}',
 '{$data['telepon']}',
 '{$data['umur']}',
 '{$data['email']}'
)");

echo "<script>
alert('Berhasil mendaftar sebagai volunteer!');
window.location='index.php';
</script>";
