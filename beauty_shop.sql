-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 17 jun 2025 om 12:25
-- Serverversie: 10.4.32-MariaDB
-- PHP-versie: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `beauty_shop`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `category`
--

INSERT INTO `category` (`id`, `name`, `description`, `image`) VALUES
(1, 'Face', 'Dit is category face', 'box-gezicht.png'),
(2, 'Eyes', 'Dit is category eyes', 'ogen-box.jpg'),
(3, 'Lips', 'Dit is category lippen', 'box-lippen.jpg');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` decimal(7,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `product`
--

INSERT INTO `product` (`id`, `name`, `brand`, `description`, `price`, `image`, `category_id`) VALUES
(28, 'Blush', 'Doir', 'Deze luxe blush is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een natuurlijke, stralende kleur die de hele dag blijft zitten.', 25.99, 'dior-blus.png', 1),
(29, 'Concealer ', 'Dior', 'Deze luxe concealer is speciaal ontwikkeld voor de gezichtshuid en biedt een perfecte dekking om onvolkomenheden te verbergen, terwijl het de huid hydrateert en beschermt.', 20.99, 'dior-concealer.jpg', 1),
(30, 'foundation', 'Dior', 'Deze luxe hydraterende foundation is speciaal ontwikkeld voor de gezichtshuid en biedt intensieve verzorging voor een gezonde, stralende teint.', 50.00, 'dior-foundation.jpg', 1),
(31, 'Primer ', 'Dior', 'Deze luxe hydraterende primer is speciaal ontwikkeld voor de gezichtshuid en biedt een gladde basis voor make-up, terwijl het de huid hydrateert en beschermt.', 35.00, 'dior-primer.jpg', 1),
(32, ' Setting Powde', 'Dior', 'Deze luxe setting powder is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een langdurige, matte finish die je make-up de hele dag op zijn plaats houdt.', 55.00, 'dior-setting-powder.jpg', 1),
(33, 'Primer', 'Elf', 'Deze luxe hydraterende primer is speciaal ontwikkeld voor de gezichtshuid en biedt een gladde basis voor make-up, terwijl het de huid hydrateert en beschermt.', 23.90, 'elf -primer.jpg', 1),
(34, 'Blush', 'Elf', 'Deze luxe blush is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een natuurlijke, stralende kleur die de hele dag blijft zitten.', 12.99, 'elf-blush.jpg', 1),
(35, 'Concealer ', 'Elf', 'Deze luxe concealer is speciaal ontwikkeld voor de gezichtshuid en biedt een perfecte dekking om onvolkomenheden te verbergen, terwijl het de huid hydrateert en beschermt.', 17.99, 'elf-concealer.png', 1),
(36, 'Foundation ', 'Elf', 'Deze luxe hydraterende foundation is speciaal ontwikkeld voor de gezichtshuid en biedt intensieve verzorging voor een gezonde, stralende teint.', 30.99, 'elf-foundation.png', 1),
(37, 'Setting Powder ', 'Elf', 'Deze luxe setting powder is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een langdurige, matte finish die je make-up de hele dag op zijn plaats houdt.', 25.99, 'elf-setting-powder.jpg', 1),
(38, 'Setting Powder', 'Huda Beauty', 'Deze luxe setting powder is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een langdurige, matte finish die je make-up de hele dag op zijn plaats houdt.', 50.99, 'huda beauty- setting powder.jpg', 1),
(39, 'Blush', 'Huda Beauty', 'Deze luxe blush is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een natuurlijke, stralende kleur die de hele dag blijft zitten.', 35.99, 'huda beauty-blush.png', 1),
(40, 'Concealer ', 'Huda Beauty', 'Deze luxe concealer is speciaal ontwikkeld voor de gezichtshuid en biedt een perfecte dekking om onvolkomenheden te verbergen, terwijl het de huid hydrateert en beschermt.', 30.00, 'huda beauty-concealer.jpg', 1),
(41, 'Foundation', 'Huda Beauty', 'Deze luxe hydraterende foundation is speciaal ontwikkeld voor de gezichtshuid en biedt intensieve verzorging voor een gezonde, stralende teint.', 60.99, 'huda beauty-foundation.png', 1),
(42, 'Primer ', 'Huda Beauty', 'Deze luxe hydraterende primer is speciaal ontwikkeld voor de gezichtshuid en biedt een gladde basis voor make-up, terwijl het de huid hydrateert en beschermt.', 40.00, 'huda beauty-primer.png', 1),
(43, 'Blush ', 'Mac', 'Deze luxe blush is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een natuurlijke, stralende kleur die de hele dag blijft zitten.', 16.77, 'mac-blush.jpg', 1),
(44, 'Concealer ', 'Mac', 'Deze luxe concealer is speciaal ontwikkeld voor de gezichtshuid en biedt een perfecte dekking om onvolkomenheden te verbergen, terwijl het de huid hydrateert en beschermt.', 15.55, 'mac-concealer.png', 1),
(45, 'foundation', 'Mac', 'Deze luxe hydraterende foundation is speciaal ontwikkeld voor de gezichtshuid en biedt intensieve verzorging voor een gezonde, stralende teint.', 25.99, 'mac-foundation.png', 1),
(46, 'Primer ', 'Mac', 'Deze luxe hydraterende primer is speciaal ontwikkeld voor de gezichtshuid en biedt een gladde basis voor make-up, terwijl het de huid hydrateert en beschermt.', 19.99, 'mac-primer.png', 1),
(47, 'Setting Powder', 'Mac', 'Deze luxe setting powder is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een langdurige, matte finish die je make-up de hele dag op zijn plaats houdt.', 25.00, 'mac-setting-powder.jpg', 1),
(48, 'Blush ', 'Sheglam', 'Deze luxe blush is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een natuurlijke, stralende kleur die de hele dag blijft zitten.', 6.00, 'sheglam-blush.png', 1),
(49, 'Concealer ', 'Sheglam', 'Deze luxe concealer is speciaal ontwikkeld voor de gezichtshuid en biedt een perfecte dekking om onvolkomenheden te verbergen, terwijl het de huid hydrateert en beschermt.', 5.99, 'sheglam-concealer.png', 1),
(50, 'foundation', 'Sheglam', 'Deze luxe hydraterende foundation is speciaal ontwikkeld voor de gezichtshuid en biedt intensieve verzorging voor een gezonde, stralende teint.', 10.99, 'sheglam-foundation.jpg', 1),
(51, 'Primer ', 'Sheglam', 'Deze luxe hydraterende primer is speciaal ontwikkeld voor de gezichtshuid en biedt een gladde basis voor make-up, terwijl het de huid hydrateert en beschermt.', 8.99, 'sheglam-primer.jpg', 1),
(52, 'Setting Powder', 'Sheglam', 'Deze luxe setting powder is speciaal ontwikkeld voor de gezichtshuid en zorgt voor een langdurige, matte finish die je make-up de hele dag op zijn plaats houdt.', 5.99, 'sheglam-setting powder.jpg', 1),
(53, 'Mascara', 'Dior', 'Deze luxe volumiserende mascara is speciaal ontwikkeld voor de wimpers en biedt intensieve verzorging voor een volle, verleidelijke oogopslag.', 5.99, 'dior-Mascara.jpg', 2),
(54, 'Oogprimer ', 'Dior', 'Deze luxe oogprimer is speciaal ontwikkeld om de perfecte basis te creëren voor oogmake-up, zorgt voor een langdurige, vlekkeloze finish en voorkomt dat oogschaduw vervaagt gedurende de dag.', 20.99, 'dior-oogprimer.jpg', 2),
(55, 'Oogschaduw ', 'Dior', 'Deze fluweelzachte oogschaduw biedt intense kleur en laat zich eenvoudig blenden voor een prachtige, gelaagde oogopslag die de hele dag blijft zitten.', 40.99, 'dior-oogschaduw.png', 2),
(56, 'Mascara', 'Elf', 'Deze luxe volumiserende mascara is speciaal ontwikkeld voor de wimpers en biedt intensieve verzorging voor een volle, verleidelijke oogopslag.', 16.00, 'elf-Mascara.jpg', 2),
(57, 'Oogschaduw', 'Elf', 'Deze fluweelzachte oogschaduw biedt intense kleur en laat zich eenvoudig blenden voor een prachtige, gelaagde oogopslag die de hele dag blijft zitten', 25.99, 'elf-oogschaduw.png', 2),
(58, 'Oogpotlood ', 'Elf', 'Dit precieze oogpotlood geeft rijke kleur en definieert je ogen met een soepele, moeiteloze applicatie die niet vlekt of uitloopt', 4.99, 'elf_oogpotlood.jpg', 2),
(59, 'Eyeliner ', 'Elf', 'Deze hoogwaardige eyeliner levert diepe, intense lijnen en biedt een langdurige, waterbestendige finish voor een gedurfde en verleidelijke look.', 7.90, 'eyeliner-elf.jpg', 2),
(60, 'Eyeliner ', 'Huda Beauty', 'Deze hoogwaardige eyeliner levert diepe, intense lijnen en biedt een langdurige, waterbestendige finish voor een gedurfde en verleidelijke look.', 25.00, 'eyeliner-huda.jpg', 2),
(61, 'Eyeliner', 'Mac', 'Deze hoogwaardige eyeliner levert diepe, intense lijnen en biedt een langdurige, waterbestendige finish voor een gedurfde en verleidelijke look.', 10.90, 'eyeliner-mac.png', 2),
(62, 'Eyeliner ', 'Sheglam', 'Deze hoogwaardige eyeliner levert diepe, intense lijnen en biedt een langdurige, waterbestendige finish voor een gedurfde en verleidelijke look.', 5.88, 'eyeliner-sheglam.jpg', 2),
(63, 'Eyeliner ', 'Dior', 'Deze hoogwaardige eyeliner levert diepe, intense lijnen en biedt een langdurige, waterbestendige finish voor een gedurfde en verleidelijke look.', 20.00, 'eyliner-dior.jpg', 2),
(64, 'Mascara', 'Huda Beauty', 'Deze luxe volumiserende mascara is speciaal ontwikkeld voor de wimpers en biedt intensieve verzorging voor een volle, verleidelijke oogopslag.', 30.99, 'huda-Mascara.jpg', 2),
(65, 'Oogpotlood', 'Huda Beauty', 'Dit precieze oogpotlood geeft rijke kleur en definieert je ogen met een soepele, moeiteloze applicatie die niet vlekt of uitloopt.', 12.99, 'huda-oogpotlood.jpg', 2),
(66, 'Oogprimer', 'Huda Beauty', 'Deze luxe oogprimer is speciaal ontwikkeld om de perfecte basis te creëren voor oogmake-up, zorgt voor een langdurige, vlekkeloze finish en voorkomt dat oogschaduw vervaagt gedurende de dag.', 25.99, 'huda-oogprimer.jpg', 2),
(67, 'Oogschaduw ', 'Huda Beauty', 'Deze fluweelzachte oogschaduw biedt intense kleur en laat zich eenvoudig blenden voor een prachtige, gelaagde oogopslag die de hele dag blijft zitten.', 50.00, 'huda-oogschaduw.jpg', 2),
(68, 'Mascara', 'Mac', 'Deze luxe volumiserende mascara is speciaal ontwikkeld voor de wimpers en biedt intensieve verzorging voor een volle, verleidelijke oogopslag.', 15.99, 'mac-Mascara.jpg', 2),
(69, 'Oogschaduw', 'Mac', 'Deze fluweelzachte oogschaduw biedt intense kleur en laat zich eenvoudig blenden voor een prachtige, gelaagde oogopslag die de hele dag blijft zitten.', 20.00, 'mac-oogschaduw.png', 2),
(70, 'Oogpotlood', 'Dior', 'Dit precieze oogpotlood geeft rijke kleur en definieert je ogen met een soepele, moeiteloze applicatie die niet vlekt of uitloopt.', 26.00, 'oogpotlood-dior.jpg', 2),
(71, 'Oogpotlood', 'Mac', 'Dit precieze oogpotlood geeft rijke kleur en definieert je ogen met een soepele, moeiteloze applicatie die niet vlekt of uitloopt.', 6.00, 'oogpotlood-mac.jpg', 2),
(72, 'Oogpotlood', 'Sheglam', 'Dit precieze oogpotlood geeft rijke kleur en definieert je ogen met een soepele, moeiteloze applicatie die niet vlekt of uitloopt.', 4.50, 'oogpotlood-sheglam.jpg', 2),
(73, 'Oogprimer', 'Elf', 'Deze luxe oogprimer is speciaal ontwikkeld om de perfecte basis te creëren voor oogmake-up, zorgt voor een langdurige, vlekkeloze finish en voorkomt dat oogschaduw vervaagt gedurende de dag.', 12.99, 'oogprimer-elif.jpg', 2),
(74, 'Oogprimer', 'Mac', 'Deze luxe oogprimer is speciaal ontwikkeld om de perfecte basis te creëren voor oogmake-up, zorgt voor een langdurige, vlekkeloze finish en voorkomt dat oogschaduw vervaagt gedurende de dag.', 15.99, 'oogprimer-mac.png', 2),
(75, 'Oogprimer', 'Sheglam', 'Deze luxe oogprimer is speciaal ontwikkeld om de perfecte basis te creëren voor oogmake-up, zorgt voor een langdurige, vlekkeloze finish en voorkomt dat oogschaduw vervaagt gedurende de dag.', 10.00, 'oogprimer-sheglam.png', 2),
(76, 'Mascara', 'Sheglam', 'Deze luxe volumiserende mascara is speciaal ontwikkeld voor de wimpers en biedt intensieve verzorging voor een volle, verleidelijke oogopslag.', 5.99, 'sheglam-Mascara.jpg', 2),
(77, 'Oogschaduw', 'Sheglam', 'Deze fluweelzachte oogschaduw biedt intense kleur en laat zich eenvoudig blenden voor een prachtige, gelaagde oogopslag die de hele dag blijft zitten.', 8.99, 'sheglam-oogschaduw.png', 2),
(108, 'Lipgloss ', 'Dior', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 20.00, 'dior-lipgloss.jpg', 3),
(109, 'Lipliner ', 'Dior', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 20.00, 'Dior-lipliner.png', 3),
(110, 'Lipstick', 'Dior', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 30.99, 'dior-lipstick.png', 3),
(111, 'Lipgloss ', 'Elf', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 8.00, 'elf-lipgloss.png', 3),
(112, 'Lipliner ', 'Elf', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 5.00, 'elf-lipliner.jpg', 3),
(113, 'Lipstick', 'Elf', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 16.99, 'elf-lipstick.png', 3),
(114, 'Lipgloss', 'Huda Beauty', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 25.00, 'huda beauty-lipgloss.png', 3),
(115, 'Lipliner', 'Huda Beauty', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 16.99, 'huda beauty-lipliner.jpg', 3),
(116, '\r\nLipstick ', 'Huda Beauty', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 30.99, 'huda beauty-lipstick.jpg', 3),
(117, 'Lipgloss', 'Mac', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 8.90, 'mac-lipgloss.png', 3),
(118, 'Lipliner', 'Mac', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 5.99, 'mac-lipliner.png', 3),
(119, 'Lipstick ', 'Mac', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 10.99, 'mac-lipstick.png', 3),
(120, 'Lipgloss', 'Sheglam', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.\r\n ', 4.99, 'sheglam-lipgloss.jpg', 3),
(121, 'Lipliner', 'Sheglam', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.\r\n ', 3.60, 'sheglam-lipliner.png', 3),
(122, 'Lipstick ', 'Sheglam', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 5.66, 'sheglam-lipstick.png', 3),
(123, 'Lipgloss ', 'Dior', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 20.00, 'dior-lipgloss.jpg', 3),
(124, 'Lipliner ', 'Dior', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 20.00, 'Dior-lipliner.png', 3),
(125, 'Lipstick', 'Dior', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 30.99, 'dior-lipstick.png', 3),
(126, 'Lipgloss ', 'Elf', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 8.00, 'elf-lipgloss.png', 3),
(127, 'Lipliner ', 'Elf', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 5.00, 'elf-lipliner.jpg', 3),
(128, 'Lipstick', 'Elf', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 16.99, 'elf-lipstick.png', 3),
(129, 'Lipgloss', 'Huda Beauty', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 25.00, 'huda beauty-lipgloss.png', 3),
(130, 'Lipliner', 'Huda Beauty', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 16.99, 'huda beauty-lipliner.jpg', 3),
(131, '\r\nLipstick ', 'Huda Beauty', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 30.99, 'huda beauty-lipstick.jpg', 3),
(132, 'Lipgloss', 'Mac', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.', 8.90, 'mac-lipgloss.png', 3),
(133, 'Lipliner', 'Mac', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.', 5.99, 'mac-lipliner.png', 3),
(134, 'Lipstick ', 'Mac', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 10.99, 'mac-lipstick.png', 3),
(135, 'Lipgloss', 'Sheglam', 'Deze luxe lipgloss hydrateert intensief en geeft een onweerstaanbare glans voor stralende lippen.\r\n ', 4.99, 'sheglam-lipgloss.jpg', 3),
(136, 'Lipliner', 'Sheglam', 'Deze luxe lipliner definieert de lipcontouren perfect en biedt een langdurige, vlekkeloze basis.\r\n ', 3.60, 'sheglam-lipliner.png', 3),
(137, 'Lipstick ', 'Sheglam', 'Deze rijke lipstick combineert intense kleur met een zijdezachte finish voor stralende lippen.', 5.66, 'sheglam-lipstick.png', 3);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `naam` varchar(255) NOT NULL,
  `content` varchar(255) NOT NULL,
  `rating` int(11) DEFAULT NULL COMMENT 'stars',
  `product_id` int(11) NOT NULL,
  `likes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `review`
--

INSERT INTO `review` (`id`, `naam`, `content`, `rating`, `product_id`, `likes`) VALUES
(17, '   ddd', 'ddd', 5, 54, 0),
(18, '   ddd', 'ddd', 5, 54, 0),
(19, '   ddd', 'ddd', 5, 54, 0),
(20, 'amina ', 'kapot moooooooooooooooooooooooooooooooooooooooi', 5, 57, 0),
(21, '', '', NULL, 54, 4),
(22, '', '', NULL, 54, 7),
(23, '', '', NULL, 54, 1),
(24, 'f', 'f', 5, 54, 0),
(25, 'f', 'f', 5, 54, 0),
(26, 'w', 'w', NULL, 28, 0),
(27, '', '', 4, 28, 0),
(28, 'm', 'jj', NULL, 28, 0),
(29, 'amina', 'amina', 1, 28, 0);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'eslam ', 'eslam@gmail.com', '$2y$10$ZQ2VJONUAOXUeLXYIVofCeNMCMHTLKSyyUMc.b2R8hs', 'member'),
(2, 'eslam ', 'eslam@gmail.com', '$2y$10$0tYz8K7hoO6.CF0sIbMGX.IoF8UxeKTk33xJojKizDB', 'member'),
(3, 'amina', 'amina@gmail.com', '$2y$10$Qc7aEU1aZsFKwSN3ZFAAVuWkV1UM8.6KQ3/eHSdvHgf', 'member'),
(4, 'ahmad', 'eslam@gmail.com', '$2y$10$wEToLLlp5PpuRmFoW/x0a.hoDdMlLGifmRA55ZEnl0B', 'member'),
(5, 'amina', 'amina@gmail.com', '$2y$10$kpXsnkWB5/lh3jAuXXJb3.A7LBCRnen6nLlQxjjC8nl', 'member'),
(6, 'test', 'test@example.com', '$2y$10$7UtRSPtMvuHWPswa8X9/teP4Wz4pE.0VIXf4q6pRiV1', 'member'),
(7, 'banaan', 'test@test.nl', '$2y$10$Mkjz2uHzhBj1Cjk7SyK/AeQ1K3FTHYD38YsvLRPdg9I', 'member'),
(8, 'banaan2', 'test@test.nl', '$2y$10$iLTvljtV5zQObE9evTahAOxjXCsBJbobFnKceR7ueOg', 'member'),
(9, 'banaan3', 'test@test.nl', '$2y$10$tlBhLNhwHrtPtd8ZwtE4OO7cMU/SKQubgZiVN1hZuMb', 'member'),
(10, 'banaan4', 'test@test.nl', '$2y$10$B0R5YreanlymTdOynt6Dy.Hn9hEgKn7/mTYi.aXtFoM', 'member'),
(11, 'banaan5', 'test@test.nl', '$2y$10$D/yXluDSF22RTDb2ruJE7eiKT6XttUZUfxMZzmMe22CH3KOZ2I8va', 'member'),
(12, 'ahmad ', 'test@test.nl', '$2y$10$vav9ZrQcndQPfEDRtOa/V.fuoO9hfO2GKCP5u7xNE1.d24Ovtour2', 'member'),
(13, 'ahmad3', 'test@test.nl', '$2y$10$xP7M.f4s39Rf1s/LkqgYfOrxQc3Cm/0MGBT.yfTQMC.a1dH5eaLqG', 'member'),
(14, 'amal', 'test@test.nl', '$2y$10$VBh3SfymrG98.o.ZjKCawOQ7.o/dovH2tNwGD.BS8L6zTsziVuF12', 'member'),
(15, 'raslah', 'test@example.com', '$2y$10$7AWQ0U0KMajoEidWvg4B8uwAPjRO8iZ0QrE.wp8a.ytfLtS9ODZ0W', 'member'),
(16, 'anna', 'anna@gmial.com', '$2y$10$2ThGK.UBhgETiKTJxu1OkeDDpRTvImQTnW/PNiZX/HL7QS0iRGEeC', 'member'),
(17, 'appel', 'appel@gmail.com', '$2y$10$g.bXlpwbNZKeoxtfUqM3O.akaZxecDooJ0Qv2rX5mlBNiLSUv1D/u', 'member'),
(18, 'mam', 'mammam@gmail.com', '$2y$10$sZp7/ogta2ELHMua3Pdy/.5gDQgoBJDcfyvOel0DdX3UDTB42qck6', 'member'),
(19, 'mo', 'momomo@gmail.com', '$2y$10$2yqx.ov77bFJSlW69DooIup945GicJ8SfyTiPUUKhfo1OqIwXKjJS', 'member'),
(20, 'oma', 'oma@oma.com', '$2y$10$HM6eJNIhumLGxzYd4EjTgecRznAUQVfJOzs8IczweQ3DyxnMsnlLe', 'member'),
(21, 'dad', 'daddd@gmail.com', '$2y$10$bP.uetJRWYEQH03vJxPOeu2y7Wbl1GBmELBnBvFhtrTZwharulPNK', 'member'),
(22, 'Anina', 'Amina@outlook.com', '$2y$10$MXEbP5QFuZUuyoFyn.yihuvskeahPry6TQppKwP9Go0l2bpIga3a6', 'member'),
(23, 'tawheed', 'tawheed@gmail.com', '$2y$10$f/i2MXRGAqr0Vqd3k3gQqO9/8d5eBu1aG2t/gfhrRgyDZK/i6/tx.', 'member'),
(24, 'a', '123@gmail.nl', '$2y$10$p/So37.sxpUcWSSKBXJHquyutZiWkvjBbDqaIwZDmNB2oygXB1Xva', 'member'),
(25, '1234', '1234@gmail.nl', '$2y$10$eF8wu5Jbv/ig8m6lehAKpetFnWhlUFItGw83IaGrbF0eSoYwiYJqG', 'member'),
(26, 'admin', 'admin@gmail.nl', '$2y$10$2SgNOgUlQy9L4W7yEwYkMeULmL8e4OTDhj3ryz1eWylTHnbUgC0RG', 'admin'),
(30, 'user', 'user@gmail.com', '$2y$10$7gqKdrpiMMBMwWoDjkjezOu8/TKcvXdeqDZt6WcyXA9I4n/Hjb4Aa', 'member');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexen voor tabel `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_id` (`product_id`);

--
-- Indexen voor tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT voor een tabel `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=138;

--
-- AUTO_INCREMENT voor een tabel `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT voor een tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Beperkingen voor geëxporteerde tabellen
--

--
-- Beperkingen voor tabel `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`);

--
-- Beperkingen voor tabel `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
