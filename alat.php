<?php
require_once ('koneksi.php');
require_once ('auth.php');

$hasil = mysqli_query($koneksi, "SELECT * FROM alat ORDER BY id_alat DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat</title>
</head>
<body>
    <h2>Selamat Datang <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></h2>
    <h1>Data Alat Rental Outdoor</h1>

    <a href="index.php">
        <button>Dashboard</button>
    </a>
    <a href="tambah_alat.php">
        <button>Tambah Alat</button>
    </a>

    <form action="logout.php" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>

    <br><br>

    <table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Alat</th>
            <th>Nama Alat</th>
            <th>Harga Sewa</th>
            <th>Stok</th>
            <th>Edit</th>
            <th>Hapus</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['kode_alat']); ?></td>
            <td><?= htmlspecialchars($row['nama_alat']); ?></td>
            <td>Rp <?= number_format($row['harga_sewa'], 0, ',', '.'); ?></td>
            <td><?= htmlspecialchars($row['stok']); ?></td>
            <td>
                <a href="edit_alat.php?id=<?= $row['id_alat']; ?>">Edit</a>
            </td>
            <td>
                <form action="hapus_alat.php" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    <input type="hidden" name="id_alat" value="<?= $row['id_alat']; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </tbody>
    </table>
</body>
</html>