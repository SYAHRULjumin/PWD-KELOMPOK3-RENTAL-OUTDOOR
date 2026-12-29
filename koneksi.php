<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = 'localhost';
$dbname = 'db_rental_outdoor';
$dbuser = 'root';
$dbpass = '';

$koneksi = mysqli_connect($host,$dbuser, $dbpass, $dbname);

if (!$koneksi) {
    die('Koneksi Tidak Terhubung: ' . htmlspecialchars(mysqli_connect_error()));
}