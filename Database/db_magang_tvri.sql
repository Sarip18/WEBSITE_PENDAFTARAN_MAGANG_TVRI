-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Sep 2025 pada 10.45
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_magang_tvri`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `add_alumni` (IN `nama` VARCHAR(100), IN `asal_sekolah` VARCHAR(100), IN `periode` YEAR, IN `foto` VARCHAR(255))   BEGIN
    INSERT INTO alumni (nama, asal_sekolah, periode, foto)
    VALUES (nama, asal_sekolah, periode, foto);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `register_peserta` (IN `user_id` INT, IN `permohonan_id` INT, IN `periode_id` INT, IN `nama_lengkap` VARCHAR(100), IN `asal_instansi` VARCHAR(150), IN `nim_nis` VARCHAR(50), IN `jurusan_prodi` VARCHAR(100), IN `tanggal_mulai` DATE, IN `tanggal_selesai` DATE)   BEGIN
    -- Menambahkan data peserta ke dalam tabel peserta_detail
    INSERT INTO peserta_detail (user_id, permohonan_id, periode_id, nama_lengkap, asal_instansi, nim_nis, jurusan_prodi, tanggal_mulai, tanggal_selesai)
    VALUES (user_id, permohonan_id, periode_id, nama_lengkap, asal_instansi, nim_nis, jurusan_prodi, tanggal_mulai, tanggal_selesai);
    
    -- Update status permohonan ke "diterima" jika pendaftaran berhasil
    UPDATE permohonan SET status_permohonan = 'disetujui' WHERE permohonan_id = permohonan_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_approve_permohonan` (IN `p_permohonan_id` INT, IN `p_admin_id` INT, IN `p_status` ENUM('disetujui','ditolak'), IN `p_file_balasan` VARCHAR(255))   BEGIN
    -- 1. Update status permohonan
    UPDATE permohonan
    SET status_permohonan = p_status
    WHERE permohonan_id = p_permohonan_id;

    -- 2. Insert data ke tabel surat_balasan
    INSERT INTO surat_balasan (permohonan_id, file_balasan, admin_id)
    VALUES (p_permohonan_id, p_file_balasan, p_admin_id);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_register_user` (IN `p_username` VARCHAR(50), IN `p_password` VARCHAR(255), IN `p_role` ENUM('admin','peserta'))   BEGIN
    INSERT INTO users (username, password, role)
    VALUES (p_username, SHA2(p_password, 256), p_role);
END$$

--
-- Fungsi
--
CREATE DEFINER=`root`@`localhost` FUNCTION `count_peserta_per_bidang` (`bidangId` INT) RETURNS INT(11) DETERMINISTIC BEGIN
    DECLARE total INT;

    SELECT COUNT(*) 
    INTO total
    FROM peserta_detail
    WHERE bidang_id = bidangId;

    RETURN total;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `alumni`
--

CREATE TABLE `alumni` (
  `alumni_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `periode` year(4) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `banner`
--

CREATE TABLE `banner` (
  `banner_id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bidang_kerja`
--

CREATE TABLE `bidang_kerja` (
  `bidang_id` int(11) NOT NULL,
  `nama_bidang` varchar(100) NOT NULL,
  `kuota` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bidang_kerja`
--

INSERT INTO `bidang_kerja` (`bidang_id`, `nama_bidang`, `kuota`, `deskripsi`, `status`) VALUES
(1, 'Umum', 3, '📌 Deskripsi Bidang Umum\r\nBidang Umum di TVRI Stasiun Kalimantan Tengah berperan sebagai penunjang utama dalam kelancaran operasional lembaga. Tim Unit Kerja Bagian Umum bertanggung jawab dalam pengelolaan administrasi, keuangan, serta sumber daya manusia (SDM). Selain itu, Bidang Umum juga berfungsi sebagai pusat koordinasi dan pelayanan internal bagi seluruh bidang, termasuk penyediaan fasilitas, sarana prasarana, serta pengelolaan kedisiplinan pegawai. Dengan lingkup kerja yang luas, Bidang Umum memastikan agar seluruh unit kerja dapat berjalan optimal sesuai tugas dan fungsinya.\r\n\r\n📌 Jobdesk Anak Magang Bidang Umum\r\n1. Melaksanakan tugas sesuai jurusan atau bidang keahlian masing-masing.\r\n2. Membantu bagian administrasi, termasuk pengarsipan dan surat-menyurat.\r\n3. Menjadi penghubung atas keluhan atau kebutuhan dari bidang lain, seperti kebutuhan internet, kertas, atau fasilitas lain.\r\n4. Membantu pengelolaan peralatan, termasuk kendaraan dinas dan kebutuhan operasional (driver berasal dari umum).\r\n5. Melayani tamu yang berkunjung, di mana setiap tamu biasanya diarahkan ke Bidang Umum sebelum ke sekretariat.\r\n6. Mendukung penegakan kedisiplinan pegawai, termasuk aspek kerapian, ketepatan waktu, dan kesopanan.\r\n7. Membantu dalam pengelolaan permintaan barang, paket liputan (crew paket), serta kebutuhan teknis lainnya.\r\n8.Ikut serta dalam proses administrasi persetujuan peserta magang di lingkungan TVRI.', 'aktif'),
(2, 'Berita', 7, '📌 Deskripsi Bidang Berita\r\nBidang Berita merupakan “dapur utama” penyajian informasi aktual untuk publik. Tim ini terdiri dari reporter, kamerawan, dan editor TVRI Stasiun Kalimantan Tengah, serta didukung oleh kontributor dari berbagai kabupaten. Melalui proses yang terstruktur, Bidang Berita memastikan setiap informasi yang disajikan akurat, terpercaya, dan layak tayang untuk memenuhi kebutuhan informasi masyarakat.\r\n\r\n📌 Jobdesk Anak Magang di Bidang Berita\r\n1. Liputan Berita\r\nTerlibat dalam seluruh proses liputan, mulai dari persiapan materi, perencanaan penugasan kru, produksi naskah, pengeditan visual, dubbing, hingga pengecekan akhir kelayakan berita sebelum disiarkan.\r\n2. Penyusunan Rundown\r\n Membantu menyusun urutan berita dengan menomori naskah (oleh redaktur kepala), kemudian menyusunnya sesuai kategori berita agar sesuai dengan segmen dalam siaran.', 'aktif'),
(3, 'Pengembangan Usaha', 4, '📌 Deskripsi Bidang Pengembangan Usaha\r\nBidang Pengembangan Usaha memiliki peran strategis dalam mendukung keberlangsungan operasional TVRI Stasiun Kalimantan Tengah. Tim ini berkolaborasi dengan Bidang Berita dan Bidang Program dalam melaksanakan kerja sama siaran. Selain menjual jam siaran, sesuai peraturan perundang-undangan mengenai Penerimaan Negara Bukan Pajak (PNBP) dan ketentuan di TVRI, Bidang Pengembangan Usaha juga mengelola sumber PNBP lain, seperti penyewaan lahan dan MUX. Dalam praktiknya, kegiatan ini turut melibatkan Bidang Umum dan Bidang Teknik sebagai bagian dari koordinasi kerja lintas unit.\r\n📌 Jobdesk Anak Magang di Bidang Pengembangan Usaha\r\nBagian Keuangan\r\n1. Membantu administrasi keuangan, termasuk pencatatan dan pengarsipan dokumen.\r\n2. Membantu penginputan data transaksi keuangan pada aplikasi keuangan SAKTI.', 'aktif'),
(4, 'Program', 6, '📌 Deskripsi Bidang Program\r\nBidang Program tidak hanya mengakomodasi kegiatan produksi siaran televisi terestrial, tetapi juga melaksanakan produksi konten digital berbasis platform media sosial. Kegiatan ini didukung oleh unit kerja tambahan, yaitu Konten Media Baru (KMB) dan Promo. Melalui peran ini, Bidang Program memastikan keberagaman program siaran sekaligus menjawab kebutuhan publik terhadap konten digital yang kreatif, inovatif, dan sesuai perkembangan teknologi media.\r\n📌 Jobdesk Anak Magang di Bidang Program\r\n1. Merencanakan produksi paket acara.\r\n2. Membuat jadwal petugas siaran lokal.\r\n3. Menyusun program acara.\r\n4. Membantu penyusunan rundown susunan acara (harian).\r\n5. Membuat kriteria acara.\r\n6. Membuat laporan hasil produksi.\r\n7. Membuat laporan hasil siaran.\r\n8. Menyusun dokumentasi hasil siaran.\r\n9. Membantu desain produksi.\r\n10. Membantu persiapan dekorasi studio.\r\n', 'aktif'),
(5, 'KMB', 5, '📌 Deskripsi Bidang Konten Media Baru (KMB)\r\nBidang Konten Media Baru (KMB) berfokus pada pengembangan dan produksi konten digital untuk berbagai platform media sosial serta kanal digital resmi TVRI. Bidang ini menjadi garda terdepan dalam memperluas jangkauan informasi melalui media online, dengan menghasilkan konten yang menarik, kreatif, dan relevan.\r\n\r\n📌 Jobdesk Anak Magang di Bidang KMB\r\n1. Membantu proses produksi konten digital, mulai dari perencanaan hingga eksekusi.\r\n2. Membantu pembuatan berita dan penulisan naskah untuk siaran digital.\r\n3. Membantu memfasilitasi produksi konten sosial media, seperti pembuatan video, flyer, dan desain grafis.\r\n4. Membantu pengelolaan portal berita online, live streaming, serta media sosial resmi kantor.\r\n5. Membantu pengumpulan dan penyusunan statistik data kinerja konten digital.\r\n', 'aktif'),
(6, 'Pengembangan Usaha', 3, 'on progres.', 'aktif'),
(7, 'Teknik', 3, 'on progres.', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `disposisi`
--

CREATE TABLE `disposisi` (
  `disposisi_id` int(11) NOT NULL,
  `permohonan_id` int(11) NOT NULL,
  `hasil_disposisi` enum('disetujui','ditolak') NOT NULL,
  `catatan` text DEFAULT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Trigger `disposisi`
--
DELIMITER $$
CREATE TRIGGER `trg_permohonan_disposisi` AFTER INSERT ON `disposisi` FOR EACH ROW BEGIN
    UPDATE permohonan
    SET status_permohonan = 'disposisi'
    WHERE permohonan_id = NEW.permohonan_id;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_status_peserta_after_disposisi` AFTER UPDATE ON `disposisi` FOR EACH ROW BEGIN
    IF NEW.hasil_disposisi = 'disetujui' THEN
        UPDATE peserta_detail
        SET status_magang = 'diterima'
        WHERE permohonan_id = NEW.permohonan_id;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `informasi`
--

CREATE TABLE `informasi` (
  `info_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `tanggal_post` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_id` int(11) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permohonan`
--

CREATE TABLE `permohonan` (
  `permohonan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `file_permohonan` varchar(255) NOT NULL,
  `status_permohonan` enum('menunggu','disposisi','disetujui','ditolak') DEFAULT 'menunggu',
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Trigger `permohonan`
--
DELIMITER $$
CREATE TRIGGER `delete_related_data_after_permohonan` AFTER DELETE ON `permohonan` FOR EACH ROW BEGIN
    DELETE FROM disposisi WHERE permohonan_id = OLD.permohonan_id;
    DELETE FROM surat_balasan WHERE permohonan_id = OLD.permohonan_id;
    DELETE FROM peserta_detail WHERE permohonan_id = OLD.permohonan_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peserta_detail`
--

CREATE TABLE `peserta_detail` (
  `peserta_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `permohonan_id` int(11) NOT NULL,
  `periode_id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `asal_instansi` varchar(150) NOT NULL,
  `nim_nis` varchar(50) NOT NULL,
  `jurusan_prodi` varchar(100) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `foto_diri` varchar(255) DEFAULT NULL,
  `dokumen_tambahan` varchar(255) DEFAULT NULL,
  `status_magang` enum('aktif','selesai','ditolak') DEFAULT 'aktif',
  `nilai_magang` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `bidang_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `rekapitulasi_peserta`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `rekapitulasi_peserta` (
`bidang_id` int(11)
,`nama_bidang` varchar(100)
,`total_peserta` bigint(21)
,`status_magang` enum('aktif','selesai','ditolak')
);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sertifikat`
--

CREATE TABLE `sertifikat` (
  `sertifikat_id` int(11) NOT NULL,
  `peserta_id` int(11) NOT NULL,
  `file_sertifikat` varchar(255) DEFAULT NULL,
  `file_keterangan` varchar(255) DEFAULT NULL,
  `tanggal_selesai_magang` date DEFAULT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat_balasan`
--

CREATE TABLE `surat_balasan` (
  `balasan_id` int(11) NOT NULL,
  `permohonan_id` int(11) NOT NULL,
  `file_balasan` varchar(255) NOT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','peserta') NOT NULL DEFAULT 'peserta',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `created_at`, `last_login`) VALUES
(3, 'Sari', '44c3e30acb08f9e41a8b8f7c497cea92f6263fa2c76d262c91ef3e9380198965', 'peserta', '2025-09-10 17:13:54', NULL),
(4, 'Susan', '9017712103575c92233d69979919a3862533654cde6f3bac5121f8a335e83b14', 'admin', '2025-09-10 17:13:54', NULL);

--
-- Trigger `users`
--
DELIMITER $$
CREATE TRIGGER `trg_after_login` AFTER UPDATE ON `users` FOR EACH ROW BEGIN
    -- Kalau last_login berubah, catat ke log
    IF NEW.last_login <> OLD.last_login THEN
        INSERT INTO user_log (user_id, aktivitas)
        VALUES (NEW.user_id, 'Login berhasil');
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_log`
--

CREATE TABLE `user_log` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aktivitas` varchar(100) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_permohonan_balasan`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_permohonan_balasan` (
`permohonan_id` int(11)
,`nama_peserta` varchar(50)
,`file_permohonan` varchar(255)
,`status_permohonan` enum('menunggu','disposisi','disetujui','ditolak')
,`tanggal_permohonan` timestamp
,`file_balasan` varchar(255)
,`tanggal_balasan` timestamp
,`admin_input` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_permohonan_status`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_permohonan_status` (
`status_permohonan` enum('menunggu','disposisi','disetujui','ditolak')
,`jumlah_permohonan` bigint(21)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `rekapitulasi_peserta`
--
DROP TABLE IF EXISTS `rekapitulasi_peserta`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `rekapitulasi_peserta`  AS SELECT `b`.`bidang_id` AS `bidang_id`, `b`.`nama_bidang` AS `nama_bidang`, count(`pd`.`peserta_id`) AS `total_peserta`, `pd`.`status_magang` AS `status_magang` FROM (`bidang_kerja` `b` left join `peserta_detail` `pd` on(`b`.`bidang_id` = `pd`.`bidang_id`)) GROUP BY `b`.`bidang_id`, `pd`.`status_magang` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_permohonan_balasan`
--
DROP TABLE IF EXISTS `v_permohonan_balasan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_permohonan_balasan`  AS SELECT `p`.`permohonan_id` AS `permohonan_id`, `u`.`username` AS `nama_peserta`, `p`.`file_permohonan` AS `file_permohonan`, `p`.`status_permohonan` AS `status_permohonan`, `p`.`tanggal_upload` AS `tanggal_permohonan`, `sb`.`file_balasan` AS `file_balasan`, `sb`.`tanggal_upload` AS `tanggal_balasan`, `ua`.`username` AS `admin_input` FROM (((`permohonan` `p` join `users` `u` on(`p`.`user_id` = `u`.`user_id`)) left join `surat_balasan` `sb` on(`p`.`permohonan_id` = `sb`.`permohonan_id`)) left join `users` `ua` on(`sb`.`admin_id` = `ua`.`user_id`)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_permohonan_status`
--
DROP TABLE IF EXISTS `v_permohonan_status`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_permohonan_status`  AS SELECT `p`.`status_permohonan` AS `status_permohonan`, count(0) AS `jumlah_permohonan` FROM `permohonan` AS `p` GROUP BY `p`.`status_permohonan` ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`alumni_id`);

--
-- Indeks untuk tabel `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`banner_id`),
  ADD KEY `fk_banner_admin` (`admin_id`);

--
-- Indeks untuk tabel `bidang_kerja`
--
ALTER TABLE `bidang_kerja`
  ADD PRIMARY KEY (`bidang_id`);

--
-- Indeks untuk tabel `disposisi`
--
ALTER TABLE `disposisi`
  ADD PRIMARY KEY (`disposisi_id`),
  ADD KEY `fk_disposisi_admin` (`admin_id`),
  ADD KEY `idx_permohonan_id` (`permohonan_id`);

--
-- Indeks untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`info_id`),
  ADD KEY `idx_berita_admin_id` (`admin_id`);

--
-- Indeks untuk tabel `permohonan`
--
ALTER TABLE `permohonan`
  ADD PRIMARY KEY (`permohonan_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indeks untuk tabel `peserta_detail`
--
ALTER TABLE `peserta_detail`
  ADD PRIMARY KEY (`peserta_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`periode_id`),
  ADD KEY `fk_peserta_permohonan` (`permohonan_id`),
  ADD KEY `fk_peserta_bidang` (`bidang_id`);

--
-- Indeks untuk tabel `sertifikat`
--
ALTER TABLE `sertifikat`
  ADD PRIMARY KEY (`sertifikat_id`),
  ADD KEY `fk_sertifikat_peserta` (`peserta_id`);

--
-- Indeks untuk tabel `surat_balasan`
--
ALTER TABLE `surat_balasan`
  ADD PRIMARY KEY (`balasan_id`),
  ADD KEY `fk_balasan_permohonan` (`permohonan_id`),
  ADD KEY `fk_balasan_admin` (`admin_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `user_log`
--
ALTER TABLE `user_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alumni`
--
ALTER TABLE `alumni`
  MODIFY `alumni_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `banner`
--
ALTER TABLE `banner`
  MODIFY `banner_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bidang_kerja`
--
ALTER TABLE `bidang_kerja`
  MODIFY `bidang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `disposisi`
--
ALTER TABLE `disposisi`
  MODIFY `disposisi_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `informasi`
--
ALTER TABLE `informasi`
  MODIFY `info_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `permohonan`
--
ALTER TABLE `permohonan`
  MODIFY `permohonan_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `peserta_detail`
--
ALTER TABLE `peserta_detail`
  MODIFY `peserta_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sertifikat`
--
ALTER TABLE `sertifikat`
  MODIFY `sertifikat_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `surat_balasan`
--
ALTER TABLE `surat_balasan`
  MODIFY `balasan_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `user_log`
--
ALTER TABLE `user_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `banner`
--
ALTER TABLE `banner`
  ADD CONSTRAINT `fk_banner_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`);

--
-- Ketidakleluasaan untuk tabel `disposisi`
--
ALTER TABLE `disposisi`
  ADD CONSTRAINT `fk_disposisi_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_disposisi_permohonan` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`permohonan_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD CONSTRAINT `fk_informasi_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`);

--
-- Ketidakleluasaan untuk tabel `permohonan`
--
ALTER TABLE `permohonan`
  ADD CONSTRAINT `fk_permohonan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Ketidakleluasaan untuk tabel `peserta_detail`
--
ALTER TABLE `peserta_detail`
  ADD CONSTRAINT `fk_peserta_bidang` FOREIGN KEY (`bidang_id`) REFERENCES `bidang_kerja` (`bidang_id`),
  ADD CONSTRAINT `fk_peserta_permohonan` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`permohonan_id`),
  ADD CONSTRAINT `fk_peserta_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Ketidakleluasaan untuk tabel `sertifikat`
--
ALTER TABLE `sertifikat`
  ADD CONSTRAINT `fk_sertifikat_peserta` FOREIGN KEY (`peserta_id`) REFERENCES `peserta_detail` (`peserta_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `surat_balasan`
--
ALTER TABLE `surat_balasan`
  ADD CONSTRAINT `fk_balasan_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_balasan_permohonan` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`permohonan_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_log`
--
ALTER TABLE `user_log`
  ADD CONSTRAINT `user_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
