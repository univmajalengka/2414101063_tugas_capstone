CREATE DATABASE IF NOT EXISTS dieng;
USE dieng;

CREATE TABLE IF NOT EXISTS pemesanan (
    id_pesan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    nomor_telp VARCHAR(20),
    tanggal_pesan DATE,
    waktu_perjalanan_hari INT,
    jumlah_peserta INT,
    is_penginapan BOOLEAN,   
    is_transportasi BOOLEAN, 
    is_makanan BOOLEAN,      
    harga_paket_perjalanan INT, 
    jumlah_tagihan INT          
);

CREATE TABLE IF NOT EXISTS paket_wisata (
    id_paket INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    gambar_file VARCHAR(255),
    link_youtube VARCHAR(255)
);

INSERT INTO paket_wisata (nama_paket, deskripsi, gambar_file, link_youtube) VALUES
('Telaga Warna', 'Telaga yang terkenal dengan airnya yang dapat berubah warna karena kandungan belerang. Pemandangan indah dan udara sejuk.', 'telaga_warna.jpg', 'https://youtu.be/F-IFz7GpdmI'),
('Kawah Sikidang', 'Kawah vulkanik yang masih aktif. Pengunjung dapat melihat lumpur panas dan gas dari dekat. Penuh sensasi alam.', 'kawah_sikidang.jpg', 'https://youtu.be/sXUP0zyP1gQ'),
('Kompleks Candi Arjuna', 'Reruntuhan kompleks candi Hindu tertua di Jawa lebih tepatnya di Jawa Tengah. Menawarkan wisata sejarah dan budaya yang kental.', 'candi_arjuna.jpg', 'https://youtu.be/aoPHL9TK1sI'),
('Bukit Sikunir', 'Tempat terbaik untuk menikmati Golden Sunrise di Dieng. Pemandangan menakjubkan dari puncak bukit.', 'bukit_sikunir.jpg', 'https://youtu.be/YmNevewzvY0');