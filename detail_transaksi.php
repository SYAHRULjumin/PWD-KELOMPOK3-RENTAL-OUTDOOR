<?php
require_once "auth.php";
require_once "koneksi.php";

$id = trim($_GET["id"] ?? "");

if (!ctype_digit($id)) {
    die("ID transaksi tidak valid.");
}

$id_transaksi = (int) $id;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = ?");
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$transaksi = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$transaksi) {
    die("Data transaksi tidak ditemukan.");
}

$sql_detail = "SELECT d.jumlah, d.subtotal, a.kode_alat, a.nama_alat, a.harga_sewa
               FROM detail_transaksi d
               JOIN alat a ON d.id_alat = a.id_alat
               WHERE d.id_transaksi = ?";
$stmt_detail = mysqli_prepare($koneksi, $sql_detail);
mysqli_stmt_bind_param($stmt_detail, "i", $id_transaksi);
mysqli_stmt_execute($stmt_detail);
$hasil_detail = mysqli_stmt_get_result($stmt_detail);
$items = [];
while ($row = mysqli_fetch_assoc($hasil_detail)) {
    $items[] = $row;
}
mysqli_stmt_close($stmt_detail);
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <h2>Detail Transaksi</h2>

    <p>
        No. Transaksi: <?php echo (int) $transaksi["id_transaksi"]; ?><br>
        Nama Penyewa: <?php echo htmlspecialchars($transaksi["nama_penyewa"]); ?><br>
        No. HP: <?php echo htmlspecialchars($transaksi["no_hp"]); ?><br>
        Tanggal Sewa: <?php echo htmlspecialchars($transaksi["tanggal_sewa"]); ?><br>
        Lama Sewa: <?php echo (int) $transaksi["lama_sewa"]; ?> hari<br>
        Total Bayar: <strong>Rp <?php echo (int) $transaksi["total_bayar"]; ?></strong>
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Alat</th>
            <th>Nama Alat</th>
            <th>Harga / Hari</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        <?php $no = 1; ?>
        <?php foreach ($items as $item) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($item["kode_alat"]); ?></td>
                <td><?php echo htmlspecialchars($item["nama_alat"]); ?></td>
                <td>Rp <?php echo (int) $item["harga_sewa"]; ?></td>
                <td><?php echo (int) $item["jumlah"]; ?></td>
                <td>Rp <?php echo (int) $item["subtotal"]; ?></td>
            </tr>
        <?php } ?>
    </table>

    <p>
        <a href="cetak_struk.php?id=<?php echo (int) $transaksi["id_transaksi"]; ?>">Cetak Struk</a>
        <a href="riwayat.php">Kembali ke Riwayat</a>
    </p>
</body>
</html>