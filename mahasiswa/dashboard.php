<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id'];

// Hitung statistik
$total = mysqli_num_rows(mysqli_query($conn, "SELECT id_laporan FROM laporan WHERE id_user=$id_user"));
$menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT id_laporan FROM laporan WHERE id_user=$id_user AND status='Menunggu'"));
$diproses = mysqli_num_rows(mysqli_query($conn, "SELECT id_laporan FROM laporan WHERE id_user=$id_user AND status='Diproses'"));
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT id_laporan FROM laporan WHERE id_user=$id_user AND status='Selesai'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mahasiswa</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; background-color: #f5f5f5; }
        .header { background-color: #4CAF50; color: white; padding: 20px; }
        .header h2 { margin: 0; }
        .container { max-width: 1000px; margin: 20px auto; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .stat-box { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 36px; font-weight: bold; color: #4CAF50; }
        .stat-label { color: #666; margin-top: 5px; }
        .menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .menu-item { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .menu-item a { display: block; padding: 15px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 3px; font-weight: bold; }
        .menu-item a:hover { background-color: #45a049; }
        .logout { text-align: center; margin-top: 30px; }
        .logout a { color: #d9534f; text-decoration: none; }
        .logout a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="header">
    <h2>Dashboard Mahasiswa</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></p>
</div>

<div class="container">
    <h3>Statistik Laporan Anda</h3>
    <div class="stats">
        <div class="stat-box">
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-label">Total Laporan</div>
        </div>
        <div class="stat-box">
            <div class="stat-number" style="color: #ff9800;"><?= $menunggu ?></div>
            <div class="stat-label">Menunggu</div>
        </div>
        <div class="stat-box">
            <div class="stat-number" style="color: #2196F3;"><?= $diproses ?></div>
            <div class="stat-label">Diproses</div>
        </div>
        <div class="stat-box">
            <div class="stat-number" style="color: #4CAF50;"><?= $selesai ?></div>
            <div class="stat-label">Selesai</div>
        </div>
    </div>

    <h3>Menu</h3>
    <div class="menu">
        <div class="menu-item">
            <a href="tambah_laporan.php">➕ Buat Laporan Baru</a>
        </div>
        <div class="menu-item">
            <a href="riwayat_laporan.php">📋 Lihat Riwayat Laporan</a>
        </div>
    </div>

    <div class="logout">
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

</body>
</html>
