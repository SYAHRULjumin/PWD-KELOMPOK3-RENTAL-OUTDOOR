<?php
session_start();
require_once 'koneksi.php';
require_once 'auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental Outdoor</title>
</head>
<body>
    <h2>Dashboard Sistem Kasir Rental Outdoor</h2>
    <p>Selamat Datang, <?php echo htmlspecialchars ($_SESSION['nama_lengkap']); ?>!

    <ul>
        <li><a href="alat.php">Data Alat Outdoor</a></li>
        <li><a href="transaksi.php">Transaksi Sewa</a></li>
        <li><a href="riwayat.php">Riwayat Transaksi</a></li>
        <li><a href="logout.php">Logout</a></li> 
    </ul>           
</body>
</html>
