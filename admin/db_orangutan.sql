-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Jun 19, 2026 at 01:47 PM
-- Server version: 11.8.5-MariaDB
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_orangutan`
--

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int(11) NOT NULL,
  `halaman` varchar(50) DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `isi` longtext DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `halaman`, `judul`, `deskripsi`, `isi`, `gambar`) VALUES
(1, 'index', 'Awal Kehidupan Orang Utan', 'Jejak Orangutan di Sumatera dan Kalimantan', 'Orangutan adalah primata besar yang telah berevolusi selama jutaan tahun dan kini hanya bertahan di hutan tropis Sumatera dan Kalimantan. Fosil menunjukkan bahwa nenek moyang mereka dahulu tersebar luas di Asia, namun perubahan lingkungan dan aktivitas manusia menyebabkan populasi mereka menyusut drastis.\r\n\r\nDi Indonesia, terdapat tiga spesies utama:\r\n- Orangutan Sumatera (Pongo abelii)\r\n- Orangutan Kalimantan (Pongo pygmaeus)\r\n- Orangutan Tapanuli (Pongo tapanuliensis)\r\n\r\nSpesies Tapanuli yang ditemukan pada tahun 2017 merupakan salah satu kera besar paling langka di dunia.\r\n\r\nPeran dalam Ekosistem\r\n\r\nKehidupan orangutan sangat bergantung pada hutan hujan tropis. Mereka membangun sarang di pepohonan setiap malam dan berpindah tempat untuk mencari makanan seperti buah, daun, dan serangga.\r\n\r\nSebagai penyebar biji, orangutan berperan penting dalam menjaga regenerasi hutan. Mereka dikenal sebagai arsitek hutan karena membantu menjaga keseimbangan ekosistem.\r\n\r\nKeberadaan orangutan bukan sekadar bagian dari satwa liar, tetapi juga komponen penting dalam sistem ekologis yang mendukung kehidupan manusia. Melindungi orang utan berarti menjaga keseimbangan alam dan masa depan lingkungan.\r\n\r\nMenjaga hutan berarti menjaga kehidupan.', 'orangutan2.jpeg'),
(2, 'index', 'Ancaman dan Perubahan', 'Dari Hutan Luas ke Ancaman Kepunahan', 'Dalam satu abad terakhir, populasi orangutan mengalami penurunan drastis. Deforestasi akibat ekspansi perkebunan kelapa sawit, pertambangan, dan kebakaran hutan mengakibatkan hilangnya habitat alami.\r\n\r\nFragmentasi hutan membuat orang utan terisolasi dalam kantong kecil yang tidak cukup untuk menopang populasi jangka panjang. Selain itu, perburuan ilegal menjadi ancaman serius, di mana bayi orangutan sering diperdagangkan setelah induknya dibunuh.\r\n\r\nPerubahan iklim juga memperburuk kondisi dengan mengganggu ketersediaan makanan dan keseimbangan ekosistem hutan.\r\n\r\nDampak Utama:\r\n- Hilangnya habitat alami\r\n- Menurunnya populasi secara drastis\r\n- Terputusnya keseimbangan ekosistem\r\n- Meningkatnya risiko kepunahan\r\n\r\nData IUCN menunjukkan bahwa ketiga spesies orangutan kini berstatus Critically Endangered. Ancaman ini bukan hanya berdampak pada satu spesies, tetapi juga pada fungsi ekologis penting yang menjaga keseimbangan hutan tropis.\r\n\r\nSituasi ini menunjukkan betapa besar pengaruh aktivitas manusia terhadap lingkungan. Oleh karena itu, upaya konservasi bukan lagi pilihan, melainkan kebutuhan mendesak untuk menjaga keberlangsungan ekosistem yang menjadi paru-paru dunia.\r\n\r\nSelamatkan habitat, selamatkan kehidupan.', 'hutan.jpeg'),
(3, 'index', 'Perlindungan dan Harapan', 'Konservasi: Menyelamatkan Masa Depan Orangutan', 'Upaya konservasi orangutan dilakukan melalui berbagai strategi, seperti rehabilitasi di pusat perawatan seperti Orangutan Care Center and Quarantine (OCCQ) di Kalimantan, pelepasliaran ke hutan lindung, serta kampanye edukasi masyarakat.\r\n\r\nKolaborasi antara pemerintah, NGO, akademisi, dan komunitas lokal menjadi kunci keberhasilan. Program konservasi tidak hanya berfokus pada penyelamatan individu, tetapi juga mencakup:\r\n\r\n- Pemulihan habitat alami\r\n- Penegakan hukum terhadap perburuan liar\r\n- Peningkatan kesadaran masyarakat\r\n\r\nKeberhasilan konservasi ditandai dengan meningkatnya kesadaran masyarakat serta kelahiran orangutan di suaka margasatwa. Generasi muda kini mulai menunjukkan kepedulian terhadap isu lingkungan dan satwa liar.\r\n\r\nDengan dukungan global, orangutan dapat terus menjadi simbol hutan tropis Indonesia dan bukti bahwa manusia mampu memperbaiki kesalahan masa lalu.\r\n\r\nMeskipun ancaman masih ada, harapan tetap hidup selama ada komitmen bersama untuk menjaga keberlangsungan spesies dan ekosistemnya.\r\n\r\nHarapan ada di tangan kita semua.', 'orangutan3.png'),
(4, 'index', 'Tentang Orangutan Haven', 'Sejarah, tujuan, dan partner konservasi', 'Orangutan Haven adalah proyek yang dipromosikan oleh YEL (Yayasan Ekosistem Lestari), sebuah organisasi nirlaba yang telah berkolaborasi selama lebih dari 20 tahun dan mengembangkan proyek-proyek di Sumatera untuk melindungi orangutan dan ekosistem alami.\r\n\r\nSaat ini, sudah ada 6 orangutan yang tinggal di Suaka Orangutan. Mereka pernah menjadi korban pelecehan dan kekerasan di masa lalu, tetapi telah memulai kehidupan baru mereka di rumah permanen mereka.\r\n\r\nKami juga bekerja sama erat dengan SOCP (Program Konservasi Orangutan Sumatera), yang bertujuan untuk melindungi orangutan di alam liar di sekitar Sumatera Utara.\r\n\r\nSejarah:\r\nProyek ini dimulai pada tahun 2017 sebagai tempat perlindungan bagi orangutan yang tidak dapat dilepasliarkan ke alam.\r\n\r\nTujuan dan Peran:\r\nTujuan utama kami adalah meningkatkan kesadaran masyarakat terhadap pentingnya menjaga satwa liar dan lingkungan.\r\n\r\nHabitat dan Fasilitas:\r\nOrangutan Haven menyediakan lingkungan buatan yang dirancang menyerupai habitat aslinya, lengkap dengan tower, pohon tinggi, tali, dan jaring-jaring.\r\n\r\nManajemen Nutrisi:\r\nPemberian pakan dilakukan secara terukur untuk menjaga kesehatan dan mencegah obesitas.\r\n\r\nPartner:\r\n- Yayasan Ekosistem Lestari (YEL)\r\n- Program Konservasi Orangutan Sumatera (SOCP)\r\n- PanEco Foundation\r\n- Proyek Kopi Orang-Utan\r\n\r\nVisi:\r\nKami membayangkan dunia yang berlandaskan rasa hormat, perlindungan, dan kepedulian terhadap orangutan dan lingkungan.\r\n\r\nLindungi Alam, Jaga Kehidupan.', 'tentang.png'),
(5, 'lingkungan', 'Rumah dan Penopang Kehidupan Orang Utan', 'Habitat Orangutan', 'Hutan tropis Sumatera dan Kalimantan adalah salah satu ekosistem paling kompleks di dunia, dengan lapisan kanopi yang rapat, keanekaragaman tumbuhan, dan siklus air yang menjaga keseimbangan kehidupan. Bagi orang utan, hutan bukan sekadar tempat tinggal, melainkan ruang hidup yang membentuk perilaku dan evolusi mereka. Orang utan lebih banyak beraktivitas di kanopi, memanfaatkan pohon tinggi untuk mencari buah, daun, dan serangga. Setiap malam mereka membangun sarang baru di pepohonan, sebuah kebiasaan yang menunjukkan betapa eratnya hubungan mereka dengan lingkungan hutan.\r\n\r\nSecara ekologis, orang utan berperan sebagai seed disperser atau penyebar biji. Buah yang mereka konsumsi akan tersebar melalui pergerakan mereka, membantu regenerasi pohon dan menjaga siklus hutan tetap hidup. Tanpa orang utan, banyak jenis pohon akan kesulitan berkembang biak, sehingga keseimbangan ekosistem bisa terganggu. Oleh karena itu, orang utan sering disebut sebagai arsitek hutan yang memastikan kelestarian ekosistem tropis.\r\n\r\nNamun, lingkungan hutan tropis kini menghadapi tekanan besar. Deforestasi untuk perkebunan kelapa sawit, penebangan liar, dan kebakaran hutan mengurangi luas habitat alami. Fragmentasi hutan membuat populasi orang utan terisolasi, sehingga sulit mencari pasangan dan mempertahankan keberlangsungan generasi. Perubahan iklim juga mengganggu pola musim, memengaruhi ketersediaan buah, dan menambah risiko kelaparan.', 'hutan.jpeg'),
(6, 'lingkungan', 'Peran dalam Ekosistem Orangutan', 'Peran Ekosistem', 'Orang utan bukan sekadar penghuni hutan, melainkan arsitek ekosistem. Dengan memakan buah dan menyebarkan biji, mereka membantu regenerasi pohon dan menjaga siklus kehidupan hutan. Pergerakan orang utan dari satu pohon ke pohon lain memastikan keanekaragaman tumbuhan tetap terjaga.\r\n\r\nOrangutan bukan hanya penghuni hutan, tetapi juga penjaga keseimbangan alam.\r\n\r\nPenyebaran biji oleh orangutan berkontribusi terhadap tumbuhnya generasi pohon baru. Mereka sering disebut petani hutan karena melalui kotoran dan sisa makanan, biji-bijian tersebar hingga ke area yang jauh, membantu hutan melakukan regenerasi secara alami.\r\n\r\nSelain itu, saat orangutan membuat sarang di atas pohon, mereka mematahkan ranting yang secara tidak langsung membuka celah cahaya matahari ke lantai hutan. Ini sangat penting bagi pertumbuhan tumbuhan bawah yang membutuhkan energi matahari untuk hidup.\r\n\r\nPeran Penting Orangutan bagi Ekosistem\r\n\r\n1. Penyebar Benih Alami\r\nOrangutan mengonsumsi berbagai jenis buah dan mampu menjelajah area hingga beberapa hektar. Melalui kotorannya, benih tersebar ke berbagai lokasi sehingga membantu pertumbuhan pohon baru dan regenerasi hutan.\r\n\r\n2. Pembuka Kanopi Hutan\r\nOrangutan tidak menggunakan sarang yang sama terus-menerus. Saat membangun sarang baru dengan melipat ranting dan daun, mereka menciptakan celah pada kanopi hutan sehingga sinar matahari dapat mencapai lantai hutan dan membantu pertumbuhan tumbuhan bawah.', 'ekosistem.jpeg'),
(7, 'lingkungan', 'Ancaman Lingkungan dan Dampak Global', 'Ancaman Lingkungan', 'Kerusakan hutan tropis telah mencapai tingkat yang mengkhawatirkan. Deforestasi besar-besaran untuk perkebunan dan pembangunan infrastruktur telah mengurangi luas hutan secara drastis. Akibatnya, orang utan kehilangan ruang hidup alami yang selama jutaan tahun menjadi tempat mereka berkembang biak.\r\n\r\nAncaman tidak berhenti di situ. Kebakaran hutan, baik karena faktor alam maupun ulah manusia, menghancurkan ribuan hektar habitat dalam waktu singkat. Asap dari kebakaran tidak hanya merusak kesehatan orang utan, tetapi juga menimbulkan krisis kesehatan bagi manusia di wilayah sekitarnya.\r\n\r\nDampak global dari hilangnya hutan adalah pemanasan global. Pohon yang seharusnya menyerap karbon dioksida justru hilang, membuat suhu bumi semakin panas. Kehilangan hutan berarti kehilangan sistem penopang kehidupan global.', 'leuser.png'),
(8, 'lingkungan', 'Upaya Pelestarian dan Peran Manusia', 'Pelestarian Orangutan', 'Melindungi orang utan berarti melindungi hutan tropis. Konservasi berbasis ekosistem menekankan bahwa menjaga satwa liar harus dimulai dari menjaga habitatnya. Upaya ini menuntut keterlibatan berbagai pihak: pemerintah, LSM, dan masyarakat lokal.\r\n\r\nMasyarakat lokal dapat berkontribusi melalui praktik agroforestri, yaitu menggabungkan pertanian dengan pelestarian pohon. Selain itu, ekowisata berkelanjutan menjadi cara untuk memanfaatkan keindahan alam tanpa merusaknya.\r\n\r\nPendidikan lingkungan juga menjadi kunci. Generasi muda perlu memahami bahwa hutan adalah sistem ekologis yang menjaga kualitas udara dan air kita. Dengan edukasi yang tepat, perilaku merusak alam dapat diminimalisir demi masa depan yang lebih hijau.', 'pelestarian.png'),
(9, 'kesehatan', 'Kesehatan', 'Kesehatan Orangutan', 'Orangutan adalah primata besar dengan ciri fisik yang sangat khas: lengan panjang yang bisa mencapai dua kali panjang kaki, tubuh berotot yang memungkinkan mereka bergerak lincah di antara pepohonan, serta rambut berwarna cokelat kemerahan yang menjadi identitas mereka. Secara biologis, orangutan memiliki sistem pencernaan yang bergantung pada buah, daun, bunga, kulit kayu, dan sesekali serangga. Pola makan ini menjadikan mereka sebagai satwa frugivora utama di hutan tropis. Kesehatan fisik orangutan sangat ditentukan oleh ketersediaan makanan alami; ketika hutan rusak dan buah berkurang, mereka mengalami kekurangan nutrisi yang berdampak pada energi, daya tahan tubuh, dan kemampuan reproduksi.\r\n\r\nSelain itu, orangutan memiliki kebiasaan unik yang berhubungan langsung dengan kesehatan mereka. Setiap malam, mereka membangun sarang baru di pepohonan untuk tidur. Sarang ini bukan hanya tempat beristirahat, tetapi juga berfungsi menjaga kebersihan dan mengurangi risiko penyakit akibat parasit. Kebiasaan berpindah sarang 2–3 kali dalam seminggu membantu mereka menghindari penumpukan kotoran dan serangga berbahaya. Dari sisi biologis, perilaku ini menunjukkan kecerdasan adaptif yang berkontribusi pada kesehatan jangka panjang.\r\n\r\nKondisi biologis orangutan juga sangat dipengaruhi oleh siklus reproduksi. Betina biasanya melahirkan satu anak setiap 6–8 tahun, menjadikan mereka salah satu mamalia dengan tingkat reproduksi paling lambat. Hal ini berarti setiap gangguan kesehatan, baik akibat kekurangan nutrisi maupun penyakit, dapat berdampak besar pada populasi. Bayi orangutan bergantung penuh pada induknya selama bertahun-tahun, sehingga kesehatan induk menjadi faktor penentu kelangsungan hidup generasi berikutnya.\r\n\r\nLebih jauh lagi, kesehatan orangutan tidak bisa dilepaskan dari kualitas lingkungan. Udara bersih, air jernih, dan ketersediaan pohon buah adalah penopang utama kondisi biologis mereka. Ketika hutan tropis terganggu oleh polusi atau kebakaran, orangutan mengalami stres fisiologis yang menurunkan sistem imun. Dengan demikian, menjaga kesehatan orangutan berarti menjaga keseimbangan ekosistem hutan tropis. Mereka adalah cerminan dari kondisi lingkungan: jika orangutan sehat, maka hutan juga sehat; jika orangutan sakit, itu pertanda ekosistem sedang terganggu.', 'kesehatan1.png'),
(10, 'kesehatan', 'Ancaman Penyakit dan Stres Lingkungan', 'Ancaman Kesehatan Orangutan', 'Orangutan, seperti manusia, rentan terhadap berbagai penyakit yang dapat mengancam kelangsungan hidup mereka. Infeksi saluran pernapasan, penyakit kulit, parasit usus, dan gangguan gizi sering ditemukan pada individu yang hidup di habitat terfragmentasi atau yang pernah berinteraksi dengan manusia. Penyakit zoonosis menjadi perhatian besar karena dapat menular dua arah: dari manusia ke orangutan, maupun sebaliknya. Hal ini terjadi terutama ketika orangutan dipelihara secara ilegal atau terpaksa hidup dekat dengan permukiman akibat hilangnya hutan. Kondisi ini menunjukkan bahwa kesehatan orangutan tidak bisa dipisahkan dari kesehatan manusia dan lingkungan sekitarnya.\r\n\r\nSelain penyakit, stres lingkungan juga menjadi faktor yang sangat memengaruhi kesehatan orangutan. Ketika hutan ditebang atau terbakar, orangutan harus berpindah lebih jauh untuk mencari makanan. Perjalanan panjang ini meningkatkan risiko cedera, kelelahan, dan konflik dengan manusia. Stres kronis akibat kehilangan habitat dapat menurunkan sistem imun, membuat mereka lebih rentan terhadap infeksi. Bayi orangutan yang kehilangan induk akibat perburuan atau perdagangan ilegal juga mengalami trauma psikologis yang berdampak pada perkembangan fisik dan mental mereka. Ancaman kesehatan semakin kompleks ketika dikaitkan dengan perubahan iklim. Pola musim yang bergeser mengganggu ketersediaan buah, sehingga orangutan mengalami kekurangan nutrisi.\r\n\r\nInteraksi tidak sehat dengan manusia memperburuk ancaman kesehatan. Orangutan yang dipelihara sebagai satwa peliharaan sering diberi makanan yang tidak sesuai dengan kebutuhan biologis mereka, seperti nasi, roti, atau makanan olahan. Pola makan yang salah ini menyebabkan obesitas, diabetes, dan gangguan metabolisme. Ketika dilepasliarkan kembali ke hutan, orangutan yang pernah dipelihara manusia sering kesulitan beradaptasi dengan pola makan alami, sehingga kesehatan mereka tetap terancam.', 'download.png'),
(11, 'kesehatan', 'Peran Rehabilitasi dan Perawatan Medis', 'Rehabilitasi Orangutan', 'Pusat rehabilitasi orangutan di Sumatera dan Kalimantan menjadi garda terdepan dalam menjaga kesehatan satwa yang diselamatkan dari perdagangan ilegal, konflik dengan manusia, atau kondisi sakit akibat kehilangan habitat. Di tempat ini, orangutan yang terluka atau mengalami trauma mendapat perawatan medis intensif, mulai dari pemeriksaan kesehatan rutin, pemberian nutrisi yang sesuai, hingga terapi perilaku untuk mengembalikan kemampuan alami mereka. Proses rehabilitasi tidak hanya berfokus pada penyembuhan fisik, tetapi juga pada pemulihan mental, karena banyak orangutan yang mengalami stres berat setelah kehilangan induk atau hidup dalam kondisi penangkaran yang tidak layak.\r\n\r\nPerawatan medis di pusat rehabilitasi melibatkan tim dokter hewan, ahli gizi, dan perawat satwa yang bekerja sama untuk memastikan setiap individu mendapat penanganan sesuai kebutuhannya. Bayi orangutan, misalnya, membutuhkan perhatian ekstra karena sistem imun mereka masih lemah dan ketergantungan pada induk sangat tinggi. Mereka harus diajarkan kembali cara memanjat, mencari makanan, dan membangun sarang agar siap dilepas ke alam liar. Proses ini bisa memakan waktu bertahun-tahun, menunjukkan betapa kompleksnya upaya mengembalikan orangutan ke habitat aslinya.\r\n\r\nSelain perawatan langsung, pusat rehabilitasi juga berperan sebagai pusat penelitian medis. Para peneliti mempelajari penyakit yang sering menyerang orangutan, seperti infeksi saluran pernapasan, parasit, atau gangguan gizi, untuk menemukan metode pencegahan yang lebih efektif. Penelitian ini penting karena banyak penyakit orangutan memiliki kaitan dengan manusia, sehingga pemahaman yang lebih baik dapat membantu mencegah penyebaran zoonosis. Dengan demikian, rehabilitasi bukan hanya menyelamatkan individu, tetapi juga berkontribusi pada ilmu pengetahuan dan kesehatan global.', 'kesehatan3.png'),
(12, 'kesehatan', 'Kesehatan Orangutan dan Manusia', 'Hubungan Kesehatan Orangutan dan Manusia', 'Kesehatan orangutan tidak bisa dipisahkan dari kesehatan manusia, karena keduanya sama-sama bergantung pada kualitas lingkungan. Orangutan hidup di hutan tropis yang menyediakan udara bersih, air jernih, dan sumber makanan alami. Ketika hutan rusak, kualitas lingkungan menurun, dan dampaknya tidak hanya dirasakan oleh orangutan, tetapi juga oleh masyarakat sekitar. Polusi udara akibat kebakaran hutan, berkurangnya sumber air bersih, dan hilangnya keanekaragaman hayati adalah ancaman nyata yang memengaruhi kesehatan manusia secara langsung. Dengan kata lain, kondisi orangutan adalah cerminan dari kondisi ekosistem yang juga menopang kehidupan manusia.\r\n\r\nAncaman penyakit zoonosis memperlihatkan betapa eratnya hubungan kesehatan manusia dan orangutan. Penyakit yang menular dari satwa ke manusia, seperti influenza atau virus tertentu, dapat menyebar ketika habitat orangutan terganggu dan interaksi dengan manusia meningkat. Sebaliknya, orangutan juga bisa tertular penyakit dari manusia, terutama ketika mereka dipelihara secara ilegal atau hidup dekat dengan permukiman. Situasi ini menunjukkan bahwa menjaga jarak sehat antara manusia dan satwa liar adalah bagian penting dari menjaga kesehatan bersama.\r\n\r\nPada akhirnya, kesehatan orangutan dan manusia adalah satu kesatuan yang tidak bisa dipisahkan. Menjaga orangutan berarti menjaga hutan, dan menjaga hutan berarti menjaga kesehatan manusia. Hubungan ini menegaskan bahwa konservasi bukan sekadar upaya melindungi satwa liar, tetapi juga investasi jangka panjang untuk kesehatan dan kesejahteraan generasi mendatang.', 'kesehatan4.png'),
(13, 'kesehatan', 'Komitmen Kesejahteraan dan Aturan Kunjungan', 'Kesejahteraan Orangutan', 'Orangutan Haven menerapkan prinsip kesejahteraan satwa (The 5 Freedoms) untuk memastikan setiap orangutan hidup dalam kondisi yang aman, sehat, nyaman, dan bebas dari gangguan. Seluruh sistem perawatan serta aturan kunjungan dirancang untuk menjaga kesejahteraan fisik maupun psikologis orangutan yang tinggal di kawasan konservasi.\r\n\r\nKesejahteraan satwa menjadi prioritas utama dalam pengelolaan Orangutan Haven. Oleh karena itu, setiap aktivitas pengunjung maupun petugas harus mengikuti aturan yang telah ditetapkan demi menciptakan lingkungan yang aman bagi orangutan.\r\n\r\nBebas dari Stres\r\n\r\nOrangutan merupakan satwa yang sensitif terhadap gangguan lingkungan. Untuk menjaga kenyamanan mereka, pengunjung dilarang berteriak, membuat suara keras, mengetuk pagar, maupun memanggil nama orangutan. Lingkungan yang tenang membantu orangutan menjalani aktivitas sehari-hari secara alami tanpa mengalami tekanan psikologis.\r\n\r\nBebas dari Penyakit (Zoonosis)\r\n\r\nOrangutan memiliki kesamaan DNA sekitar 97% dengan manusia. Karena itu mereka sangat rentan tertular berbagai penyakit manusia seperti flu, tuberkulosis (TBC), hepatitis, dan infeksi saluran pernapasan lainnya. Untuk mengurangi risiko penularan, interaksi langsung antara manusia dan orangutan dibatasi secara ketat.\r\n\r\nZonasi Jarak Aman\r\n\r\nPengunjung hanya diperbolehkan mengamati orangutan dari area yang telah ditentukan. Area yang berada dekat dengan orangutan hanya dapat diakses oleh tim khusus seperti dokter hewan, animal keeper, tim veteriner, serta peneliti yang memiliki izin dan prosedur keselamatan tertentu.\r\n\r\nPenerapan aturan ini bertujuan untuk menjaga kesehatan orangutan, mencegah stres, mengurangi risiko penularan penyakit, serta memastikan setiap individu dapat hidup dengan nyaman sesuai perilaku alaminya.', 'pulau.png');

-- --------------------------------------------------------

--
-- Table structure for table `orangutan`
--

CREATE TABLE `orangutan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `tanggal_penyelamatan` varchar(50) DEFAULT NULL,
  `tahun_lahir` varchar(10) DEFAULT NULL,
  `kondisi` varchar(255) DEFAULT NULL,
  `habitat` varchar(100) DEFAULT NULL,
  `makanan` varchar(100) DEFAULT NULL,
  `umur` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `sumber` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orangutan`
--

INSERT INTO `orangutan` (`id`, `nama`, `jenis_kelamin`, `tanggal_penyelamatan`, `tahun_lahir`, `kondisi`, `habitat`, `makanan`, `umur`, `deskripsi`, `gambar`, `sumber`) VALUES
(1, 'Krismon', 'Jantan', '30 Mei 2016', '1996', 'Trauma dan kelemahan fisik', 'Hutan Sumatera', 'Buah, daun', '±27 tahun', 'Krismon disita pada tahun 2016 sebagai hewan peliharaan ilegal. Ia telah dipelihara selama 19 tahun di dalam kandang logam yang ukurannya hanya sedikit lebih besar dari tubuhnya.\r\n\r\nKita tahu ia menghabiskan 19 tahun di sana karena namanya merupakan singkatan dari \"Krisis Moneter\" yang terjadi pada tahun 1997 di Indonesia. Setelah sekian lama, pintu kandang sudah tidak cukup besar lagi sehingga kandang harus dibongkar untuk mengeluarkannya.\r\n\r\nSetelah menghabiskan bertahun-tahun di ruang yang sangat terbatas, Krismon masih menunjukkan kelemahan fisik dan mental yang cukup parah dan tidak akan pernah bisa bertahan hidup di alam liar.\r\n\r\nSejak disita, Krismon telah menghabiskan banyak waktu berlatih dengan para penjaganya. Ia mendapatkan latihan fisik seperti fisioterapi dan kini mulai menunjukkan perkembangan yang cukup baik.\r\n\r\nKini ia mulai terbiasa berada di luar ruangan di suaka orangutan, memanjat tali serta menara, dan terlihat semakin percaya diri setiap harinya.', 'krismon.png', 'https://orangutanhaven.com'),
(2, 'Leuser', 'Jantan', '20 Februari 2004', '1999', 'Buta', 'Hutan Sumatera', 'Buah, daun', '±25 tahun', 'Leuser disita sebagai hewan peliharaan ilegal ketika ia berusia sekitar 5 tahun dan dilepaskan ke alam liar di Taman Nasional Bukit Tigapuluh di Jambi setahun kemudian.\r\n\r\nIa hidup subur sebagai orangutan liar di hutan selama beberapa tahun, hingga suatu hari ia memasuki lahan pertanian dan ditembak 62 kali oleh penduduk desa. Akibatnya ia menjadi buta total dan tidak lagi dapat bertahan hidup di alam liar, sehingga dibawa kembali untuk perawatan jangka panjang.\r\n\r\nLeuser adalah orangutan pertama yang diizinkan keluar ke salah satu pulau di Orangutan Haven. Ia sangat senang bisa keluar dari kandang sehingga tidak kembali selama 6 minggu, namun kini ia datang ketika dipanggil penjaganya.\r\n\r\nSekarang Leuser menikmati kesempatan ketiga untuk hidup damai, memanjat tali dan menjelajahi lingkungannya.', 'leuser.png', 'https://orangutanhaven.com'),
(3, 'Fahzren', 'Jantan', '9 Oktober 2013', '1998', 'Sudah dewasa dan terlalu terbiasa dengan manusia', 'Hutan Sumatera', 'Buah, daun', '±26 tahun', 'Fahzren diselundupkan secara ilegal ke Malaysia saat masih bayi dan tumbuh besar dalam pertunjukan hewan, seperti bersepeda dan bermain berbagai atraksi.\r\n\r\nSesuai peraturan perdagangan hewan internasional, ia kemudian dipulangkan ke Indonesia pada tahun 2013.\r\n\r\nKarena saat itu ia sudah menjadi orangutan jantan dewasa yang kuat dan terbiasa berinteraksi dengan manusia, ia tidak memungkinkan untuk dilepas liarkan kembali ke alam. Ia juga berpotensi berbahaya jika bertemu manusia di hutan.\r\n\r\nOleh karena itu, Fahzren menjalani sisa hidupnya di Suaka Orangutan.\r\n\r\nKarena pengalamannya, ia sangat tertarik pada hal-hal teknis dan pernah merusak beberapa fasilitas di pulaunya. Ia juga suka menunjukkan dominasinya, namun kini ia sudah jauh lebih tenang dan santai.', 'fahzren.png', 'https://orangutanhaven.com'),
(4, 'Dina', 'Betina', '27 Juli 2016', '2015', 'Buta', 'Hutan Sumatera', 'Buah, daun', '±10 tahun', 'Dina diselamatkan dari perdagangan satwa liar ilegal ketika dia masih bayi, berusia kurang dari 1 tahun.\r\n\r\nKetika pertama kali tiba, ia didiagnosis menderita malaria yang menyebabkan infeksi otak dan membuatnya hampir lumpuh total dari leher ke bawah.\r\n\r\nSetelah berbulan-bulan perawatan intensif, Dina berhasil pulih dan mendapatkan kembali mobilitasnya sepenuhnya. Namun, penglihatannya tidak pernah kembali dan ia tetap hampir sepenuhnya buta.\r\n\r\nSelama berada di pusat rehabilitasi, Dina dilatih oleh para penjaga untuk meningkatkan kemampuannya. Kini ia menjalani kehidupan barunya di Suaka Orangutan, di mana ia senang bermain air dan bergelantungan di jembatan saat cuaca panas.', 'dina.png', 'https://orangutanhaven.com'),
(5, 'Lewis', 'Jantan', '30 Agustus 2016', '1991', 'Buta', 'Hutan Sumatera', 'Buah, daun', '±34 tahun', 'Lewis mengalami trauma berat setelah ditembak sebanyak 40 kali oleh petani di tepi hutan. Setelah itu, ia mendapatkan perawatan di Pusat Karantina dan Rehabilitasi SOCP.\r\n\r\nMeskipun mengalami kesulitan yang luar biasa, Lewis berhasil pulih dan beradaptasi. Ia dikenal sebagai orangutan yang sangat tinggi dengan lengan panjang, dan terkadang berjalan tegak seperti manusia.\r\n\r\nKini, Lewis menikmati kehidupan barunya di Orangutan Haven. Saat pertama kali keluar menuju pulaunya, ia menjelajahi lingkungan dengan tenang dan penuh rasa ingin tahu, menggunakan tangannya untuk meraba sekelilingnya karena keterbatasan penglihatannya.\r\n\r\nKisah Lewis menunjukkan ketahanan luar biasa dari makhluk ini dalam menghadapi tantangan hidup.', 'lewis.png', 'https://orangutanhaven.com'),
(6, 'Dek Nong', 'Betina', '7 September 2007', '1999', 'Masalah artritis', 'Hutan Sumatera', 'Buah, daun', '±25 tahun', 'Dek Nong pertama kali diselamatkan pada tahun 2007 sebagai hewan peliharaan ilegal dan dilepaskan kembali ke alam liar setahun kemudian.\r\n\r\nSelama hidup di hutan, ia menghadapi berbagai tantangan, termasuk kelumpuhan misterius pada tahun 2009. Meskipun berhasil pulih, pergelangan tangan kirinya tetap bengkok pada sudut yang tidak wajar dan ia masih memiliki beberapa masalah pada persendian lainnya.\r\n\r\nNamun demikian, secara keseluruhan ia tetap sehat dan aktif.\r\n\r\nDek Nong dikenal sebagai individu yang sangat cerdas dan penuh rasa ingin tahu. Ia sering mengamati aktivitas di sekitarnya, dan ketika pertama kali dilepas ke pulau, ia menjelajahi jembatan dan menara dengan hati-hati, menunjukkan ketertarikan terhadap kebebasan barunya.', 'deknong.png', 'https://orangutanhaven.com');

-- --------------------------------------------------------

--
-- Table structure for table `tim_pengembang`
--

CREATE TABLE `tim_pengembang` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `prodi` varchar(100) DEFAULT 'Informatika - ST Bhinneka',
  `peran` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tim_pengembang`
--

INSERT INTO `tim_pengembang` (`id`, `nama`, `nim`, `prodi`, `peran`, `foto`) VALUES
(1, 'Ariyansyah', '', 'Informatika - ST Bhinneka', 'Project Manager & Full Stack Developer', 'Ariyansyah.jpeg'),
(2, 'Dimas Yudha Ginting', '', 'Informatika - ST Bhinneka', 'Auth & Access Developer', 'dimas_yudha_ginting.jpg'),
(3, 'Muhammad Dzaki Ulwan Hanif', '', 'Informatika - ST Bhinneka', 'UI/UX & Visual Designer', 'muhammad_dzaki_ulwan_hanif.jpg'),
(4, 'Agung Rhamadani', '', 'Informatika - ST Bhinneka', 'Database Administrator', 'agung_rhamadani.jpg'),
(5, 'Nadia Syahputri', '', 'Informatika - ST Bhinneka', 'Content Writer & Documentation', 'nadia_syahputri.jpg'),
(6, 'Raffi Anwar Saputra', '', 'Informatika - ST Bhinneka', 'System Testing Support', 'raffi_anwar_saputra.jpg'),
(7, 'Niko Andrian Situmorang', '', 'Informatika - ST Bhinneka', 'Data Collection Support', 'niko_andrian_situmorang.jpg'),
(8, 'Hasrat Jovan Zalukhu', '', 'Informatika - ST Bhinneka', 'Documentation Assistant', 'hasrat_jovan_zalukhu.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'aji', 'aji@gmail.com', 'Syahnay03'),
(2, 'dims', 'dimas@gmail.com', 'dimas123'),
(3, 'parel', 'alpa@gmail.com', '123456'),
(4, 'nadia', 'nadia@gmail.com', 'nadia12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orangutan`
--
ALTER TABLE `orangutan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tim_pengembang`
--
ALTER TABLE `tim_pengembang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orangutan`
--
ALTER TABLE `orangutan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tim_pengembang`
--
ALTER TABLE `tim_pengembang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
