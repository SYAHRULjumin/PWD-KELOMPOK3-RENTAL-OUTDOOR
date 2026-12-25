<?php
$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "Kasir";
?>
<nav>
    <strong>Rental Outdoor</strong> |
    <a href="index.php">Dashboard</a> |
    <a href="alat.php">Data Alat</a> |
    <a href="transaksi.php">Kasir</a> |
    <a href="riwayat.php">Riwayat</a> |
    <span>Halo, <?php echo htmlspecialchars($nama_user); ?></span> |
    <form class="inline" action="logout.php" method="post" style="display: inline;"
          onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>
</nav>
<hr>