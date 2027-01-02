
<?php
require_once ('auth.php');

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"] {
            width: 320px;
            padding: 6px;
        }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses {
            background: #e6f4ea;
            border-left: 5px solid #2e7d32;
            padding: 10px;
            width: 320px;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <h1>Tambah Data Alat</h1>

    <a href="alat.php">
        <button>Melihat Data</button>
    </a>

    <?php if ($status === "sukses") { ?>
        <p class="sukses">Data alat berhasil disimpan.</p>
    <?php } ?>

    <form action="proses_tambah_alat.php" method="post" novalidate>

        <label for="kode_alat">Kode Alat</label>
        <input type="text" id="kode_alat" name="kode_alat" required>

        <label for="nama_alat">Nama Alat</label>
        <input type="text" id="nama_alat" name="nama_alat" required>

        <label for="harga_sewa">Harga Sewa</label>
        <input type="number" id="harga_sewa" name="harga_sewa" min="0" required>

        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok">

        <button type="submit">Simpan</button>

    </form>
<script src="assets/validasi.js"></script>
</body>
</html>
