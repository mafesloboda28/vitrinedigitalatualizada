-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           10.4.32-MariaDB - mariadb.org binary distribution
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.15.0.7171
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Copiando estrutura do banco de dados para sabores_marta
CREATE DATABASE IF NOT EXISTS `sabores_marta` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `sabores_marta`;

-- Copiando estrutura para tabela sabores_marta.pedidos
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_nome` varchar(120) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `itens` text NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela sabores_marta.pedidos: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela sabores_marta.produtos
CREATE TABLE IF NOT EXISTS `produtos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `categoria` enum('doce','salgado','kit') NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `unidade` varchar(30) NOT NULL DEFAULT 'unidade',
  `imagem_url` varchar(255) DEFAULT NULL,
  `disponivel` tinyint(1) NOT NULL DEFAULT 1,
  `estoque` int(11) NOT NULL DEFAULT 20,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela sabores_marta.produtos: ~8 rows (aproximadamente)
INSERT INTO `produtos` (`id`, `nome`, `categoria`, `descricao`, `preco`, `unidade`, `imagem_url`, `disponivel`, `estoque`, `criado_em`) VALUES
	(1, 'Cento de Brigadeiro Gourmet', 'doce', 'Feito com chocolate nobre 50% cacau e granulado belga macio.', 135.00, '100 unidades', 'imagens/brigadeiro.jpg', 1, 15, '2026-12-07 18:36:59'),
	(2, 'Bolo de Pote Ninho com Morango', 'doce', 'Massa fofinha de baunilha, creme de Leite Ninho e morangos frescos.', 14.00, 'Unidade (250ml)', 'imagens/bolo-pote.jpg', 1, 30, '2026-12-07 18:36:59'),
	(3, 'Pudim de Leite Condensado', 'doce', 'Textura lisa, sem furinhos e calda de caramelo dourada.', 65.00, 'Forma (1,2kg)', 'imagens/pudim.jpg', 1, 8, '2026-12-07 18:36:59'),
	(4, 'Cento de Coxinha de Frango', 'salgado', 'Massa cremosa de batata com recheio de frango desfiado.', 95.00, '100 unidades', 'imagens/coxinha.jpg', 1, 20, '2026-12-07 18:36:59'),
	(5, 'Cento de Salgados Variados', 'salgado', 'Mix com coxinha, bolinha de queijo, kibe e rissole.', 98.00, '100 unidades', 'imagens/salgados-variados.jpg', 1, 20, '2026-12-07 18:36:59'),
	(6, 'Empadinha de Palmito', 'salgado', 'Massa podre que derrete na boca com recheio de palmito.', 45.00, 'Bandeja 25 un.', 'imagens/empadinha.jpg', 1, 12, '2026-12-07 18:36:59'),
	(7, 'Kit Festa Completo', 'kit', '1 bolo recheado (2kg) + 200 salgados + 100 docinhos.', 260.00, 'Serve 20 pessoas', 'imagens/kit-festa.jpg', 1, 5, '2026-12-07 18:36:59'),
	(8, 'Kit Café da Tarde', 'kit', '1 bolo de cenoura com chocolate + 30 salgados + 15 brigadeiros.', 89.00, 'Serve 8 pessoas', 'imagens/kit-cafe.jpg', 1, 10, '2026-12-07 18:36:59');

-- Copiando estrutura para tabela sabores_marta.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(120) NOT NULL,
  `senha` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela sabores_marta.usuarios: ~1 rows (aproximadamente)
INSERT INTO `usuarios` (`id`, `email`, `senha`) VALUES
	(2, 'marta@sabores.com', '$2y$10$fHZfwToW0wsQGTpH79BcgeL3516wRiaLX95z1kSHlLnMmAX1Fm6GC');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
