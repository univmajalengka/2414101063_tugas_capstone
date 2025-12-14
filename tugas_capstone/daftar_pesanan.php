<?php
include 'koneksi.php';

$query_pesanan = "SELECT * FROM pemesanan ORDER BY tanggal_pesan DESC";
$result_pesanan = $koneksi->query($query_pesanan);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan</title>
    <link rel="stylesheet" href="style.css"> 
    <script>
        function konfirmasiHapus(id) {
            if (confirm("Anda yakin akan hapus?")) {
                window.location.href = 'proses_hapus.php?id=' + id;
            }
        }
    </script>
</head>
<body>

    <div class="header">
        <h1>SELAMAT DATANG DI DIENG</h1>
        <p>Jelajahi keindahan alam dan budaya pegunungan Dieng</p>
    </div>

    <div class="navbar">
        <a href="index.php">Beranda</a>
        <a href="form_pesan.php">Pemesanan Paket Wisata</a>
        <a href="daftar_pesanan.php">Modifikasi Pesanan</a>
    </div>

    <div class="container">
        <h2>Daftar Pesanan</h2>

        <?php 
        $pesan_status = '';
        $class_status = '';
        if (isset($_GET['status'])) {
            if ($_GET['status'] == 'sukses_simpan') {
                $pesan_status = "Pemesanan berhasil disimpan!";
                $class_status = "success";
            } elseif ($_GET['status'] == 'sukses_update') {
                $pesan_status = "Pemesanan berhasil diperbarui!";
                $class_status = "success";
            } elseif ($_GET['status'] == 'sukses_hapus') {
                $pesan_status = "Pemesanan berhasil dihapus!";
                $class_status = "success";
            } elseif ($_GET['status'] == 'gagal_simpan' || $_GET['status'] == 'gagal_update' || $_GET['status'] == 'gagal_hapus') {
                $pesan_status = "Gagal memproses data. Terjadi kesalahan server.";
                $class_status = "error";
            } else {
                $pesan_status = "Terjadi kesalahan.";
                $class_status = "error";
            }
        }
        if (!empty($pesan_status)):
        ?>
            <div class="status <?php echo $class_status; ?>">
                <?php echo $pesan_status; ?>
            </div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Phone</th>
                        <th>Jumlah Peserta</th>
                        <th>Jumlah Hari</th>
                        <th>Penginapan</th>
                        <th>Transportasi</th>
                        <th>Servis/Makanan</th>
                        <th>Harga Paket (Per Orang/Hari)</th>
                        <th>Total Tagihan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_pesanan->num_rows > 0) {
                        while($row = $result_pesanan->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nama_pemesan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nomor_telp']); ?></td>
                                <td><?php echo htmlspecialchars($row['jumlah_peserta']); ?></td>
                                <td><?php echo htmlspecialchars($row['waktu_perjalanan_hari']); ?></td>
                                <td><?php echo $row['is_penginapan'] ? 'Y' : 'N'; ?></td>
                                <td><?php echo $row['is_transportasi'] ? 'Y' : 'N'; ?></td>
                                <td><?php echo $row['is_makanan'] ? 'Y' : 'N'; ?></td>
                                <td><?php echo number_format($row['harga_paket_perjalanan'], 0, ',', '.'); ?></td>
                                <td><?php echo number_format($row['jumlah_tagihan'], 0, ',', '.'); ?></td>
                                <td class="aksi">
                                    <button class="edit" onclick="window.location.href='form_pesan.php?id=<?php echo $row['id_pesan']; ?>'">Edit</button>
                                    <button class="delete" onclick="konfirmasiHapus(<?php echo $row['id_pesan']; ?>)">Delete</button>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='10'>Belum ada data pemesanan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">
        Dieng Adventure: Wujudkan Perjalanan Impian Anda. &copy; <?php echo date("Y"); ?> WISATA DIENG.
    </div>
    </body>
</html>
<?php
$koneksi->close();
?>