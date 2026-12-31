<?php

$host = 'localhost';
$dbname = 'db_rental_outdoor';
$dbuser = 'root';
$dbpass = '';

$koneksi = mysqli_connect($host, $dbuser, $dbpass, $dbname);

if (!$koneksi) {yug/
    die("Koneksi database gagal: " . mysqli_connect_error());
}