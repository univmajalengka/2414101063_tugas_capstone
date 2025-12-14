<?php
include 'koneksi.php';

$nama_pemesan = isset($_POST['nama_pemesan']) ? $_POST['nama_pemesan'] : '';
$nomor_telp = isset($_POST['nomor_telp']) ? $_POST['nomor_telp'] : '';
$tanggal_pesan = isset($_POST['tanggal_pesan']) ? $_POST['tanggal_pesan'] : '';
$waktu_perjalanan_hari = isset($_POST['waktu_perjalanan_hari']) ? (int)$_POST['waktu_perjalanan_hari'] : 0;
$jumlah_peserta = isset($_POST['jumlah_peserta']) ? (int)$_POST['jumlah_peserta'] : 0;

$is_penginapan = isset($_POST['penginapan']) ? 1 : 0;
$is_transportasi = isset($_POST['transportasi']) ? 1 : 0;
$is_makanan = isset($_POST['makanan']) ? 1 : 0;

$harga_penginapan = $is_penginapan ? 1500000 : 0;
$harga_transportasi = $is_transportasi ? 1000000 : 0;
$harga_makanan = $is_makanan ? 500000 : 0;

$harga_paket_perjalanan = $harga_penginapan + $harga_transportasi + $harga_makanan;
$jumlah_tagihan = $waktu_perjalanan_hari * $jumlah_peserta * $harga_paket_perjalanan;

if (empty($nama_pemesan) || empty($nomor_telp) || empty($tanggal_pesan) || $waktu_perjalanan_hari <= 0 || $jumlah_peserta <= 0 || $harga_paket_perjalanan == 0) {
    header("Location: form_pesan.php?status=gagal_validasi");
    exit();
}

$sql = "INSERT INTO pemesanan (nama_pemesan, nomor_telp, tanggal_pesan, waktu_perjalanan_hari, jumlah_peserta, is_penginapan, is_transportasi, is_makanan, harga_paket_perjalanan, jumlah_tagihan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sssiisiiii", $nama_pemesan, $nomor_telp, $tanggal_pesan, $waktu_perjalanan_hari, $jumlah_peserta, $is_penginapan, $is_transportasi, $is_makanan, $harga_paket_perjalanan, $jumlah_tagihan);

if ($stmt->execute()) {
    header("Location: daftar_pesanan.php?status=sukses_simpan");
} else {
    header("Location: daftar_pesanan.php?status=gagal_simpan");
}

$stmt->close();
$koneksi->close();
?>