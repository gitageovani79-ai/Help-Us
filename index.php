<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda | Volunteer Hub</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #a7daf5ff;
        }

        /* NAVBAR */
        nav {
            background: #144a62ff;
            padding: 15px 40px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        /* HERO */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url("WhatsApp Image 2026-01-06 at 13.05.05.jpeg");
            background-size: cover;
            background-position: center;
            padding: 90px 40px;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 38px;
            margin: 0;
        }

        .hero p {
            font-size: 18px;
        }

        /* CONTENT */
        .container {
            padding: 40px;
        }

        .title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        /* GRID CARD */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-body {
            padding: 20px;
        }

        .card-body h3 {
            margin-top: 0;
            color: #2c3e50;
        }

        .info {
            font-size: 14px;
            color: #555;
        }

        .desc {
            margin-top: 10px;
            font-size: 14px;
        }

        /* BUTTON */
        .btn {
            display: block;
            margin-top: 15px;
            padding: 10px;
            text-align: center;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn:hover {
            background: #219150;
        }

        footer {
            margin-top: 50px;
            text-align: center;
            padding: 20px;
            background: #2c3e50;
            color: white;
        }
    </style>
</head>

<body>

<nav>
    <a href="index.php">BERANDA</a>
    <a href="tambah.php">TAMBAH KEGIATAN</a>
    <a href="profile.php">PROFILE</a>
</nav>

<div class="hero">
    <h1>Volunteer Hub</h1>
    <p>“Satu aksi kecilmu hari ini bisa menjadi harapan besar bagi mereka yang membutuhkan uluran tangan.”</p>
</div>

<div class="container">
    <h2 class="title">Daftar Kegiatan Volunteer</h2>

    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
            <div class="card">
                <img src="kegiatan/<?php echo $row['foto']; ?>" alt="Foto Kegiatan">

                <div class="card-body">
                    <h3><?php echo $row['nama_kegiatan']; ?></h3>

                    <div class="info">
                        🕒 <?php echo $row['jam']; ?><br>
                        📍 <?php echo $row['alamat']; ?>
                    </div>

                    <div class="desc">
                        <?php echo $row['deskripsi']; ?>
                    </div>

                    <a href="daftar_volunteer.php?id=<?php echo $row['id']; ?>" class="btn">
                        Daftar Volunteer
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<footer>
    © 2026 Volunteer Hub
</footer>

</body>
</html>
