-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 27, 2026 at 09:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pengaduan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id_aspirasi` int(11) NOT NULL,
  `nis` char(10) NOT NULL,
  `isi_aspirasi` text NOT NULL,
  `tanggal_aspirasi` date NOT NULL,
  `status` enum('Menunggu','Proses','Selesai') DEFAULT 'Menunggu',
  `id_kategori_prasarana` int(11) NOT NULL,
  `id_kategori_laporan` int(11) DEFAULT NULL,
  `id_sarana` int(11) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `kondisi` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aspirasi`
--

INSERT INTO `aspirasi` (`id_aspirasi`, `nis`, `isi_aspirasi`, `tanggal_aspirasi`, `status`, `id_kategori_prasarana`, `id_kategori_laporan`, `id_sarana`, `feedback`, `foto`, `kondisi`) VALUES
(28, '2425.86.10', '[PENGAJUAN BARANG: AC] pada saat pembelajaran di Labkom, banyak anak-anak yang ngeluh panas karena cuaca yang memang panas itu, dan meminta sekolah untuk menambahkan AC di setiap labkom.', '2026-04-17', 'Proses', 3, 2, NULL, NULL, '20260418_162729_8d2501c805405429.jpg', NULL),
(29, '2425.42.10', 'Kursi dibagian belakang kelas, sebagian hilang.', '2026-04-21', 'Selesai', 1, 3, 2, 'Baik siap', '20260421_153351_d1857f4ecb615678.jpeg', NULL),
(30, '2223.90.10', 'Cooling fan komputer di meja belakang rusak, hampir terjadi kebakaran.', '2026-04-07', 'Selesai', 3, 1, 12, 'Terimakasih atas laporannya, untuk sementara waktu komputer itu akan kami perbaiki. ', '20260421_163809_3ac8d4f6ca2f74ff.jpg', NULL),
(32, '2223.90.10', '[PENGAJUAN BARANG: Lampu] Lampu rusak butuh yang baru', '2026-04-15', 'Menunggu', 1, 2, NULL, NULL, '20260426_081753_4ddd419d05491d84.jpeg', ''),
(45, '2425.86.10', 'kursi di barisan belakang rusak berat pak', '2026-02-22', 'Menunggu', 1, 1, 2, NULL, NULL, NULL);

--
-- Triggers `aspirasi`
--
DELIMITER $$
CREATE TRIGGER `trg_aspirasi_masuk` AFTER INSERT ON `aspirasi` FOR EACH ROW BEGIN
    IF NEW.kondisi = 'Rusak Ringan' THEN
        UPDATE sarana 
        SET jumlah_baik = jumlah_baik - 1,
            jumlah_rusak_ringan = jumlah_rusak_ringan + 1
        WHERE id_sarana = NEW.id_sarana;
    END IF;

    IF NEW.kondisi = 'Rusak Berat' THEN
        UPDATE sarana 
        SET jumlah_baik = jumlah_baik - 1,
            jumlah_rusak_berat = jumlah_rusak_berat + 1
        WHERE id_sarana = NEW.id_sarana;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_aspirasi_selesai` AFTER UPDATE ON `aspirasi` FOR EACH ROW BEGIN
    IF NEW.status = 'Selesai' AND OLD.status != 'Selesai' THEN

        IF NEW.kondisi = 'Rusak Ringan' THEN
            UPDATE sarana 
            SET jumlah_baik = jumlah_baik + 1,
                jumlah_rusak_ringan = jumlah_rusak_ringan - 1
            WHERE id_sarana = NEW.id_sarana;
        END IF;

        IF NEW.kondisi = 'Rusak Berat' THEN
            UPDATE sarana 
            SET jumlah_baik = jumlah_baik + 1,
                jumlah_rusak_berat = jumlah_rusak_berat - 1
            WHERE id_sarana = NEW.id_sarana;
        END IF;

    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_laporan`
--

CREATE TABLE `kategori_laporan` (
  `id_kategori_laporan` int(11) NOT NULL,
  `kategori_laporan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_laporan`
--

INSERT INTO `kategori_laporan` (`id_kategori_laporan`, `kategori_laporan`) VALUES
(1, 'Kerusakan'),
(2, 'Pengadaan'),
(3, 'Kehilangan');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_prasarana`
--

CREATE TABLE `kategori_prasarana` (
  `id_kategori_prasarana` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_prasarana`
--

INSERT INTO `kategori_prasarana` (`id_kategori_prasarana`, `kategori`, `jumlah`) VALUES
(1, 'Kelas', 4),
(2, 'Perpustakaan', 1),
(3, 'Labkom', 4),
(4, 'Lapangan', 2),
(5, 'Toilet', 2),
(10, 'Aula', 0),
(12, 'Lab Musik', 0),
(14, 'Taman', 0),
(15, 'Lab Sains', 0),
(16, 'sd', 0);

-- --------------------------------------------------------

--
-- Table structure for table `sarana`
--

CREATE TABLE `sarana` (
  `id_sarana` int(11) NOT NULL,
  `id_kategori_prasarana` int(11) NOT NULL,
  `prasarana` varchar(50) NOT NULL,
  `jenis_sarana` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `jumlah_baik` int(11) DEFAULT 0,
  `jumlah_rusak_ringan` int(11) DEFAULT 0,
  `jumlah_rusak_berat` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sarana`
--

INSERT INTO `sarana` (`id_sarana`, `id_kategori_prasarana`, `prasarana`, `jenis_sarana`, `jumlah`, `jumlah_baik`, `jumlah_rusak_ringan`, `jumlah_rusak_berat`) VALUES
(1, 1, 'Kelas XI-1', 'Meja', 26, 24, 2, 0),
(2, 1, 'Kelas XI-1', 'Kursi', 20, 19, 0, 1),
(3, 1, 'Kelas XI-1', 'Papan Tulis', 1, 1, 0, 0),
(4, 1, 'Kelas XI-2', 'Meja', 22, 21, 1, 0),
(5, 1, 'Kelas XI-2', 'Kursi', 22, 21, 1, 0),
(6, 1, 'Kelas XI-2', 'Papan Tulis', 2, 2, 0, 0),
(7, 2, 'Perpustakaan', 'Rak Buku', 9, 9, 0, 0),
(8, 2, 'Perpustakaan', 'Meja Baca', 6, 6, 0, 0),
(9, 2, 'Perpustakaan', 'Kursi', 20, 20, 0, 0),
(10, 3, 'Lab Komputer 1', 'Komputer', 34, 34, 0, 0),
(11, 3, 'Lab Komputer 1', 'Kursi', 30, 30, 0, 0),
(12, 3, 'Lab Komputer 2', 'Komputer', 25, 24, 1, 0),
(13, 3, 'Lab Komputer 2', 'Kursi', 25, 25, 0, 0),
(14, 4, 'Lapangan Utama', 'Bola', 9, 9, 0, 0),
(15, 4, 'Lapangan Utama', 'Gawang', 2, 2, 0, 0),
(16, 5, 'Toilet Siswa Putri', 'Kloset', 9, 9, 0, 0),
(17, 5, 'Toilet Siswa Putri', 'Wastafel', 6, 6, 0, 0),
(18, 5, 'Toilet Guru', 'Kloset', 3, 3, 0, 0),
(19, 5, 'Toilet Guru', 'Wastafel', 2, 2, 0, 0),
(40, 1, 'Kelas XI-2', 'Proyektor', 1, 1, 0, 0),
(42, 2, 'Perpustakaan', 'Papan Tulis', 1, 1, 0, 0),
(43, 3, 'Lab Komputer', 'Proyektor', 1, 1, 0, 0),
(44, 4, 'Lapangan', 'Net', 1, 1, 0, 0),
(46, 5, 'Toilet Siswa Putri', 'Gayung', 5, 5, 0, 0),
(47, 5, 'Toilet Siswa Putra', 'Kloset', 3, 3, 0, 0),
(48, 1, 'Kelas XI-1', 'Kursi Lipat', 10, 10, 0, 0),
(49, 5, 'Toilet Siswa Putri', 'Wastafel', 1, 1, 0, 0),
(51, 5, 'Toilet Siswa Putri', 'Lampu', 0, 3, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `nis` char(10) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `kelas`, `nama`, `username`, `password`) VALUES
('2223.90.10', 'XI RPL', 'Oline', 'Gasoline', '$2y$10$c8UJQ5TgER4o5j0EjKZjx.5jnn3pimoRQRlE6ZDwulj1O6tBMMgTu'),
('2324', 'XI - 1', 'Kento', 'Kentz', '243243'),
('2324.02.02', 'Xii rpl', 'Zal', '', ''),
('2425.42.10', 'XI - 1', 'Oniel', 'Onielity', '$2y$10$UvMbp1kYk.EDKjvRzI6abel/1bDjZLOig3Ps433SetVP5LmNEJ7JO'),
('2425.86.10', 'XII - TKJ', 'David', 'Davdav', '$2y$10$B8dlU9pDt26n2S9rHf.Lq.E8HDkqGcMvqNQpoyUXUA.Oe7why8HCi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id_aspirasi`),
  ADD KEY `aspirasi_ibfk_1` (`nis`),
  ADD KEY `id_kategori_sarana` (`id_kategori_prasarana`,`id_kategori_laporan`,`id_sarana`),
  ADD KEY `id_kategori_laporan` (`id_kategori_laporan`),
  ADD KEY `id_sarana` (`id_sarana`);

--
-- Indexes for table `kategori_laporan`
--
ALTER TABLE `kategori_laporan`
  ADD PRIMARY KEY (`id_kategori_laporan`);

--
-- Indexes for table `kategori_prasarana`
--
ALTER TABLE `kategori_prasarana`
  ADD PRIMARY KEY (`id_kategori_prasarana`);

--
-- Indexes for table `sarana`
--
ALTER TABLE `sarana`
  ADD PRIMARY KEY (`id_sarana`),
  ADD KEY `id_kategori` (`id_kategori_prasarana`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id_aspirasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `kategori_laporan`
--
ALTER TABLE `kategori_laporan`
  MODIFY `id_kategori_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kategori_prasarana`
--
ALTER TABLE `kategori_prasarana`
  MODIFY `id_kategori_prasarana` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sarana`
--
ALTER TABLE `sarana`
  MODIFY `id_sarana` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD CONSTRAINT `aspirasi_ibfk_1` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `aspirasi_ibfk_2` FOREIGN KEY (`id_kategori_laporan`) REFERENCES `kategori_laporan` (`id_kategori_laporan`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `aspirasi_ibfk_3` FOREIGN KEY (`id_sarana`) REFERENCES `sarana` (`id_sarana`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `aspirasi_ibfk_4` FOREIGN KEY (`id_kategori_prasarana`) REFERENCES `kategori_prasarana` (`id_kategori_prasarana`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Constraints for table `sarana`
--
ALTER TABLE `sarana`
  ADD CONSTRAINT `sarana_ibfk_1` FOREIGN KEY (`id_kategori_prasarana`) REFERENCES `kategori_prasarana` (`id_kategori_prasarana`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
