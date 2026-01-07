<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile | Volunteer Hub</title>

    <style>
        body {
    margin: 0;
    font-family: Arial, sans-serif;

    background-image: url("donor-darah.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    min-height: 100vh;
}


        nav {
            background-color: #144a62ff;
            padding: 15px 40px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        .container {
            display: flex;
            justify-content: center;
            margin-top: 80px;
        }

        .box {
            background: white;
            width: 420px;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-top: 0;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        .link {
            text-align: center;
            margin-top: 15px;
        }

        .link a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        .link a:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none;
        }
    </style>

    <script>
        function showRegister() {
            document.getElementById("loginForm").classList.add("hidden");
            document.getElementById("registerForm").classList.remove("hidden");
        }

        function showLogin() {
            document.getElementById("registerForm").classList.add("hidden");
            document.getElementById("loginForm").classList.remove("hidden");
        }
    </script>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php">BERANDA</a>
    <a href="tambah.php">TAMBAH KEGIATAN</a>
    <a href="profile.php">PROFILE</a>
</nav>

<?php if (!isset($_SESSION['nik'])) { ?>

<div class="container">

    <!-- LOGIN -->
    <div class="box" id="loginForm">
        <h2>Login</h2>
        <form action="proses_login.php" method="post">
            <input type="text" name="nik" placeholder="NIK" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <div class="link">
            Belum punya akun?
            <a href="#" onclick="showRegister()">Daftar di sini</a>
        </div>
    </div>

    <!-- REGISTER -->
    <div class="box hidden" id="registerForm">
        <h2>Daftar Akun</h2>
        <form action="proses_register.php" method="post">
            <input type="text" name="nik" placeholder="NIK" required>
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="telepon" placeholder="No Telepon" required>
            <input type="number" name="umur" placeholder="Umur" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Daftar</button>
        </form>

        <div class="link">
            Sudah punya akun?
            <a href="#" onclick="showLogin()">Login di sini</a>
        </div>
    </div>

</div>

<?php } else { ?>

<!-- SETELAH LOGIN -->
<div class="container">
    <div class="box">
        <h2>Profil Saya</h2>
        <p><b>NIK:</b> <?= $_SESSION['nik']; ?></p>
        <p><b>Nama:</b> <?= $_SESSION['nama']; ?></p>

        <a href="logout.php" style="display:block;text-align:center;margin-top:15px;">Logout</a>
    </div>
</div>

<?php } ?>

</body>
</html>
