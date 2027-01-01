<?php
require_once 'auth.php';
require_once 'koneksi.php';
$hasil = mysqli_query($koneksi, "SELECT t.*, a.nama_alat, d.jumlah, u.username FROM transaksi t
    JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
    JOIN alat a ON a.id_alat = d.id_alat
    JOIN users u ON u.id_user = t.id_user
    ORDER BY t.id_transaksi DESC");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>Riwayat</title>
<link rel="stylesheet" href="style.css">
<h1>Riwayat Transaksi</h1>
<a href="index.php">Kembali</a>
<table>
    <tr><th>tanggal</th><th>penyewa</th><th>no hp</th><th>alat</th><th>jumlah</th><th>hari</th><th>total</th><th>kasir</th></tr>
    <?php while ($r = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <?php foreach (['tanggal_sewa','nama_penyewa','no_hp','nama_alat','jumlah','lama_sewa','total_bayar','username'] as $k) { ?>
        <td><?= htmlspecialchars($r[$k]) ?></td>
        <?php } ?>
    </tr>
    <?php } ?>
</table>