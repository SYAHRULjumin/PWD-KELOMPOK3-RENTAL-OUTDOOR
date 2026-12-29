# Sistem Kasir Rental Perlengkapan Outdoor

PHP + MySQL (database `db_rental_outdoor`).

## Anggota
Syahrul, Fasya, Pandu

## Cara menjalankan
1. Salin folder project ke `htdocs`, nyalakan web server dan MySQL.
2. Buat database `db_rental_outdoor`, lalu import `database/db_rental_outdoor.sql`.
3. Password di file SQL sudah di-hash, login tetap pakai akun di bawah.
4. Login lewat `login.php`.

## Akun contoh
- Owner: admin / admin123
- Kasir: kasir / kasir123

## Hak akses
- Owner: semua fitur, termasuk kelola data alat.
- Kasir: lihat alat, transaksi, riwayat.

## Validasi transaksi
Nama wajib diisi, nomor HP 10-13 angka, tanggal valid, lama sewa minimal 1 hari, jumlah tidak boleh melebihi stok.
