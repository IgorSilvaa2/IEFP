-- ESTUDO: importa este ficheiro numa base de dados bd_forum vazia.
-- Esta versão exportada não contém contas, posts ou respostas; contém os seis motivos.
-- As relações de id_user e id_post são usadas no PHP, mas ainda não têm FOREIGN KEY.
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 07:25 PM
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

-- ESTUDO: Os motivos 2 a 6 são usados no bloqueio administrativo; 1 é a eliminação do utilizador.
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

-- ESTUDO: Cada post tem um id_user que identifica o autor. apagado = 0 significa ativo.
CREATE TABLE `t_post` (
  `id` int(11) NOT NULL,
  `tema` varchar(20) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `texto` varchar(300) NOT NULL,
  `foto` varchar(300) DEFAULT '/pics/vazio.jpg',
  `id_user` int(11) NOT NULL,
  `apagado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_resp`
--

-- ESTUDO: id_post identifica o post respondido; id_user identifica o autor da resposta.
CREATE TABLE `t_resp` (
  `id` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `texto` varchar(300) NOT NULL,
  `foto` varchar(300) DEFAULT '/pics/vazio.jpg',
  `apagado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_user`
--

-- ESTUDO: pass guarda o hash (255 caracteres); nick é único; foto guarda um URL.
CREATE TABLE `t_user` (
  `id` int(11) NOT NULL,
  `nick` varchar(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `data_nasc` varchar(10) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `foto` varchar(300) NOT NULL,
  `apagado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- ESTUDO: PRIMARY KEY identifica cada registo. UNIQUE impede nicknames duplicados.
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
-- ESTUDO: AUTO_INCREMENT gera IDs automaticamente, podendo existir saltos na numeração.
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
