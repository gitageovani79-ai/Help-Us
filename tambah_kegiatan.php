<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kegiatan</title>

    <style>
        body {
            margin: 0;
    font-family: Arial, sans-serif;

    background-image: url("WhatsApp Image 2026-01-06 at 20.19.39.jpeg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    min-height: 100vh;
        }

        nav {
            background:  #144a62ff;
            padding: 15px 40px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        .container {
            max-width: 700px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php">BERANDA</a>
    <a href="tambah.php">TAMBAH KEGIATAN</a>
    <a href="profile.php">PROFILE</a>
</nav>

<div class="container">
    <h2>Daftar Kegiatan Volunteer</h2>

    <form action="proses_tambah.php" method="post" enctype="multipart/form-data">
        <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan Volunteer" required>
        <input type="text" name="organisasi" placeholder="Organisasi Penyelenggara" required>
        <textarea name="alamat" placeholder="Alamat kegiatan dilakukan" required></textarea>
        <input type="time" name="jam" required>
        <textarea name="deskripsi" placeholder="Deskripsi singkat kegiatan" required></textarea>

        <label>Upload Foto Kegiatan</label>
        <input type="file" name="foto" required>

        <button type="submit">Simpan Kegiatan</button>
    </form>
</div>

</body>
</html>
