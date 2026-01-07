<?php
include 'koneksi.php';

$nik      = $_POST['nik'];
$nama     = $_POST['nama'];
$telepon  = $_POST['telepon'];
$umur     = $_POST['umur'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users VALUES (
    NULL,
    '$nik',
    '$nama',
    '$telepon',
    '$umur',
    '$email',
    '$password'
)";

if (mysqli_query($conn, $query)) {
    echo "Pendaftaran berhasil <br><a href='profile.php'>Login</a>";
} else {
    echo "Gagal daftar: " . mysqli_error($conn);
}
?>
