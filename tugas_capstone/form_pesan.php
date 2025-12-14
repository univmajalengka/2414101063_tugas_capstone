<?php
include 'koneksi.php';

$pesan_error = "";
$mode = "tambah"; 
$data_pesanan = [];
$id_pesan = null; 

if (isset($_GET['id'])) {
    $mode = "edit";
    $id_pesan = $_GET['id'];
    
    if (is_numeric($id_pesan)) {
        $stmt = $koneksi->prepare("SELECT * FROM pemesanan WHERE id_pesan = ?");
        $stmt->bind_param("i", $id_pesan);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $data_pesanan = $result->fetch_assoc();
        } else {
            $pesan_error = "Data pesanan tidak ditemukan.";
            $mode = "tambah"; 
        }
        $stmt->close();
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'gagal_validasi') {
    $pesan_error = "Semua kolom wajib diisi sebelum menyimpan data!";
}

$source = $data_pesanan; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $source = $_POST;
}

$display_nama_pemesan = isset($source['nama_pemesan']) ? $source['nama_pemesan'] : '';
$display_nomor_telp = isset($source['nomor_telp']) ? $source['nomor_telp'] : '';
$display_tanggal_pesan = isset($source['tanggal_pesan']) ? $source['tanggal_pesan'] : '';
$display_waktu_perjalanan_hari = isset($source['waktu_perjalanan_hari']) ? $source['waktu_perjalanan_hari'] : '';
$display_jumlah_peserta = isset($source['jumlah_peserta']) ? $source['jumlah_peserta'] : '';
$display_harga_paket = isset($source['harga_paket_perjalanan']) ? $source['harga_paket_perjalanan'] : 0;
$display_tagihan = isset($source['jumlah_tagihan']) ? $source['jumlah_tagihan'] : 0;

$checked_penginapan = (isset($source['penginapan']) && $source['penginapan'] == 'on') || (isset($source['is_penginapan']) && $source['is_penginapan'] == 1) ? 'checked' : '';
$checked_transportasi = (isset($source['transportasi']) && $source['transportasi'] == 'on') || (isset($source['is_transportasi']) && $source['is_transportasi'] == 1) ? 'checked' : '';
$checked_makanan = (isset($source['makanan']) && $source['makanan'] == 'on') || (isset($source['is_makanan']) && $source['is_makanan'] == 1) ? 'checked' : '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan Paket Wisata</title>
    <link rel="stylesheet" href="style.css"> 
    <script>
        function hitungTagihan(form) {
            const hargaPenginapan = 1500000;
            const hargaTransportasi = 1000000;
            const hargaMakanan = 500000;

            const hari = parseInt(form.waktu_perjalanan_hari.value) || 0;
            const peserta = parseInt(form.jumlah_peserta.value) || 0;
            
            const isPenginapan = form.penginapan.checked;
            const isTransportasi = form.transportasi.checked;
            const isMakanan = form.makanan.checked;

            let hargaPaketPerjalanan = 0;
            if (isPenginapan) hargaPaketPerjalanan += hargaPenginapan;
            if (isTransportasi) hargaPaketPerjalanan += hargaTransportasi;
            if (isMakanan) hargaPaketPerjalanan += hargaMakanan;

            const jumlahTagihan = hari * peserta * hargaPaketPerjalanan;
            form.harga_paket_perjalanan_display.value = hargaPaketPerjalanan.toLocaleString('id-ID');
            form.jumlah_tagihan_display.value = jumlahTagihan.toLocaleString('id-ID');
            
            form.harga_paket_perjalanan.value = hargaPaketPerjalanan;
            form.jumlah_tagihan.value = jumlahTagihan;

            return false;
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

    <div class="form-container">
        <h2>Form Pemesanan Paket Wisata <?php echo ($mode == 'edit' ? '(Edit)' : ''); ?></h2>

        <?php if ($pesan_error): ?>
            <p class="error"><?php echo $pesan_error; ?></p>
        <?php endif; ?>

        <form method="POST" action="<?php echo ($mode == 'edit' ? 'proses_update.php' : 'proses_simpan.php'); ?>">
            <?php if ($mode == 'edit'): ?>
                <input type="hidden" name="id_pesan" value="<?php echo htmlspecialchars($id_pesan); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="nama_pemesan">Nama Pemesan:</label>
                <input type="text" id="nama_pemesan" name="nama_pemesan" value="<?php echo htmlspecialchars($display_nama_pemesan); ?>" required>
            </div>

            <div class="form-group">
                <label for="nomor_telp">Nomor HP/Telp:</label>
                <input type="text" id="nomor_telp" name="nomor_telp" value="<?php echo htmlspecialchars($display_nomor_telp); ?>" required>
            </div>

            <div class="form-group">
                <label for="tanggal_pesan">Tanggal Pesan:</label>
                <input type="date" id="tanggal_pesan" name="tanggal_pesan" value="<?php echo htmlspecialchars($display_tanggal_pesan); ?>" required>
            </div>

            <div class="form-group">
                <label for="waktu_perjalanan_hari">Waktu Pelaksanaan Perjalanan (Hari):</label>
                <input type="number" id="waktu_perjalanan_hari" name="waktu_perjalanan_hari" min="1" value="<?php echo htmlspecialchars($display_waktu_perjalanan_hari); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Pelayanan Paket Perjalanan:</label>
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="penginapan" id="penginapan" <?php echo $checked_penginapan; ?>>
                        Penginapan (Rp 1.500.000)
                    </label>
                </div>
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="transportasi" id="transportasi" <?php echo $checked_transportasi; ?>>
                        Transportasi (Rp 1.000.000)
                    </label>
                </div>
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="makanan" id="makanan" <?php echo $checked_makanan; ?>>
                        Servis/Makanan (Rp 500.000)
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label for="jumlah_peserta">Jumlah Peserta:</label>
                <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" value="<?php echo htmlspecialchars($display_jumlah_peserta); ?>" required>
            </div>

            <hr>

            <div class="form-group">
                <label for="harga_paket_perjalanan_display">Harga Paket Perjalanan (Per Orang/Hari):</label>
                <input type="text" id="harga_paket_perjalanan_display" name="harga_paket_perjalanan_display" value="<?php echo number_format((int)$display_harga_paket, 0, ',', '.'); ?>" readonly>
                <input type="hidden" name="harga_paket_perjalanan" value="<?php echo htmlspecialchars($display_harga_paket); ?>">
            </div>

            <div class="form-group">
                <label for="jumlah_tagihan_display">Jumlah Tagihan (Total):</label>
                <input type="text" id="jumlah_tagihan_display" name="jumlah_tagihan_display" value="<?php echo number_format((int)$display_tagihan, 0, ',', '.'); ?>" readonly>
                <input type="hidden" name="jumlah_tagihan" value="<?php echo htmlspecialchars($display_tagihan); ?>">
            </div>

            <div class="button-group">
                <button type="submit" name="simpan" class="simpan" onclick="hitungTagihan(this.form)">Simpan</button>
                <button type="button" class="hitung" onclick="hitungTagihan(this.form)">Hitung</button>
                <button type="reset" class="reset">Reset</button>
            </div>
        </form>
    </div>

    <div class="footer">
        Dieng Adventure: Wujudkan Perjalanan Impian Anda. &copy; <?php echo date("Y"); ?> WISATA DIENG.
    </div>
    </body>
</html>
<?php
$koneksi->close();
?>