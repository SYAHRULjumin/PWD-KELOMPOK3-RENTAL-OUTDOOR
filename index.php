<?php
session_start();
require_once 'koneksi.php';
require_once 'auth.php';

$nama_lengkap = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Pengguna';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental Outdoor</title>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <h2>Dashboard Sistem Kasir Rental Outdoor</h2>
    <p>Selamat Datang, <?php echo htmlspecialchars($nama_lengkap); ?>!</p>
    <p>Role: <?php echo htmlspecialchars($role); ?></p>

    <ul>
        <li><a href="alat.php">Data Alat Outdoor</a></li>
        <li><a href="transaksi.php">Transaksi Sewa</a></li>
        <li><a href="riwayat.php">Riwayat Transaksi</a></li>
    </ul>
</body>
</html>