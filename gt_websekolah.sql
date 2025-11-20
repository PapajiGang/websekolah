-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Nov 2025 pada 03.13
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gt_websekolah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(2, 'admin', '$2y$10$LbqQ3VaJUL59X0OUT4XOS.qAnISv4oZYGTBhnEQIwTc5bIAlZ3A7q');

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `konten`, `penulis`, `tanggal`) VALUES
(5, 'Bintang di Atas Atap', 'Di sebuah desa kecil yang dikelilingi sawah hijau, hiduplah seorang anak bernama Rafi. Setiap malam, Rafi selalu naik ke atap rumahnya untuk melihat bintang. Ia punya mimpi besar: suatu hari ia ingin menyentuh bintang dan membawa satu pulang untuk ibunya.\r\n\r\nSuatu malam, ketika langit tampak lebih cerah dari biasanya, Rafi melihat satu bintang yang berkelip lebih kuat dibanding bintang lainnya. Bintang itu seolah memanggilnya.\r\n“Andai aku bisa menjangkaumu,” gumam Rafi.\r\n\r\nTiba-tiba, terdengar suara lembut di sampingnya.\r\n“Kenapa kamu ingin menyentuh bintang?”\r\n\r\nRafi terkejut. Di sampingnya berdiri seorang lelaki tua berjubah putih, tersenyum ramah.\r\n“Karena aku ingin memberikan sesuatu yang paling indah untuk ibu,” jawab Rafi polos.\r\n\r\nLelaki tua itu mengangguk dan mengangkat tongkat kecilnya. Dalam sekejap, atap rumah berubah menjadi jembatan cahaya yang memanjang ke langit.\r\n“Ayo, berjalanlah. Tapi ingat, bintang tidak untuk dimiliki, hanya untuk dipahami,” katanya.\r\n\r\nRafi melangkah perlahan di atas jembatan cahaya. Udara terasa dingin namun menyenangkan. Ketika ia sampai di ujung jembatan, cahaya bintang itu mengembang, membentuk bola kecil yang hangat.\r\n\r\n“Aku tidak bisa ikut denganmu,” ujar sang bintang, “tapi aku bisa memberikan ini.”\r\n\r\nBola cahaya itu perlahan turun ke tangan Rafi. Hangat, lembut, dan membuat hatinya berdebar.\r\n“Apa ini?”\r\n\r\n“Cahaya harapan,” jawab bintang itu. “Bawalah untuk ibumu.”\r\n\r\nSaat Rafi menuruni jembatan, ia kembali berada di atap rumahnya. Lelaki berjubah putih sudah menghilang. Yang tersisa hanya bola cahaya kecil yang berpendar lembut di tangannya.\r\n\r\nKeesokan paginya, Rafi memberikan bola cahaya itu kepada ibunya. Ajaibnya, cahaya itu menyatu dengan ruangan, membuat rumah mereka terasa lebih hangat dan ceria. Ibunya tersenyum, memeluk Rafi erat.\r\n“Hadiah ini sudah lebih dari cukup. Kamu adalah bintang terindah untuk Ibu.”\r\n\r\nSejak hari itu, rumah kecil mereka selalu dipenuhi cahaya yang membuat siapa pun yang datang merasa damai. Dan Rafi mengerti: meski ia tidak bisa membawa bintang turun dari langit, ia bisa membawa harapan ke dalam hidup orang-orang yang ia sayangi.', 'Yoga Andri', '2025-11-18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(150) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `tanggal`) VALUES
(5, 'my kisah', 'MI PSM Sidorejo Gelar Kegiatan \"Gerakan Sehari Tanpa Sampah\" untuk Tanamkan Kepedulian Lingkungan pada Siswa\r\n\r\nSukorejo, 9 September 2025 — MI PSM Sidorejo kembali menunjukkan komitmennya dalam membentuk karakter peduli lingkungan melalui kegiatan “Gerakan Sehari Tanpa Sampah” yang dilaksanakan pada hari Kamis. Kegiatan ini melibatkan seluruh siswa, guru, serta staf sekolah dalam upaya menciptakan lingkungan yang bersih dan sehat.\r\n\r\nKepala Madrasah, Ibu Siti Rahmawati, menyampaikan bahwa kegiatan ini bukan hanya sekadar aksi bersih-bersih, tetapi juga pendidikan langsung bagi siswa tentang pentingnya menjaga kebersihan sejak usia dini.\r\n“Kami ingin anak-anak memahami bahwa kebersihan adalah bagian dari iman dan perilaku yang harus dijaga setiap hari,” ujarnya.\r\n\r\nSelama kegiatan berlangsung, siswa dibagi menjadi beberapa kelompok untuk membersihkan area kelas, halaman sekolah, taman, dan lingkungan sekitar madrasah. Tidak hanya membersihkan, mereka juga diajarkan cara mengelompokkan sampah organik dan anorganik, serta pentingnya mengurangi penggunaan plastik sekali pakai.\r\n\r\nSalah satu guru pendamping, Bapak Ahmad Fauzi, menambahkan bahwa kegiatan ini diharapkan dapat menjadi kebiasaan baik bagi seluruh siswa.\r\n“Kami berharap gerakan ini tidak hanya dilakukan di sekolah, tetapi juga dibawa ke rumah dan lingkungan masing-masing,” ungkapnya.\r\n\r\nKegiatan ditutup dengan penyerahan simbolis penghargaan kelas terbersih, yang kali ini diraih oleh Kelas 5A setelah dinilai menjaga kebersihan dengan konsisten. Suasana penuh semangat terlihat sepanjang kegiatan, mencerminkan antusiasme para siswa untuk mewujudkan sekolah yang lebih bersih.\r\n\r\nDengan kegiatan ini, MI PSM Sidorejo berharap dapat terus menanamkan nilai tanggung jawab dan kepedulian lingkungan kepada seluruh siswa sebagai bekal menuju generasi yang lebih berkarakter dan berbudaya bersih.', 'dampak-pembangunan-ikn.jpg', '2025-11-18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `foto` varchar(150) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `foto`, `tanggal`) VALUES
(2, 'Pengajian', 'download (44).jpg', '2025-11-18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `kegiatan` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `kegiatan`, `tanggal`, `deskripsi`) VALUES
(4, '', '2025-11-19', 'Kegiatan rutin setiap hari sabtu, membersihkan mushola di sekitar sekolah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(150) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `prioritas` enum('tinggi','normal') NOT NULL DEFAULT 'normal',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `gambar`, `tanggal_mulai`, `tanggal_selesai`, `prioritas`, `created_at`) VALUES
(1, 'open require', 'pendaftaran', '1763599849-meme de Annabelle.jpg', '2025-11-01', '2026-01-01', 'tinggi', '2025-11-20 00:44:16'),
(2, 'Pengajian', 'pengajian kelulusan', '1763599834-download (48).jpg', '2025-11-20', '2025-11-20', 'normal', '2025-11-20 00:45:01');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
