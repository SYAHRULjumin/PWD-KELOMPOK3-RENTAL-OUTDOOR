<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
// dipanggil di halaman khusus owner
function wajib_owner() {
    if ($_SESSION['role'] !== 'owner') {
        die('Akses ditolak, khusus owner. <a href="data.php">Kembali</a>');
    }
}
