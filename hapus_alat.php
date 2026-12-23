<?php
require_once ('koneksi.php');
require_once ('auth.php');

$id_alat = $_POST['id_alat'];

$query = "DELETE FROM alat WHERE id_alat = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_alat);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: alat.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}
?>