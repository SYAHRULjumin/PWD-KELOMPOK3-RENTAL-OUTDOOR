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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Sewa - Rental Outdoor</title>
</head>
<body>
    <?php require_once "navbar.php"; ?>

    <main>
        <h1>Form Transaksi Sewa</h1>

        <?php if ($pesan_db !== "") { ?>
            <p>Gagal memuat daftar alat: <?php echo htmlspecialchars($pesan_db); ?></p>
        <?php } ?>

        <form action="proses_transaksi.php" method="post">
            <section>
                <h2>Data Penyewa</h2>

                <p>
                    <label for="nama_penyewa">Nama Penyewa</label><br>
                    <input type="text" id="nama_penyewa" name="nama_penyewa" required>
                </p>

                <p>
                    <label for="no_hp">No. HP</label><br>
                    <input type="tel" id="no_hp" name="no_hp" required>
                </p>

                <p>
                    <label for="tanggal_sewa">Tanggal Sewa</label><br>
                    <input type="date" id="tanggal_sewa" name="tanggal_sewa" required>
                </p>

                <p>
                    <label for="lama_sewa">Lama Sewa (Hari)</label><br>
                    <input type="number" id="lama_sewa" name="lama_sewa" min="1" value="1" required>
                </p>
            </section>

            <section>
                <h2>Daftar Alat yang Disewa</h2>

                <?php if (empty($daftar_alat)) { ?>
                    <p>Belum ada alat yang stoknya tersedia.</p>
                <?php } else { ?>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pilih Alat</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 1; $i <= 3; $i++) { ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <label for="alat_<?php echo $i; ?>">Alat <?php echo $i; ?></label>
                                        <select id="alat_<?php echo $i; ?>" name="id_alat[]">
                                            <option value="">-- Pilih Alat --</option>
                                            <?php foreach ($daftar_alat as $alat) { ?>
                                                <option value="<?php echo (int) $alat["id_alat"]; ?>">
                                                    <?php
                                                    echo htmlspecialchars($alat["kode_alat"] . " - " . $alat["nama_alat"]);
                                                    echo " (Rp " . (int) $alat["harga_sewa"] . "/hari, Stok: " . (int) $alat["stok"] . ")";
                                                    ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td>
                                        <label for="jumlah_<?php echo $i; ?>">Jumlah <?php echo $i; ?></label>
                                        <input type="number" id="jumlah_<?php echo $i; ?>" name="jumlah[]" min="0" value="0">
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <p>
                        <button type="submit">Simpan Transaksi</button>
                        <a href="riwayat.php">Batal</a>
                    </p>
                <?php } ?>
            </section>
        </form>
    </main>
</body>
</html> 