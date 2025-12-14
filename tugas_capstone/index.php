<?php
include 'koneksi.php'; 

$paket_wisata = [
    [
        'nama_paket' => 'Telaga Warna',
        'deskripsi' => 'Telaga yang terkenal dengan airnya yang dapat berubah warna karena kandungan belerang. Pemandangan indah dan udara sejuk.',
        'gambar_file' => 'telaga_warna.jpg',
        'link_youtube' => 'https://youtu.be/F-IFz7GpdmI'
    ],
    [
        'nama_paket' => 'Kawah Sikidang',
        'deskripsi' => 'Kawah vulkanik yang masih aktif. Pengunjung dapat melihat lumpur panas dan gas dari dekat. Penuh sensasi alam.',
        'gambar_file' => 'kawah_sikidang.jpg',
        'link_youtube' => 'https://youtu.be/sXUP0zyP1gQ'
    ],
    [
        'nama_paket' => 'Kompleks Candi Arjuna',
        'deskripsi' => 'Reruntuhan kompleks candi Hindu tertua di Jawa lebih tepatnya di Jawa Tengah. Menawarkan wisata sejarah dan budaya yang kental.',
        'gambar_file' => 'candi_arjuna.jpg',
        'link_youtube' => 'https://youtu.be/56O325sFWeQ?si=vK7ZC3Tl5jYgswxa'
    ],
    [
        'nama_paket' => 'Bukit Sikunir',
        'deskripsi' => 'Tempat terbaik untuk menikmati Golden Sunrise di Dieng. Pemandangan menakjubkan dari puncak bukit.',
        'gambar_file' => 'bukit_sikunir.jpg',
        'link_youtube' => 'https://youtu.be/YmNevewzvY0'
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>WISATA DIENG</title>
    <link rel="stylesheet" href="style.css"> 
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
        <h2>Daftar Paket Wisata</h2>
        <div class="card-container">
            <?php
            foreach ($paket_wisata as $row) {
                $youtube_embed_url = str_replace(['https://youtu.be/', 'http://youtu.be/'], 'https://www.youtube.com/embed/', $row['link_youtube']);
                $youtube_embed_url = strtok($youtube_embed_url, '?');
                ?>
                <div class="card">
                    <img src="img/<?php echo htmlspecialchars($row['gambar_file']); ?>" alt="<?php echo htmlspecialchars($row['nama_paket']); ?>">
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($row['nama_paket']); ?></h3>
                        <p><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                        <div class="youtube-link">
                            <iframe width="100%" height="auto" src="<?php echo htmlspecialchars($youtube_embed_url); ?>" frameborder="0" allowfullscreen></iframe>
                        </div>
                        <a href="form_pesan.php" class="pesan-button">Daftar Paket</a>
                    </div>
                </div>
                <?php
            }
            ?>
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