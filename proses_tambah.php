<?php
include 'koneksi.php';

$nama_kegiatan = $_POST['nama_kegiatan'];
$organisasi    = $_POST['organisasi'];
$alamat        = $_POST['alamat'];
$jam           = $_POST['jam'];
$deskripsi     = $_POST['deskripsi'];

/* PROSES FOTO */
$foto = time() ."_" . strtolower($_FILES['foto']['name']);
$tmp  = $_FILES['foto']['tmp_name'];

$folder = "uploads/";
move_uploaded_file($tmp, $folder.$foto);

/* SIMPAN KE DATABASE */
$query = "INSERT INTO kegiatan 
(nama_kegiatan, organisasi, alamat, jam, deskripsi, foto)
VALUES
('$nama_kegiatan','$organisasi','$alamat','$jam','$deskripsi','$foto')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Gagal menyimpan data";
}
?>
