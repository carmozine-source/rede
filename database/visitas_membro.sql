-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 28/12/2026 às 17:58
-- Versão do servidor: 10.5.29-MariaDB-log
-- Versão do PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `francaacif_2025`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `visitas_membro`
--

CREATE TABLE `visitas_membro` (
  `id` int(10) UNSIGNED NOT NULL,
  `membro_id` int(10) UNSIGNED NOT NULL,
  `empresa` varchar(255) DEFAULT NULL,
  `data` date NOT NULL,
  `empresa_visitada` varchar(255) NOT NULL,
  `nome_proprietario` varchar(255) NOT NULL,
  `faz_parte_rede` enum('Sim','Não') NOT NULL,
  `valor_negociado` decimal(10,2) DEFAULT 0.00,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `visitas_membro`
--
ALTER TABLE `visitas_membro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `membro_id` (`membro_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `visitas_membro`
--
ALTER TABLE `visitas_membro`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `visitas_membro`
--
ALTER TABLE `visitas_membro`
  ADD CONSTRAINT `visitas_membro_ibfk_1` FOREIGN KEY (`membro_id`) REFERENCES `membros` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
