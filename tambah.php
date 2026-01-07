<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kegiatan | Volunteer Hub</title>

    <style>
        body {
            margin: 0;
    font-family: Arial, sans-serif;

    background-image: url("WhatsApp Image 2026-01-06 at 20.19.39.jpeg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
        }

        /* NAVBAR */
        nav {
            background-color: #2c3e50;
            padding: 15px 40px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        /* CONTAINER */
        .container {
            display: flex;
            justify-content: center;
            margin: 60px 0;
        }

        .box {
            background: white;
            width: 650px;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        input[type="file"] {
            padding: 6px;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        .info {
            text-align: center;
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .box {
                width: 90%;
            }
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
    <div class="box">
        <h2>Tambah Kegiatan Volunteer</h2>
        <p class="info">
            Lengkapi data kegiatan volunteer yang akan kamu selenggarakan.
        </p>

        <form action="proses_tambah.php" method="post" enctype="multipart/form-data">

            <label>Nama Kegiatan Volunteer</label>
            <input type="text" name="nama_kegiatan" placeholder="Contoh: Volunteer Pendidikan Anak" required>

            <label>Organisasi Penyelenggara</label>
            <input type="text" name="organisasi" placeholder="Nama organisasi / komunitas" required>

            <label>Alamat Kegiatan</label>
            <textarea name="alamat" placeholder="Alamat lengkap kegiatan dilakukan" required></textarea>

            <label>Jam Pelaksanaan</label>
            <input type="time" name="jam" required>

            <label>Deskripsi Kegiatan</label>
            <textarea name="deskripsi" placeholder="Jelaskan singkat tentang kegiatan volunteer" required></textarea>

            <label>Foto Kegiatan</label>
           <input type="file" name="foto" required>

            <button type="submit">Simpan Kegiatan</button>
        </form>
    </div>
</div>

</body>
</html>
