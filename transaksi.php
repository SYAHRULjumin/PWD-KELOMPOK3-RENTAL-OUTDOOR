<?php
require_once "auth.php";
require_once "koneksi.php";

$sql = "SELECT id_alat, kode_alat, nama_alat, harga_sewa, stok FROM alat WHERE stok > 0 ORDER BY nama_alat ASC"; 
$hasil = mysqli_query($koneksi, $sql);
$daftar_alat = [];
$pesan_db = "";
if ($hasil) {
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar_alat[] = $baris;
    }
    mysqli_free_result($hasil);
} else {
    $pesan_db = mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>