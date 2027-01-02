const form = document.querySelector('form[action="proses_tambah_alat.php"], form[action="proses_edit_alat.php"]');

if (form) {

    const kodeAlat = form.querySelector('[name="kode_alat"]');
    const namaAlat = form.querySelector('[name="nama_alat"]');
    const hargaSewa = form.querySelector('[name="harga_sewa"]');
    const stok = form.querySelector('[name="stok"]');

    // buat ngecek apakah lagi di halaman edit
    const isEdit = form.getAttribute("action") === "proses_edit_alat.php";

    form.addEventListener("submit", function(event) {

        const kode = kodeAlat.value;
        const nama = namaAlat.value;
        const harga = Number(hargaSewa.value);
        const jumlahStok = Number(stok.value);

        if (kode === "") {
            event.preventDefault();
            alert("Kode alat harus diisi!");
        }

        else if (nama === "") {
            event.preventDefault();
            alert("Nama alat harus diisi!");
        }

        else if (hargaSewa.value === "" || harga <= 0) {
            event.preventDefault();
            alert("Harga sewa harus lebih dari 0!");
        }

        else if (stok.value === "" || (isEdit ? jumlahStok < 0 : jumlahStok <= 0)) {
            event.preventDefault();
            alert("Stok tidak boleh kosong atau kurang dari ketentuan!");
        }

    });

}