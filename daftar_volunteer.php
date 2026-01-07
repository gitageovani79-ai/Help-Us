<?php
$id_kegiatan = $_GET['id'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Daftar Volunteer</title>
<style>
body {
    font-family: Arial;
    background: #f2f6fa;
}
.box {
    width: 400px;
    margin: 80px auto;
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
input {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
}
button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #3498db;
    color: white;
    border: none;
}
</style>
</head>
<body>

<div class="box">
<h2>Form Pendaftaran Volunteer</h2>

<form action="proses_daftar_volunteer.php" method="post">
    <input type="hidden" name="id_kegiatan" value="<?= $id_kegiatan ?>">
    <input type="text" name="nik" placeholder="NIK" required>
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="text" name="telepon" placeholder="No Telepon" required>
    <input type="number" name="umur" placeholder="Umur" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Daftar</button>
</form>
</div>

</body>
</html>
