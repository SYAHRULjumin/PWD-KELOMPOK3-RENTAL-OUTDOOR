<?php
require_once ('koneksi.php');
require_once ('auth.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: alat.php");
    exit;
}

$id_alat = (int) ($_POST["id_alat"] ?? 0);
$kode_alat = trim($_POST["kode_alat"] ?? "");
$nama_alat = trim($_POST["nama_alat"] ?? "");
$harga_sewa = (int) ($_POST["harga_sewa"] ?? 0);
$stok = (int) ($_POST["stok"] ?? 0);

$query = "UPDATE alat SET kode_alat = ?, nama_alat = ?, harga_sewa = ?, stok = ? WHERE id_alat = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param(
    $stmt, "ssiii", $kode_alat, $nama_alat, $harga_sewa, $stok, $id_alat
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: alat.php");
    exit;
} else {
    die("Gagal mengubah data: " . mysqli_stmt_error($stmt));
}
?>
