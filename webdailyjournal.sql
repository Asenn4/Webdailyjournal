-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Des 2025 pada 07.51
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webdailyjournal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `article`
--

CREATE TABLE `article` (
  `id` int(11) NOT NULL,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `article`
--

INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Ferrari', 'Scuderia Ferrari didirikan oleh Enzo Ferrari pada tahun 1929 dan mulai berpartisipasi di Formula 1 sejak musim perdana tahun 1950, menjadikannya tim tertua dan paling legendaris di ajang tersebut. Tim ini dikenal dengan mobil berwarna merah khas “Rosso Corsa” dan telah meraih banyak gelar juara dunia pembalap maupun konstruktor.', 'SF23.jpg', '2025-12-10 13:18:27', 'admin'),
(2, 'Mercedes', 'Tim Mercedes-AMG Petronas Formula One memulai debutnya di F1 pada tahun 1954 dan langsung meraih kesuksesan besar bersama Juan Manuel Fangio sebelum mundur pada 1955. Mereka kembali secara penuh pada tahun 2010 dan kemudian mendominasi era mesin hybrid sejak 2014, dipimpin oleh Lewis Hamilton dan Nico Rosberg, dengan meraih delapan gelar konstruktor beruntun hingga 2021.', 'W14.jpg', '2025-12-10 13:21:57', 'admin'),
(3, 'Red Bull', 'Tim Red Bull Racing masuk ke Formula 1 pada tahun 2005 setelah membeli tim Jaguar Racing. Dengan strategi agresif dan dukungan teknis kuat dari Adrian Newey, Red Bull cepat berkembang dan mendominasi era 2010–2013 bersama Sebastian Vettel dengan empat gelar juara dunia berturut-turut. Setelah sempat menurun, mereka kembali berjaya di era mesin hybrid lewat kehebatan Max Verstappen sejak 2021.', 'RB19.jpg', '2025-12-10 13:23:24', 'admin'),
(4, 'Mclaren', 'Tim McLaren didirikan pada tahun 1963 oleh Bruce McLaren dari Selandia Baru dan mulai berkompetisi di Formula 1 pada 1966. Tim ini mencapai kesuksesan besar pada era 1970–1990-an dengan pembalap legendaris seperti Ayrton Senna, Alain Prost, dan Mika Häkkinen. Dikenal sebagai salah satu tim tersukses di F1, McLaren telah meraih puluhan kemenangan Grand Prix dan beberapa gelar juara dunia konstruktor maupun pembalap.', 'MCL60.jpg', '2025-12-10 13:24:33', 'admin'),
(5, 'Williams', 'Tim Williams didirikan pada tahun 1977 oleh Sir Frank Williams dan insinyur Patrick Head, dan dengan cepat menjadi salah satu tim tersukses di Formula 1. Pada era 1980–1990-an, Williams mendominasi dengan meraih sembilan gelar konstruktor dan tujuh gelar pembalap melalui nama-nama besar seperti Nigel Mansell, Alain Prost, dan Damon Hill. Namun, sejak awal 2000-an, performa tim menurun, meski tetap dikenal sebagai simbol warisan teknik dan semangat balap Inggris.', 'FW45.jpg', '2025-12-10 13:25:19', 'admin'),
(0, 'jir', 'jirlah', '20251216192610.jpg', '2025-12-16 19:26:10', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
