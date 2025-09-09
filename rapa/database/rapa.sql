-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 21/06/2025 às 15:58
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `rapa`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `animal`
--

CREATE TABLE `animal` (
  `pet_id` int(11) NOT NULL,
  `pet_nome` varchar(35) DEFAULT NULL,
  `pet_especie` varchar(50) DEFAULT NULL,
  `pet_fase` varchar(25) DEFAULT NULL,
  `pet_desc` text DEFAULT NULL,
  `pet_sexo` varchar(6) DEFAULT NULL,
  `pet_status` varchar(12) DEFAULT NULL,
  `pet_foto` varchar(2048) DEFAULT NULL,
  `usuario_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `animal`
--

INSERT INTO `animal` (`pet_id`, `pet_nome`, `pet_especie`, `pet_fase`, `pet_desc`, `pet_sexo`, `pet_status`, `pet_foto`, `usuario_id`) VALUES
(16, 'Coelho Branco', 'leporidae', 'Jovem', 'Coelho Branco com orelha marrom desapareceu a 1 semana na Rua Tiradentes', 'macho', 'desaparecido', 'pet_6846f8b5af08e6.02738221.jpg', 4),
(17, 'Porco', 'Suidae', 'Filhote', 'Porca de 2 meses desapareceu a 3 dias perto do Jardim Ignez, qualquer informação entrar em contato', 'fêmea', 'desaparecido', 'pet_6846f929bf4e41.43112298.jpg', 4),
(19, 'Corvo', 'ave', 'Jovem', 'Corvo negro, manso e curioso.', 'macho', 'adocao', 'pet_6856b222d1cab9.13382942.png', 5),
(20, 'Égua', 'equinos', 'Adulto', 'Égua grávida de 1 mês, havia desaparecido a 2 dias, foi encontrada próxima do Jardim Santa Cruz', 'fêmea', 'achado', 'pet_6856b375526110.19338201.jpg', 5),
(21, 'Cão', 'canino', 'Jovem', 'Cão sem raça definida, cor caramelo e olhos castanhos escuros, é dócil mas bastante tímido.', 'macho', 'adocao', 'pet_6856b4ca1bfa98.72975590.jpg', 5),
(22, 'Vaca leiteira', 'canino', 'Adulto', 'Estava desaparecida a quase uma semana, foi encontrada na Vila São Sebastião.', 'fêmea', 'achado', 'pet_6856b60c517bc4.86103639.jpg', 5);

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacao`
--

CREATE TABLE `movimentacao` (
  `id_moviment` int(11) NOT NULL,
  `local_animal` varchar(500) DEFAULT NULL,
  `pet_id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `tipo_moviment` varchar(35) DEFAULT NULL,
  `data_hora` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pet_doacao`
--

CREATE TABLE `pet_doacao` (
  `id_doacao` int(11) NOT NULL,
  `data_hora` datetime DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `observacao` varchar(3500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `email_usuario` varchar(50) DEFAULT NULL,
  `senha_usuario` varchar(255) DEFAULT NULL,
  `nome_usuario` varchar(90) DEFAULT NULL,
  `tel_usuario` varchar(18) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `email_usuario`, `senha_usuario`, `nome_usuario`, `tel_usuario`) VALUES
(4, 'lemes@gmail.com', '$2y$10$mib/tzus2FyrTwJhll2T8OM4xnT.aY0DActpG55ec2KNUGE2PzFYy', 'Eduardo', '+55(16) 8437-3343'),
(5, 'joyce_linda@gmail.com', '$2y$10$YzHQ7Jk07DMT0n0QA7VIWuFQDcfO.k7hzj73X8xxAkaL5tIRbTFPq', 'Joyce', '+55(34) 3423-4242');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usu_interesse`
--

CREATE TABLE `usu_interesse` (
  `id_inter` int(11) NOT NULL,
  `data_hora` datetime DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usu_pet`
--

CREATE TABLE `usu_pet` (
  `id_usu_pet` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `animal`
--
ALTER TABLE `animal`
  ADD PRIMARY KEY (`pet_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `movimentacao`
--
ALTER TABLE `movimentacao`
  ADD PRIMARY KEY (`id_moviment`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Índices de tabela `pet_doacao`
--
ALTER TABLE `pet_doacao`
  ADD PRIMARY KEY (`id_doacao`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- Índices de tabela `usu_interesse`
--
ALTER TABLE `usu_interesse`
  ADD PRIMARY KEY (`id_inter`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Índices de tabela `usu_pet`
--
ALTER TABLE `usu_pet`
  ADD PRIMARY KEY (`id_usu_pet`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `animal`
--
ALTER TABLE `animal`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `movimentacao`
--
ALTER TABLE `movimentacao`
  MODIFY `id_moviment` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pet_doacao`
--
ALTER TABLE `pet_doacao`
  MODIFY `id_doacao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `usu_interesse`
--
ALTER TABLE `usu_interesse`
  MODIFY `id_inter` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usu_pet`
--
ALTER TABLE `usu_pet`
  MODIFY `id_usu_pet` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `animal`
--
ALTER TABLE `animal`
  ADD CONSTRAINT `animal_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id_usuario`);

--
-- Restrições para tabelas `movimentacao`
--
ALTER TABLE `movimentacao`
  ADD CONSTRAINT `movimentacao_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `animal` (`pet_id`),
  ADD CONSTRAINT `movimentacao_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Restrições para tabelas `pet_doacao`
--
ALTER TABLE `pet_doacao`
  ADD CONSTRAINT `pet_doacao_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `pet_doacao_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `animal` (`pet_id`);

--
-- Restrições para tabelas `usu_interesse`
--
ALTER TABLE `usu_interesse`
  ADD CONSTRAINT `usu_interesse_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `usu_interesse_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `animal` (`pet_id`);

--
-- Restrições para tabelas `usu_pet`
--
ALTER TABLE `usu_pet`
  ADD CONSTRAINT `usu_pet_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `animal` (`pet_id`),
  ADD CONSTRAINT `usu_pet_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
