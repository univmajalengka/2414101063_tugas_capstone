<?php
include 'koneksi.php'; 

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_pesan = $_GET['id'];

    $stmt = $koneksi->prepare("DELETE FROM pemesanan WHERE id_pesan = ?");
    $stmt->bind_param("i", $id_pesan);
    
    if ($stmt->execute()) {
        header("Location: daftar_pesanan.php?status=sukses_hapus");
        exit();
    } else {
        header("Location: daftar_pesanan.php?status=gagal_hapus");
        exit();
    }
    
    $stmt->close();
} else {
    header("Location: daftar_pesanan.php?status=error");
    exit();
}

$koneksi->close();
?>