<?php
include 'koneksi.php';

$id_pesan = isset($_POST['id_pesan']) ? (int)$_POST['id_pesan'] : 0;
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

if ($id_pesan <= 0 || empty($nama_pemesan) || empty($nomor_telp) || $waktu_perjalanan_hari <= 0 || $jumlah_peserta <= 0 || $harga_paket_perjalanan == 0) {
    header("Location: form_pesan.php?id=$id_pesan&status=gagal_validasi");
    exit();
}

$sql = "UPDATE pemesanan SET 
        nama_pemesan=?, nomor_telp=?, tanggal_pesan=?, waktu_perjalanan_hari=?, jumlah_peserta=?, 
        is_penginapan=?, is_transportasi=?, is_makanan=?, harga_paket_perjalanan=?, jumlah_tagihan=? 
        WHERE id_pesan=?";
        
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sssiisiiiii", $nama_pemesan, $nomor_telp, $tanggal_pesan, $waktu_perjalanan_hari, $jumlah_peserta, 
    $is_penginapan, $is_transportasi, $is_makanan, $harga_paket_perjalanan, $jumlah_tagihan, $id_pesan);

if ($stmt->execute()) {
    header("Location: daftar_pesanan.php?status=sukses_update");
} else {
    header("Location: daftar_pesanan.php?status=gagal_update");
}

$stmt->close();
$koneksi->close();
?>