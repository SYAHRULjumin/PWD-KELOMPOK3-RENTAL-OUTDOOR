
<?php
require_once ('koneksi.php');
require_once ('auth.php');

$id = $_GET['id'];

$query = "SELECT * FROM alat WHERE id_alat = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat</title>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <h2>Edit Data Alat</h2>

    <form action="proses_edit_alat.php" method="POST" novalidate>

        <input type="hidden" name="id_alat" value="<?= $row['id_alat']; ?>">

        <label>Kode Alat</label><br>
        <input type="text" name="kode_alat" value="<?= htmlspecialchars($row['kode_alat']); ?>" required>
        <br><br>

        <label>Nama Alat</label><br>
        <input type="text" name="nama_alat" value="<?= htmlspecialchars($row['nama_alat']); ?>" required>
        <br><br>

        <label>Harga Sewa</label><br>
        <input type="number" name="harga_sewa" value="<?= $row['harga_sewa']; ?>" min="0" required>
        <br><br>

        <label>Stok</label><br>
        <input type="number" name="stok" value="<?= $row['stok']; ?>" min="0" required>
        <br><br>

        <button type="submit" name="update">Update</button>
        <a href="alat.php">Kembali</a>

    </form>
<script src="assets/validasi.js"></script>
</body>
</html>
