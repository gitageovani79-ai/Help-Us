<?php
session_start();
include 'koneksi.php';

$nik = $_POST['nik'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE nik='$nik'");
$data = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['nik'] = $data['nik'];
    $_SESSION['nama'] = $data['nama'];
    header("Location: index.php");
} else {
    echo "Login gagal";
}
?>
