-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2026 at 12:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `titikfakta`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `body` longtext NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `cover_caption` varchar(255) DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('draft','in_review','needs_revision','approved','scheduled','published','unpublished','archived','rejected') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `is_breaking` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `view_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `seo_title` varchar(65) DEFAULT NULL,
  `seo_desc` varchar(165) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `correction_note` text DEFAULT NULL,
  `revision_note` text DEFAULT NULL,
  `read_time_min` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `excerpt`, `body`, `cover_image`, `cover_caption`, `author_id`, `category_id`, `status`, `published_at`, `scheduled_at`, `is_breaking`, `is_featured`, `view_count`, `seo_title`, `seo_desc`, `canonical_url`, `correction_note`, `revision_note`, `read_time_min`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Komnas HAM: Serangan Air Keras terhadap Aktivis Kontras Andrie Yunus Terkoordinasi', 'kabar-terkini-seputar-nasional-laporan-1-1777249902843', 'Komisi Nasional Hak Asasi Manusia ( Komnas HAM ) mengungkap hasil investigasi kasus penyiraman air keras terhadap aktivis KontraS, Andrie Yunus pada 12 Maret 2026. Hasil investigasi menunjukkan adanya indikasi kuat serangan dilakukan secara terencana dan terkoordinasi.', '<p>Komisioner Pemantauan dan Penyelidikan Komnas HAM Saurlin P Siagian mengatakan, berdasarkan analisis rekaman CCTV dan keterangan saksi, pihaknya menemukan keterlibatan banyak orang dalam peristiwa tersebut. &ldquo;Setidaknya terdapat 14 orang yang saling terhubung,&rdquo; ujarnya saat konferensi persi di Kantor Komnas HAM, Senin (27/4/2026).</p>\r\n<p>Saurlin menambahkan, para pelaku diduga menggunakan identitas orang lain untuk registrasi nomor telepon guna menyamarkan jejak. &ldquo;Patut diduga juga para pelaku menggunakan identitas atas nama lain untuk meregistrasi nomor HP telepon selulernya, di antaranya menggunakan nama anak berusia 5 tahun, ibu rumah tangga, dan lansia guna menutup identitasnya. Nomor-nomor tersebut baru diaktifkan 1-2 hari sebelum peristiwa antara rentang 10 sampai 11 Maret,&rdquo; kata Saurlin. Komnas HAM juga menemukan indikasi penggunaan aset negara dalam operasi penyiraman air keras. Saurlin mengatakan, salah satu pelaku terkonfirmasi melakukan mobilitas dari sebuah rumah yang merupakan aset Kementerian Pertahanan (Kemhan).<br>&rdquo;Komnas HAM juga mengonfirmasi bahwa pelaku BHWC melakukan perjalanan pulang dan pergi dari sebuah rumah di Jalan Panglima Polim III Nomor 11 yang merupakan aset Kemenhan yang diperuntukkan untuk BAIS. Saksi-saksi yang berada di rumah tersebut menjadi bagian yang penting dalam kasus ini dan harus diselidiki lebih lanjut,\" paparnya<br>Menurut Saurlin, para terduga pelaku diduga membawa sejumlah barang yang mencurigakan berupa plastik kresek putih yang diduga digunakan untuk membawa botol berisi cairan air keras dan tas hitam yang diduga berisi alat pelacak atau penyadap. Ada pula terduga pelaku yang masih mengikuti korban ke RSUP Cipto Mangunkusumo pascaperistiwa serangan. Saurlin mengatakan dari sisi pola, Komnas HAM menilai serangan tidak bersifat spontan. &ldquo;Kami mengindikasikan pola serangan yang terencana dan terkoordinasi antar pelaku,&rdquo; ujar Saurlin.<br>Sementara itu, Ketua Komnas HAM, Anis Hidayah mengatakan, pihaknya menyimpulkan peristiwa tersebut sebagai pelanggaran HAM. \"Karena merupakan perbuatan kelompok aparat yang secara sengaja membatasi, mengurangi, dan atau mencabut HAM saudara Andrie Yunus yang dijamin oleh Undang-Undang Hak Asasi Manusia serta dikhawatirkan tidak akan memperoleh penyelesaian hukum yang adil dan benar berdasarkan mekanisme hukum yang berlaku,\" katanya. Anis menjelaskan, terdapat sejumlah pelanggaran, mulai dari hak bebas dari penyiksaan hingga hak atas keadilan. Selain itu, Anis menyoroti adanya intimidasi sebelum kejadian. &ldquo;Hal ini juga dapat berujung pada munculnya ketakutan atau efek jera bagi masyarakat sipil,&rdquo; katanya.<br><br></p>', 'articles/covers/TSFdvyLsltXHgZocOswiug6Fdd2bVoRySS4Znezy.png', NULL, 1, 1, 'published', '2026-04-21 16:31:42', NULL, 0, 0, 437, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-26 16:31:42', '2026-04-27 17:04:17', NULL),
(3, 'Rocky Gerung dan Syahganda Hadiri Pelantikan Menteri di Istana', 'kabar-terkini-seputar-politik-laporan-1-1777249902989', 'JAKARTA - Presiden Prabowo Subianto melantik menteri, wakil menteri, dan sejumlah pejabat lainya di Istana Kepresidenan pada Senin (27/4/2026) ini. Dalam pelantiikan tersebut, hadir pula tokoh yang dikenal kritis pada era Joko Widodo (Jokowi) yakni Rocky Gerung dan Syahganda Nainggolan .', '<p>Diketahui, menteri yang dilantik pada hari ini adalah Jumhur Hidayat. Dia menjadi Menteri Lingkungan Hidup menggantikan Hanif Faisol Nurofiq yang menempati jabatan baru sebagai Wakil Menteri Koordinator Bidang Pangan.<br>Berdasarkan pantauan, Jumhur terlihat ditemani pihak keluarga dan sejumlah aktivis. Mereka di antaranya Rocky Gerung dan Syahganda Nainggolan.<br>Rocky terlihat mengenakan batik berwarna cokelat, sementara Syahganda menggunakan kemeja batik. Seusai pelantikan, terlihat keduanya menyalami Presiden Prabowo Subianto dan Wakil Presiden Gibran Rakabuming Raka.<br>Pelantikan itu berdasarkan Keputusan Presiden (Keppres) RI Nomor Nomor 51/P, 52/P, 53/P, dan 50/PPA Tahun 2026 yang dibacakan oleh Deputi Bidang Administrasi Aparatur Kementerian Sekretariat Negara Nanik Purwanti.<br>Selain Jumhur dan Hanif, pejabat yang dilantik adalah M Qodari mengisi posisi Kepala Badan Komunikasi Pemerintah. Selanjutnya, Hasan Nasbi dilantik menjadi Penasihat Khusus Presiden Bidang Komunikasi, Abdul Kadir Karding menjadi Kepala Badan Karantina Indonesia, serta Dudung Abdurachman menjadi Kepala Staf Kepresidenan.<br><br></p>', 'articles/covers/otuLJEeo0syiggVSnsHfxl8OBrCt5TNwqmNQR0ZF.png', NULL, 1, 2, 'published', '2026-04-21 16:31:42', NULL, 0, 0, 375, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-26 16:31:42', '2026-04-27 17:18:32', NULL),
(5, 'Purbaya Prediksi IHSG Tembus 28.000 Meski Dibilang Gila', 'kabar-terkini-seputar-ekonomi-laporan-1-1777249902743', 'Jakarta - Menteri Keuangan (Menkeu) Purbaya Yudhi Sadewa menargetkan Indeks Harga Saham Gabungan (IHSG) bisa tembus 28.000 pada 2029-2030. Purbaya mengaku sempat dibilang gila karena proyeksi tersebut.', '<p>Alasan dia optimistis bisa IHSG bisa tembus 28.000 karena pertumbuhan ekonomi menjadi fondasi yang menggerakkan indeks saham Indonesia. Pemerintah juga terus melakukan ekspansi ekonomi yang mendorong pergerakan IHSG.<br><br>\"Saya selalu bilang, dari mulai titik terendah ekonomi sampai ujung dari masa ekspansi, itu bisa 4-5 kali. Let\'s say sekarang 7.000 lah. Ekspansi kita akan berlangsung sampai 2029-2030. Itu saya bilang bisa 4-5 kali, bisa lah 28 ribu paling sial. Mereka bilang, itu Purbaya gila,\" ungkap Purbaya dalam acara Program Investasi Terencana dan Berkala (PINTAR) Reksa Dana di Main Hall BEI, Senin (27/4/2026).<br>Secara historis, terang Purbaya, indeks saham tumbuh berkali lipat. Saat tahun 2002 IHSG sempat berada di level 200-an, kemudian naik pada 10 kali lipat pada tahun 2009 di posisi 2.500.<br><br>\"Coba kalau Anda lihat tahun 2002, kan indeksnya 200-an. 2009 udah berapa? 2.500. Hah 10 kali naiknya. Jadi itu bukan hal yang tidak mungkin kalau kita kembangkan pertumbuhan ekonomi yang baik dan itu pasti akan terjadi,\" imbuhnya.</p>\r\n<p>Dalam kesempatan yang sama, Menteri Koordinator Perekonomian Airlangga Hartarto mengatakan pasar modal domestik tumbuh empat kali lipat dalam kurun waktu sembilan tahun.<br><br>Purbaya menjelaskan, IHSG sempat berada di level 1.000 pada tahun 2004, kemudian naik menjadi 4.200 pada tahun 2013.<br><br>Selain itu, pertumbuhan pasar modal dapat terjadi dengan pesat bahkan hingga 20% pada periode tersebut. Namun saat terjadi COVID-19, pertumbuhan pasar modal RI berada di rentang 5-6%.<br><br>Airlangga menambahkan investor domestik secara keseluruhan tumbuh dengan baik, di mana sekitar 50% adalah pelaku investasi di pasar saham.<br><br>\"Kemudian kita lihat partisipasi investor, ini juga dalam negeri lebih baik dengan 50% di pasar saham,\" jelas Airlangga dalam sambutannya.<br><br></p>', 'articles/covers/7KyRq0XJ3B4cQeXr4A7f7FKsA4kJLHcD9MFZtZHB.png', NULL, 1, 3, 'published', '2026-04-20 16:31:42', NULL, 0, 0, 72, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-26 16:31:42', '2026-04-27 17:27:15', NULL),
(7, 'Korban kecelakaan kereta api di Bekasi dievakuasi ke RS', 'kabar-terkini-seputar-hukum-laporan-1-1777249902988', 'Bekasi (ANTARA) - Puluhan korban luka akibat kecelakaan antara KRL Commuter Line dengan kereta api jarak jauh Argo Bromo Anggrek di Stasiun Bekasi Timur pada Senin (27/4) malam dievakuasi ke rumah sakit terdekat.', '<p>Mereka dievakuasi dari KRL yang tertabrak ke lantai dua Stasiun Bekasi Timur untuk dibawa ke rumah sakit guna mendapatkan perawatan medis.</p>\r\n<p>\"Kejadiannya begitu cepat, kereta jarak jauh menabrak kami di KRL,\" kata seorang penumpang selamat, Andi (42) di lokasi, Senin.</p>\r\n<p>Dia mengaku kereta yang ditumpanginya tengah berhenti saat kejadian karena ada kendaraan roda empat yang mengalami mogok tepat di perlintasan kereta api dekat Stasiun Bekasi Timur.</p>\r\n<p>\"Yang ditabrak gerbong paling belakang, gerbong khusus wanita itu yang paling belakang,\" ujarnya.</p>\r\n<p>Petugas keamanan stasiun, damkar, tim medis, TNI dan Polri serta warga sekitar masih mengevakuasi korban yang masih terjebak di dalam gerbong KRL.</p>\r\n<p>\"Kejadiannya terjadi pukul 20.53 WIB. Kondisi penumpang KRL dari arah Stasiun Bekasi berhenti. Kemungkinan ada korban tewas, kebanyakan wanita,\" kata korban lain di lokasi.</p>', 'articles/covers/FzBdv0sYOi65Oc9h8wNMT0r5GJfoe0mSjFgF74Oi.png', NULL, 1, 4, 'published', '2026-04-20 16:31:42', NULL, 0, 0, 63, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-26 16:31:42', '2026-04-27 17:41:09', NULL),
(9, 'Meski Diblokade AS, Iran Bisa Kirim 4 Juta Barel Minyak Senilai Rp6,8 Triliun', 'kabar-terkini-seputar-internasional-laporan-1-1777249902288', 'TEHERAN - Iran masih mengirimkan minyak — bahkan di bawah blokade angkatan laut AS — melemahkan upaya Washington untuk memutus jalur pasokan energinya dan meredakan kekhawatiran akan guncangan pasokan global yang segera terjadi.', '<p style=\"text-align: left;\">Pelacak kapal tanker dan laporan media mengatakan Teheran telah memuat setidaknya 4,6 juta barel minyak mentah &mdash; senilai hampir USD400 juta atau senilai Rp6,8 triliun &mdash; di terminal ekspornya dalam beberapa hari terakhir, dengan empat juta barel lainnya tampaknya telah melewati garis blokade. Citra satelit yang dikutip oleh perusahaan pemantau menunjukkan beberapa kapal \"mematikan transponder\" untuk menghindari pengawasan dan mengirimkan kargo di luar zona terlarang. Dengan Iran yang berada di sepanjang pantai utara Selat Hormuz yang sempit, keunggulan geografisnya membuat penghindaran semacam itu lebih mudah.<br><br></p>\r\n<p style=\"text-align: left;\">Data tersebut menunjukkan jaringan ekspor yang lebih tangguh daripada yang diperkirakan pasar, bahkan ketika Amerika Serikat meningkatkan tekanan maritim di dalam dan sekitar Selat Hormuz &mdash; titik hambatan minyak paling penting di dunia. Bagi pasar, pesannya sederhana: guncangan pasokan yang dikhawatirkan belum terjadi &mdash; namun. Selat Hormuz, titik hambatan minyak utama dunia, tempat Iran berada di sepanjang pantai utara. Selat Hormuz, titik hambatan minyak utama dunia, tempat Iran berada di sepanjang pantai utara.<br>Pasar prediksi yang melacak peluang minyak mentah mencapai harga tertinggi sepanjang masa pada 30 April telah mendingin tajam, dengan peluang turun menjadi sekitar 1,1%, turun dari sekitar 2% hanya 24 jam sebelumnya. Para pedagang mengatakan pergeseran ini mencerminkan meningkatnya kepercayaan bahwa arus, meskipun terganggu, tidak runtuh. Reaksi ini diperkuat oleh kondisi perdagangan yang tipis, di mana taruhan yang relatif kecil dapat menggerakkan harga secara tajam. Namun arahnya jelas &mdash; sentimen telah melunak seiring dengan semakin banyaknya bukti bahwa barel minyak Iran masih sampai ke pasar. Namun, ketahanan itu beriringan dengan risiko geopolitik yang meningkat. Menteri Luar Negeri Oman, Badr Al Busaidi, menyerukan diplomasi berkelanjutan untuk melindungi kebebasan navigasi, menekankan bahwa negara-negara regional berbagi tanggung jawab untuk menjaga jalur pelayaran utama tetap terbuka dan mengamankan pembebasan pelaut yang ditahan. Utusan Rusia untuk organisasi internasional di Wina, Mikhail Ulyanov, juga mengkritik pendekatan Washington, mengatakan ancaman kekerasan dan sanksi yang lebih ketat sama dengan \"pemerasan, ultimatum, dan tenggat waktu.\" Dalam sebuah unggahan di X, Ulyanov mengatakan AS sering bernegosiasi &ldquo;dari posisi yang kuat,&rdquo; tetapi berpendapat bahwa &ldquo;skema ini tidak berhasil dengan Iran,&rdquo; mendesak Washington untuk menghilangkan unsur-unsur paksaan dari pendiriannya. Teheran telah menggabungkan manuver ekspornya dengan peringatan keras. Seorang pejabat senior Iran mengatakan bahwa kerusakan apa pun pada infrastruktur minyaknya akan memicu respons yang tidak proporsional terhadap negara-negara yang mendukung tindakan tersebut. &ldquo;Perhitungan kami berbeda; Satu sumur minyak sama dengan empat sumur minyak,&rdquo; katanya &mdash; sebuah sinyal bahwa eskalasi dapat dengan cepat meluas melampaui kebuntuan saat ini.</p>', 'articles/covers/QAf2v0ob9FmTyUBEUsf4qXgBWqbNizE7U9menbE4.png', NULL, 1, 5, 'published', '2026-04-26 16:31:42', NULL, 0, 0, 294, NULL, NULL, NULL, NULL, NULL, 3, '2026-04-26 16:31:42', '2026-04-27 17:37:39', NULL),
(11, 'Produksi chip Samsung alami penurunan imbas aksi mogok kerja', 'kabar-terkini-seputar-teknologi-laporan-1-1777249902830', 'Jakarta (ANTARA) - Produksi chip Samsung dilaporkan berkurang imbas aksi mogok kerja yang dilakukan lebih dari 40.000 pekerja perusahaan di kompleks pabrik semikonduktor di Pyeongtaek, Korea Selatan sejak awal pekan lalu.', '<p>Dilansir dari Sam Mobile pada Senin, aksi mogok kerja tersebut menyebabkan penurunan signifikan pada produksi&nbsp;<em>chip</em>&nbsp;semikonduktor Samsung.</p>\r\n<p>Serikat pekerja menyatakan produksi&nbsp;<em>foundry</em>&nbsp;turun sekitar 58 persen, sementara produksi&nbsp;<em>chip</em>&nbsp;memori berkurang 18 persen selama shift malam pada Kamis (23/4) waktu setempat.</p>\r\n<p>Para pekerja yang ikut aksi tidak masuk pada jadwal kerja malam mulai Kamis pukul 22.00 hingga Jumat (24/4) pagi pukul 06.00.</p>\r\n<p>Serikat pekerja menuntut kenaikan upah serta penghapusan batasan bonus pada skema upah berdasarkan kinerja.</p>\r\n<p>Selain itu, serikat pekerja juga meminta sekitar 15 persen laba operasional dialokasikan sebagai bonus kinerja bagi pekerja yang tergabung dalam serikat.</p>\r\n<p>Pabrik semikonduktor Samsung diketahui beroperasi 24 jam sehari dengan sistem tiga shift, sehingga gangguan pada satu shift akan cukup berdampak terhadap proses produksi.</p>\r\n<p>Aksi mogok kerja itu terjadi di tengah tingginya permintaan&nbsp;<em>chip</em>&nbsp;global, ketika Samsung tengah berupaya meningkatkan pasokan untuk memenuhi kebutuhan pasar.</p>\r\n<p>Hingga kini manajemen perusahaan masih melakukan negosiasi dengan serikat pekerja, meski belum tercapai kesepakatan antara kedua pihak.</p>', 'articles/covers/R7OBD6q9dYDvwXAQrOkaDg2hgjVYIDf20tignWxd.png', NULL, 1, 6, 'published', '2026-04-22 16:31:42', NULL, 0, 0, 404, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-26 16:31:42', '2026-04-27 17:40:59', NULL),
(13, 'Modric Retak Tulang Pipi, Bagaimana Kans Main di Piala Dunia 2026?', 'kabar-terkini-seputar-olahraga-laporan-1-1777249902243', 'Milan - Gelandang AC Milan Luka Modric telah menjalani operasi usai berbenturan kepala dengan gelandang Juventus Manuel Locatelli dalam duel di Serie A akhir pekan lalu. Tulang pipinya retak akibat insiden itu.', '<p>Pada laga yang berakhir imbang tanpa gol di San Siro itu, Modric dan Locatelli terkapar usai terlibat duel udara di babak kedua. Keduanya sempat mendapat perawatan di lapangan, namun hanya Locatelli yang bisa lanjut bermain.<br><br>Modric, yang harus ditarik keluar menyusul insiden tersebut, akhirnya harus naik meja operasi pada Senin (27/4/2026). Akun media sosial resmi Federasi Sepakbola Kroasia (HNS) mengumumkan bahwa operasinya berjalan sukses.<br>Belum diketahui apakah Modric bisa tampil dalam empat laga sisa Milan di Serie A musim ini. Tim asuhan Massimiliano Allegri masih berburu tiket ke Liga Champions musim depan.<br>Namun pelatih Timnas Kroasia Zlatko Dalic optimis Modric bisa pulih tepat waktu untuk Piala Dunia 2026. Sang gelandang veteran masih menjadi bagian penting dalam skuad Vatreni.<br>\"Saya sudah berbicara dengan Luka, dan mendoakan agar operasinya berjalan sukses dan pemulihannya cepat dan lancar. Saya yakin dia akan melakukan segala upaya untuk siap menghadapi Piala Dunia, dan kami akan memberikan dukungan penuh,\" ujar Dalic.<br><br>\"Saya yakin pemulihannya akan berjalan sesuai rencana dan Luka, sebagai kapten tim, akan memimpin kami di ajang besar berikutnya di musim panas ini,\" jelas Dalic.<br><br></p>', 'articles/covers/PbuRJEoPaghi61LO75ebblUM8cyWMrOuuvyyNAXk.png', NULL, 1, 7, 'published', '2026-04-21 16:31:42', NULL, 0, 0, 36, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-26 16:31:42', '2026-04-27 17:45:06', NULL),
(15, '6 Jenis Keragaman Budaya di Indonesia dan Faktor yang Memengaruhinya', 'kabar-terkini-seputar-sosial-budaya-laporan-1-1777249902286', 'Solo - Indonesia merupakan negara yang sangat kaya. Tidak hanya alamnya, budaya Indonesia juga begitu kaya dan beragam. Bahkan ada begitu banyak jenis keragaman budaya di Indonesia yang mungkin belum kita ketahui sebelumnya.', '<p>Meski ada begitu banyak budaya yang berbeda, masyarakat di Indonesia hidup dalam kerukunan. Ini sejalan dengan semboyan kita, yaitu Bhinneka Tunggal Ika, meski berbeda-beda tetapi tetap satu.<br><br>Mari kenali berbagai keragaman budaya di Indonesia dengan menyimak penjelasan lengkap berikut ini!<br>1. Tarian Daerah<br>Indonesia memiliki beragam tarian daerah dari berbagai suku bangsa di seluruh wilayahnya. Setiap tarian daerah memiliki ciri khas dan keunikan sendiri yang membuatnya berbeda dengan tarian daerah atau suku lain.</p>\r\n<p>2. Alat Musik Tradisional<br>Alat musik tradisional adalah alat musik yang diciptakan di wilayah tertentu dan diwariskan secara turun-temurun. Umumnya, alat musik tradisional berperan sebagai pengiring dalam tarian atau lagu daerah. Di bawah ini terdapat beberapa contoh alat musik tradisional dari berbagai wilayah di Indonesia.</p>\r\n<p>3. Lagu Daerah<br>Tidak hanya tarian dan alat musik, lagu daerah juga menjadi bentuk keragaman budaya di Indonesia. Umumnya, lagu daerah ini dibuat dengan bahasa daerah setempat. Berikut ini adalah beberapa contohnya:</p>\r\n<p>4. Rumah Adat<br>Rumah adat adalah bangunan dengan ciri khas tertentu yang digunakan sebagai tempat hunian suatu suku bangsa. Pembangunan rumah adat suatu provinsi disesuaikan dengan keadaan geografis provinsi tersebut. Mari simak beberapa jenis rumah adat yang terdapat di wilayah Indonesia berikut ini.</p>\r\n<p>5. Pakaian Adat<br>Indonesia juga memiliki keragaman dalam hal pakaian adat. Beberapa pakaian adat di Indonesia dapat kita lihat di bawah ini.</p>\r\n<p>6. Sistem Kekerabatan<br>Jenis keragaman budaya di Indonesia tidak hanya berupa kesenian, rumah, maupun pakaian. Jenis keragaman budaya yang terakhir adalah sistem kekerabatan.<br><br>Sistem kekerabatan itu kayak kelompok-kelompok sosial keluarga gitu, yang punya hubungan darah seperti ayah, ibu, kakek, nenek, paman, dan bibi. Nah, di Indonesia, ada beberapa jenis sistem kekerabatan yang dipakai sama suku-suku.<br><br><br><br><br><br><br></p>', 'articles/covers/vDjZaEJK7yUfEcY0Nxzum9cC8mwcTDPKqomhAqx8.png', NULL, 1, 8, 'published', '2026-04-24 16:31:42', NULL, 0, 0, 301, NULL, NULL, NULL, NULL, NULL, 2, '2026-04-26 16:31:42', '2026-04-27 17:50:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `article_revisions`
--

CREATE TABLE `article_revisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `changed_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `article_tags`
--

CREATE TABLE `article_tags` (
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_tags`
--

INSERT INTO `article_tags` (`article_id`, `tag_id`) VALUES
(1, 1),
(7, 5),
(9, 3),
(13, 8);

-- --------------------------------------------------------

--
-- Table structure for table `article_views`
--

CREATE TABLE `article_views` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `ip_hash` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `target_type` varchar(50) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `slot` enum('leaderboard','rectangle','billboard','mobile_sticky','infeed_1','infeed_2') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `click_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `breaking_news`
--

CREATE TABLE `breaking_news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('titikfakta-cache-global_categories', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:6:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:1;s:4:\"name\";s:8:\"Nasional\";s:4:\"slug\";s:8:\"nasional\";s:9:\"parent_id\";N;s:11:\"description\";s:25:\"Berita nasional Indonesia\";s:5:\"color\";s:7:\"#c0392b\";s:5:\"order\";i:1;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:1;s:4:\"name\";s:8:\"Nasional\";s:4:\"slug\";s:8:\"nasional\";s:9:\"parent_id\";N;s:11:\"description\";s:25:\"Berita nasional Indonesia\";s:5:\"color\";s:7:\"#c0392b\";s:5:\"order\";i:1;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:9:\"parent_id\";i:3;s:11:\"description\";i:4;s:5:\"color\";i:5;s:5:\"order\";i:6;s:9:\"is_active\";i:7;s:9:\"seo_title\";i:8;s:8:\"seo_desc\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:2;s:4:\"name\";s:7:\"Politik\";s:4:\"slug\";s:7:\"politik\";s:9:\"parent_id\";N;s:11:\"description\";s:31:\"Berita politik dan pemerintahan\";s:5:\"color\";s:7:\"#2980b9\";s:5:\"order\";i:2;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:2;s:4:\"name\";s:7:\"Politik\";s:4:\"slug\";s:7:\"politik\";s:9:\"parent_id\";N;s:11:\"description\";s:31:\"Berita politik dan pemerintahan\";s:5:\"color\";s:7:\"#2980b9\";s:5:\"order\";i:2;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:9:\"parent_id\";i:3;s:11:\"description\";i:4;s:5:\"color\";i:5;s:5:\"order\";i:6;s:9:\"is_active\";i:7;s:9:\"seo_title\";i:8;s:8:\"seo_desc\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:3;s:4:\"name\";s:7:\"Ekonomi\";s:4:\"slug\";s:7:\"ekonomi\";s:9:\"parent_id\";N;s:11:\"description\";s:25:\"Berita ekonomi dan bisnis\";s:5:\"color\";s:7:\"#27ae60\";s:5:\"order\";i:3;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:3;s:4:\"name\";s:7:\"Ekonomi\";s:4:\"slug\";s:7:\"ekonomi\";s:9:\"parent_id\";N;s:11:\"description\";s:25:\"Berita ekonomi dan bisnis\";s:5:\"color\";s:7:\"#27ae60\";s:5:\"order\";i:3;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:9:\"parent_id\";i:3;s:11:\"description\";i:4;s:5:\"color\";i:5;s:5:\"order\";i:6;s:9:\"is_active\";i:7;s:9:\"seo_title\";i:8;s:8:\"seo_desc\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:4;s:4:\"name\";s:5:\"Hukum\";s:4:\"slug\";s:5:\"hukum\";s:9:\"parent_id\";N;s:11:\"description\";s:26:\"Berita hukum dan peradilan\";s:5:\"color\";s:7:\"#8e44ad\";s:5:\"order\";i:4;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:4;s:4:\"name\";s:5:\"Hukum\";s:4:\"slug\";s:5:\"hukum\";s:9:\"parent_id\";N;s:11:\"description\";s:26:\"Berita hukum dan peradilan\";s:5:\"color\";s:7:\"#8e44ad\";s:5:\"order\";i:4;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:9:\"parent_id\";i:3;s:11:\"description\";i:4;s:5:\"color\";i:5;s:5:\"order\";i:6;s:9:\"is_active\";i:7;s:9:\"seo_title\";i:8;s:8:\"seo_desc\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:5;s:4:\"name\";s:13:\"Internasional\";s:4:\"slug\";s:13:\"internasional\";s:9:\"parent_id\";N;s:11:\"description\";s:18:\"Berita mancanegara\";s:5:\"color\";s:7:\"#e67e22\";s:5:\"order\";i:5;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:5;s:4:\"name\";s:13:\"Internasional\";s:4:\"slug\";s:13:\"internasional\";s:9:\"parent_id\";N;s:11:\"description\";s:18:\"Berita mancanegara\";s:5:\"color\";s:7:\"#e67e22\";s:5:\"order\";i:5;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:9:\"parent_id\";i:3;s:11:\"description\";i:4;s:5:\"color\";i:5;s:5:\"order\";i:6;s:9:\"is_active\";i:7;s:9:\"seo_title\";i:8;s:8:\"seo_desc\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:6;s:4:\"name\";s:9:\"Teknologi\";s:4:\"slug\";s:9:\"teknologi\";s:9:\"parent_id\";N;s:11:\"description\";s:28:\"Berita teknologi dan digital\";s:5:\"color\";s:7:\"#16a085\";s:5:\"order\";i:6;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:6;s:4:\"name\";s:9:\"Teknologi\";s:4:\"slug\";s:9:\"teknologi\";s:9:\"parent_id\";N;s:11:\"description\";s:28:\"Berita teknologi dan digital\";s:5:\"color\";s:7:\"#16a085\";s:5:\"order\";i:6;s:9:\"is_active\";i:1;s:9:\"seo_title\";N;s:8:\"seo_desc\";N;s:10:\"created_at\";s:19:\"2026-04-24 02:22:47\";s:10:\"updated_at\";s:19:\"2026-04-24 02:22:47\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:1:{s:9:\"is_active\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:9:\"parent_id\";i:3;s:11:\"description\";i:4;s:5:\"color\";i:5;s:5:\"order\";i:6;s:9:\"is_active\";i:7;s:9:\"seo_title\";i:8;s:8:\"seo_desc\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1777292100),
('titikfakta-cache-global_settings', 'a:9:{s:9:\"site_name\";s:10:\"TitikFakta\";s:12:\"site_tagline\";s:30:\"Berita Tepat, Fakta Terpercaya\";s:10:\"site_email\";s:21:\"redaksi@titikfakta.id\";s:10:\"site_phone\";s:15:\"+62 83131991015\";s:12:\"site_address\";s:27:\"Kalimantan Timur, Indonesia\";s:15:\"seo_description\";s:32:\"Portal berita digital terpercaya\";s:12:\"seo_keywords\";s:33:\"berita, fakta, indonesia, terkini\";s:17:\"articles_per_page\";s:2:\"15\";s:15:\"breaking_active\";s:1:\"1\";}', 1777344828);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `order` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `seo_title` varchar(65) DEFAULT NULL,
  `seo_desc` varchar(165) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `color`, `order`, `is_active`, `seo_title`, `seo_desc`, `created_at`, `updated_at`) VALUES
(1, 'Nasional', 'nasional', NULL, 'Berita nasional Indonesia', '#c0392b', 1, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(2, 'Politik', 'politik', NULL, 'Berita politik dan pemerintahan', '#2980b9', 2, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(3, 'Ekonomi', 'ekonomi', NULL, 'Berita ekonomi dan bisnis', '#27ae60', 3, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(4, 'Hukum', 'hukum', NULL, 'Berita hukum dan peradilan', '#8e44ad', 4, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(5, 'Internasional', 'internasional', NULL, 'Berita mancanegara', '#e67e22', 5, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(6, 'Teknologi', 'teknologi', NULL, 'Berita teknologi dan digital', '#16a085', 6, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(7, 'Olahraga', 'olahraga', NULL, 'Berita olahraga', '#f39c12', 7, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(8, 'Sosial Budaya', 'sosial-budaya', NULL, 'Berita sosial dan budaya', '#d35400', 8, 1, NULL, NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uploader_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `disk` varchar(20) NOT NULL DEFAULT 'public',
  `size` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `alt_text` varchar(255) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_23_050846_create_roles_table', 1),
(5, '2026_04_23_050847_create_permissions_table', 1),
(6, '2026_04_23_050848_create_role_permissions_table', 1),
(7, '2026_04_23_050849_add_role_to_users_table', 1),
(8, '2026_04_23_050850_create_categories_table', 1),
(9, '2026_04_23_050851_create_tags_table', 1),
(10, '2026_04_23_050852_create_media_table', 1),
(11, '2026_04_23_050853_create_articles_table', 1),
(12, '2026_04_23_050854_create_article_tags_table', 1),
(13, '2026_04_23_050855_create_article_revisions_table', 1),
(14, '2026_04_23_050856_create_article_views_table', 1),
(15, '2026_04_23_050857_create_banners_table', 1),
(16, '2026_04_23_050858_create_trending_topics_table', 1),
(17, '2026_04_23_050859_create_breaking_news_table', 1),
(18, '2026_04_23_050900_create_pages_table', 1),
(19, '2026_04_23_050902_create_audit_logs_table', 1),
(20, '2026_04_23_050903_create_settings_table', 1),
(21, '2026_04_23_060000_add_color_to_categories_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `body` longtext DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `seo_title` varchar(65) DEFAULT NULL,
  `seo_desc` varchar(165) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `module` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super_admin', 'Akses penuh ke seluruh sistem', '2026-04-23 18:22:46', '2026-04-23 18:22:46'),
(2, 'Admin', 'admin', 'Manajemen konten dan pengguna', '2026-04-23 18:22:46', '2026-04-23 18:22:46'),
(3, 'Editor', 'editor', 'Review dan publikasi artikel', '2026-04-23 18:22:46', '2026-04-23 18:22:46'),
(4, 'Journalist', 'journalist', 'Menulis dan mengedit artikel sendiri', '2026-04-23 18:22:46', '2026-04-23 18:22:46'),
(5, 'Contributor', 'contributor', 'Mengirim artikel untuk direview', '2026-04-23 18:22:46', '2026-04-23 18:22:46');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2Lz5pach1GMMX5ALYJkqaxBpzmtNa7nqISYo7v2Q', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOHVIV1N0OWZkWldNam1EU0w2d1NTaDVtWmt6Z2hMNTBVOVZUSTRpQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1777343221);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'TitikFakta', 'general', '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(2, 'site_tagline', 'Berita Tepat, Fakta Terpercaya', 'general', '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(3, 'site_email', 'redaksi@titikfakta.id', 'general', '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(4, 'site_phone', '+62 83131991010', 'general', '2026-04-23 18:22:47', '2026-04-27 06:47:33'),
(5, 'site_address', 'Kalimantan Timur, Indonesia', 'general', '2026-04-23 18:22:47', '2026-04-27 06:47:33'),
(6, 'seo_description', 'Portal berita digital terpercaya', 'seo', '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(7, 'seo_keywords', 'berita, fakta, indonesia, terkini', 'seo', '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(8, 'articles_per_page', '15', 'content', '2026-04-23 18:22:47', '2026-04-27 06:46:57'),
(9, 'breaking_active', '1', 'content', '2026-04-23 18:22:47', '2026-04-23 18:22:47');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Berita Terkini', 'berita-terkini', NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(2, 'Fakta', 'fakta', NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(3, 'Eksklusif', 'eksklusif', NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(4, 'Investigasi', 'investigasi', NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(5, 'Viral', 'viral', NULL, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(6, 'Hot', 'hot', NULL, '2026-04-27 06:50:54', '2026-04-27 06:50:54'),
(8, 'Piala dunia 2026', 'piala-dunia-2026', NULL, '2026-04-27 17:45:06', '2026-04-27 17:45:06');

-- --------------------------------------------------------

--
-- Table structure for table `trending_topics`
--

CREATE TABLE `trending_topics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `order` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trending_topics`
--

INSERT INTO `trending_topics` (`id`, `label`, `link_url`, `order`, `is_active`, `expires_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Pembangunan IKN', '/kategori/nasional', 1, 1, NULL, 1, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(2, 'Ekonomi RI 2025', '/kategori/ekonomi', 2, 1, NULL, 1, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(3, 'Revolusi AI', '/kategori/teknologi', 3, 1, NULL, 1, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(4, 'KTT G20', '/kategori/internasional', 4, 1, NULL, 1, '2026-04-23 18:22:47', '2026-04-23 18:22:47'),
(5, 'Garuda Mendunia', '/kategori/olahraga', 5, 1, NULL, 1, '2026-04-23 18:22:47', '2026-04-23 18:22:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `social_twitter` varchar(255) DEFAULT NULL,
  `social_instagram` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `slug`, `email`, `role_id`, `avatar`, `bio`, `social_twitter`, `social_instagram`, `is_active`, `last_login_at`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Anggie', 'anggie', 'admin@titikfakta.id', 1, NULL, NULL, NULL, NULL, 1, '2026-04-27 16:54:41', NULL, '$2y$12$Kg4PZMPg7WpMxGMp36yWg.eAFBVjkX/Cp82CJCx4ObOp7byB7mOXO', '9yqOp5KX9g0k4HVQQKBjsm3sxdHc4UpsXXpzWfRbteJvL9Xjnno2omHfYNUi', '2026-04-23 18:22:47', '2026-04-27 18:21:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_status_index` (`status`),
  ADD KEY `articles_published_at_index` (`published_at`),
  ADD KEY `articles_author_id_index` (`author_id`),
  ADD KEY `articles_category_id_index` (`category_id`);
ALTER TABLE `articles` ADD FULLTEXT KEY `articles_title_body_fulltext` (`title`,`body`);

--
-- Indexes for table `article_revisions`
--
ALTER TABLE `article_revisions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_revisions_article_id_foreign` (`article_id`),
  ADD KEY `article_revisions_changed_by_foreign` (`changed_by`);

--
-- Indexes for table `article_tags`
--
ALTER TABLE `article_tags`
  ADD PRIMARY KEY (`article_id`,`tag_id`),
  ADD KEY `article_tags_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `article_views`
--
ALTER TABLE `article_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_views_article_id_index` (`article_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_index` (`user_id`),
  ADD KEY `audit_logs_target_type_target_id_index` (`target_type`,`target_id`),
  ADD KEY `audit_logs_created_at_index` (`created_at`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `breaking_news`
--
ALTER TABLE `breaking_news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `breaking_news_article_id_foreign` (`article_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_uploader_id_foreign` (`uploader_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Indexes for table `trending_topics`
--
ALTER TABLE `trending_topics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trending_topics_created_by_foreign` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_slug_unique` (`slug`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `article_revisions`
--
ALTER TABLE `article_revisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `article_views`
--
ALTER TABLE `article_views`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `breaking_news`
--
ALTER TABLE `breaking_news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `trending_topics`
--
ALTER TABLE `trending_topics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `article_revisions`
--
ALTER TABLE `article_revisions`
  ADD CONSTRAINT `article_revisions_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_revisions_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `article_tags`
--
ALTER TABLE `article_tags`
  ADD CONSTRAINT `article_tags_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_tags_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `article_views`
--
ALTER TABLE `article_views`
  ADD CONSTRAINT `article_views_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `breaking_news`
--
ALTER TABLE `breaking_news`
  ADD CONSTRAINT `breaking_news_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_uploader_id_foreign` FOREIGN KEY (`uploader_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trending_topics`
--
ALTER TABLE `trending_topics`
  ADD CONSTRAINT `trending_topics_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
