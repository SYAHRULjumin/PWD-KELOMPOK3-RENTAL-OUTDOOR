<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_alat.php");
    exit;
}

require_once ('koneksi.php');
require_once ('auth.php');

$kode_alat = trim($_POST["kode_alat"] ?? "");
$nama_alat = trim($_POST["nama_alat"] ?? "");
$harga_sewa = $_POST["harga_sewa"] ?? "";
$stok = $_POST["stok"] ?? "";

$errors = array();

if (empty($kode_alat)) {
    $errors[] = "Kode alat tidak boleh kosong.";
}

if (empty($nama_alat)) {
    $errors[] = "Nama alat tidak boleh kosong.";
}

if ($harga_sewa === "" || !ctype_digit((string)$harga_sewa)) {
    $errors[] = "Harga sewa harus berupa angka.";
} elseif ((int)$harga_sewa < 0) {
    $errors[] = "Harga sewa tidak boleh negatif.";
}

if ($stok === "" || !ctype_digit((string)$stok)) {
    $errors[] = "Stok harus berupa angka.";
} elseif ((int)$stok < 0) {
    $errors[] = "Stok tidak boleh negatif.";
}

$berhasil = false;
$pesan_db = "";

if (empty($errors)) {

    $harga_sewa = (int)$harga_sewa;
    $stok = (int)$stok;

    $sql = "INSERT INTO alat (kode_alat, nama_alat, harga_sewa, stok) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt, "ssii", $kode_alat, $nama_alat, $harga_sewa, $stok
        );

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: tambah_alat.php?status=sukses");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Penyimpanan Data</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        .gagal {
            background: #fdecea;
            border-left: 5px solid #c0392b;
            padding: 10px;
        }
    </style>
</head>
<body>

    <?php if (!empty($errors)) { ?>

        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data belum dapat disimpan. Perbaiki kesalahan:</p>

        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>

    <?php } else { ?>

        <h1>Data Gagal Disimpan</h1>
        <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>

    <?php } ?>

    <p><a href="tambah_alat.php">Kembali dan perbaiki data</a></p>

</body>
</html>
