-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 08:23 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bd_forum`
--

-- --------------------------------------------------------

--
-- Table structure for table `t_motivo`
--

CREATE TABLE `t_motivo` (
  `id` int(11) NOT NULL,
  `motivo` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_motivo`
--

INSERT INTO `t_motivo` (`id`, `motivo`) VALUES
(1, 'Utilizador'),
(2, 'Violência'),
(3, 'Pornografia'),
(4, 'Racismo'),
(5, 'Publicidade'),
(6, 'Outros');

-- --------------------------------------------------------

--
-- Table structure for table `t_post`
--

CREATE TABLE `t_post` (
  `id` int(11) NOT NULL,
  `tema` varchar(20) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `texto` varchar(300) NOT NULL,
  `foto` varchar(300) DEFAULT '/pics/vazio.jpg',
  `id_user` int(11) NOT NULL,
  `apagado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_post`
--

INSERT INTO `t_post` (`id`, `tema`, `titulo`, `texto`, `foto`, `id_user`, `apagado`) VALUES
(1, 'Como a inteligência ', 'Como a inteligência artificial está transformando ', 'A inteligência artificial está cada vez mais presente em nossas vidas. Desde assistentes virtuais até ferramentas de criação de conteúdo, essa tecnologia vem transformando a maneira como trabalhamos, estudamos e nos comunicamos. Mas será que estamos preparados para todas essas mudanças?', 'https://images.unsplash.com/photo-1677442136019-21780ecad995', 2, 0),
(2, 'Lugares para conhece', '5 destinos incríveis para conhecer em Portugal', 'Portugal é um país cheio de paisagens encantadoras, cidades históricas e praias deslumbrantes. Do charme das ruas do Porto às águas cristalinas do Algarve, existem destinos para todos os gostos. Conheça alguns lugares que merecem entrar no seu roteiro de viagem.', 'https://images.unsplash.com/photo-1534008897995-27a23e859048', 11, 0);

-- --------------------------------------------------------

--
-- Table structure for table `t_resp`
--

CREATE TABLE `t_resp` (
  `id` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `texto` varchar(300) NOT NULL,
  `foto` varchar(300) DEFAULT '/pics/vazio.jpg',
  `apagado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_resp`
--

INSERT INTO `t_resp` (`id`, `id_post`, `id_user`, `texto`, `foto`, `apagado`) VALUES
(1, 1, 11, 'Ótimo tema!', 'https://img.magnific.com/vetores-gratis/icone-de-curtir-do-facebook_1017-8081.jpg?semt=ais_hybrid&w=740&q=80', 0);

-- --------------------------------------------------------

--
-- Table structure for table `t_user`
--

CREATE TABLE `t_user` (
  `id` int(11) NOT NULL,
  `nick` varchar(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `data_nasc` varchar(10) NOT NULL,
  `pass` varchar(20) NOT NULL,
  `foto` varchar(300) NOT NULL,
  `apagado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_user`
--

INSERT INTO `t_user` (`id`, `nick`, `nome`, `email`, `data_nasc`, `pass`, `foto`, `apagado`) VALUES
(14, 'ziboox', 'Igor', 'box@gmail.com', '6199-02-01', '123', 'https://static.nationalgeographicbrasil.com/files/styles/image_3200/public/75552.webp?w=1600&h=900', 0),
(15, 'admin', 'admin', 'admin@gmail.com', '1996-05-20', '9645', 'https://static.nationalgeographicbrasil.com/files/styles/image_3200/public/75552.webp?w=1600&h=900', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_motivo`
--
ALTER TABLE `t_motivo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `t_post`
--
ALTER TABLE `t_post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `t_resp`
--
ALTER TABLE `t_resp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `t_user`
--
ALTER TABLE `t_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nick_unico` (`nick`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `t_motivo`
--
ALTER TABLE `t_motivo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `t_post`
--
ALTER TABLE `t_post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `t_resp`
--
ALTER TABLE `t_resp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `t_user`
--
ALTER TABLE `t_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
