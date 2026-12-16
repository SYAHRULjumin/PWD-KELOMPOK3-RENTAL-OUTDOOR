<?php
$nama_user = $_SESSION['nama_lengkap'] ?? $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Kasir';
?>
<nav>
    <strong>Rental Outdoor</strong> |
    <a href="index.php">Dashboard</a> |
    <a href="alat.php">Data Alat</a> |
    <a href="transaksi.php">Kasir</a> |
    <a href="riwayat.php">Riwayat</a> |
    <span>Halo, <?= htmlspecialchars($nama_user); ?></span> |
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
</nav>
<hr>