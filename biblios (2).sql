-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Tempo de geração: 10/12/2025 às 13:27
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
-- Banco de dados: `biblios`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `leitor`
--

CREATE TABLE `leitor` (
  `idLeitor` int(15) NOT NULL,
  `nomeLeitor` varchar(30) NOT NULL,
  `nascimento` date NOT NULL,
  `cpf` varchar(20) NOT NULL,
  `email` varchar(40) NOT NULL,
  `endereco` varchar(20) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `atividade` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `leitor`
--

INSERT INTO `leitor` (`idLeitor`, `nomeLeitor`, `nascimento`, `cpf`, `email`, `endereco`, `telefone`, `atividade`) VALUES
(1, 'Carlos Eduardo Andrade', '2007-06-12', '473610651', 'carlosandrade@gmail.com', 'Rua das Flores', '14998629432', 1),
(3, 'Lucas Sousa', '2008-09-04', '2147483647', 'lucassousa@gmail.com', 'Bosque dos Girassois', '14991061632', 1),
(4, 'Sophia Silverio Vilemor', '2009-05-26', '43583353811', 'sophiavilemor@gmail.com', 'Rua dos Cristais', '14885395638', 1),
(5, 'Vitor Alexandre Bazzo Cardoso', '2008-04-16', '45682270894', 'vitorbazzo@gmail.com', 'Rua Amarela', '14955375408', 1),
(6, 'Kamyla Rafaelly Vieira', '2026-01-07', '32516345852', 'kamylavieira@gmail.com', 'Rua das Árvores', '14972945829', 1),
(7, 'Ramón Gabriel de Souza Santos', '2009-08-28', '48264815811', 'ramongabriel@gmail.com', 'Rua do Campo', '14963715037', 1),
(10, 'Gustavo Lima Almeida', '2010-07-14', '43582253873', 'gustavo.lima@gmail.com', 'Rua das Pedras', '14998681532', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `livro`
--

CREATE TABLE `livro` (
  `idLivro` int(20) NOT NULL,
  `nomeLivro` varchar(50) NOT NULL,
  `isbn` text NOT NULL,
  `disponibilidade` tinyint(1) NOT NULL,
  `autor` varchar(20) NOT NULL,
  `genero` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `livro`
--

INSERT INTO `livro` (`idLivro`, `nomeLivro`, `isbn`, `disponibilidade`, `autor`, `genero`) VALUES
(1, 'Diario de Anne Frank', '978-8501044457', 1, 'Anne Frank', 'Autobiografia'),
(6, 'O Massacre da Família Hope', '978-8551009833', 1, 'Riley Sager', 'Suspense'),
(7, 'O Pequeno Príncipe', '978-8595081512', 1, 'Antoine de Saint-Exu', 'Literatura Infanto-Juvenil'),
(8, 'Malala, a menina que queria ir para a escola', '978-8574065729', 1, ' Adriana Carranca', 'Biografia'),
(9, 'Extraordinário', '978-8580572037', 1, 'R. J. Palacio', 'literatura juvenil'),
(10, 'Dom Quixote', '978-0060853976', 0, 'Miguel de Cervantes', 'Romance'),
(11, 'Harry Potter e a Pedra Filosofal', '978-0439708180', 0, 'J. K. Rowling', 'Fantasia'),
(12, 'O Apanhador no Campo de Centeio', '978-0316769485', 0, 'J. D. Salinger', 'Romance Moderno'),
(15, 'Os Gatos de Ulthar', '8786599056871', 1, 'H.P Lovecraft', 'Contos');

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimento`
--

CREATE TABLE `movimento` (
  `idMovimento` int(11) NOT NULL,
  `idLivro` int(11) NOT NULL,
  `idLeitor` int(11) NOT NULL,
  `tipoMovimento` int(11) NOT NULL,
  `disponibilidade` tinyint(1) NOT NULL,
  `dataMovimento` date NOT NULL,
  `dataDevolucao` date DEFAULT NULL,
  `observacao` varchar(100) NOT NULL,
  `previsaoDevolucao` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `movimento`
--

INSERT INTO `movimento` (`idMovimento`, `idLivro`, `idLeitor`, `tipoMovimento`, `disponibilidade`, `dataMovimento`, `dataDevolucao`, `observacao`, `previsaoDevolucao`) VALUES
(4, 9, 6, 0, 1, '2025-12-10', '2025-12-10', 'vvvv', '2025-12-17'),
(5, 6, 3, 0, 1, '2025-12-10', '2025-12-10', 'Lucas', '2025-12-15');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `usuario` varchar(15) NOT NULL,
  `senha` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`usuario`, `senha`) VALUES
('admin', '123');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `leitor`
--
ALTER TABLE `leitor`
  ADD PRIMARY KEY (`idLeitor`);

--
-- Índices de tabela `livro`
--
ALTER TABLE `livro`
  ADD PRIMARY KEY (`idLivro`);

--
-- Índices de tabela `movimento`
--
ALTER TABLE `movimento`
  ADD PRIMARY KEY (`idMovimento`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `leitor`
--
ALTER TABLE `leitor`
  MODIFY `idLeitor` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `livro`
--
ALTER TABLE `livro`
  MODIFY `idLivro` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `movimento`
--
ALTER TABLE `movimento`
  MODIFY `idMovimento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
