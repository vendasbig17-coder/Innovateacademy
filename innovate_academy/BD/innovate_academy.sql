-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 24/11/2025 às 02:56
-- Versão do servidor: 9.1.0
-- Versão do PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `innovate_academy`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluno`
--

DROP TABLE IF EXISTS `aluno`;
CREATE TABLE IF NOT EXISTS `aluno` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `instituicao_ensino` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `matricula` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `celular` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `matricula` (`matricula`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `aluno`
--

INSERT INTO `aluno` (`id`, `nome`, `email`, `senha`, `instituicao_ensino`, `matricula`, `celular`, `data_nascimento`) VALUES
(1, 'Pedro Campos', 'pedro.aluno@teste.com', '$2a$12$u2M2a46.Kj8iJOkCaml.hu1HEm7Kct.56hNJTgGPJzkAWZgPg6tlO', 'Universidade XYZ', '35486790', '(11) 92123-4567', '2004-08-20'),
(2, 'Sofia Jordão', 'sofia.aluno@teste.com', '$2a$12$dC/oIFFXpjHEjNEZZ9FBtuCSAwG8bfCR9T5UW9uC9x2XyuKU6D4ZK', 'Colégio Maçã Verde', '75298465', '(21) 93876-5432', '2004-03-10'),
(3, 'Lucas Junior', 'lucas.aluno@teste.com', '$2a$12$w1gqVmdnO6EayqgJDJSCie5/hyRd/DJ1rJOIfheHE1ADLF006CZLG', 'Colégio Alfa', '38752369', '(31) 99999-9888', '2006-11-25'),
(5, 'Renan Sales', 'renan.aluno@teste.com', '$2a$12$yG/HruUZa0E96PvbiRkkLOna1idPm1F0CH7rGx5ASlYchW/BwxaRq', 'Unicid', '12345678', '(11) 94864-9325', '2005-09-24'),
(7, 'Luis', 'luis.aluno@teste.com', '$2a$12$8r.1OdXBfN5C2LDzd78C2.UiTXWa0swPfyW4mLICeG5LNcLOSBHFS', 'Colégio Maçã Verde', '18471984', '(11) 99999-8888', '2004-12-09'),
(8, 'João Lopes', 'joao.aluno@teste.com', '$2y$10$evIljTwvdaCSmrTgJZlsbOSoc.F54Ddt/lcFwVk1nun3YafMRq8va', 'Unicid', '98072184', '(11) 99999-9991', '2001-03-05');

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluno_frequencia`
--

DROP TABLE IF EXISTS `aluno_frequencia`;
CREATE TABLE IF NOT EXISTS `aluno_frequencia` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_aluno` int NOT NULL,
  `id_jogo` int NOT NULL,
  `id_turma` int NOT NULL,
  `data_realizacao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unico_registro` (`id_aluno`,`id_jogo`),
  KEY `fk_freq_aluno` (`id_aluno`),
  KEY `fk_freq_jogo` (`id_jogo`),
  KEY `fk_freq_turma` (`id_turma`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluno_nota`
--

DROP TABLE IF EXISTS `aluno_nota`;
CREATE TABLE IF NOT EXISTS `aluno_nota` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_aluno` int DEFAULT NULL,
  `nota` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unico_aluno` (`id_aluno`),
  KEY `id_aluno` (`id_aluno`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogo`
--

DROP TABLE IF EXISTS `jogo`;
CREATE TABLE IF NOT EXISTS `jogo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_poema` int DEFAULT NULL,
  `titulo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `missao` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tipo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tamanho_grade` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pontos` decimal(5,2) DEFAULT '0.20',
  PRIMARY KEY (`id`),
  KEY `id_poema` (`id_poema`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogo_cacapalavra`
--

DROP TABLE IF EXISTS `jogo_cacapalavra`;
CREATE TABLE IF NOT EXISTS `jogo_cacapalavra` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_jogo` int DEFAULT NULL,
  `palavra` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_jogo_cacapalavra_jogo` (`id_jogo`)
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogo_envio`
--

DROP TABLE IF EXISTS `jogo_envio`;
CREATE TABLE IF NOT EXISTS `jogo_envio` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_jogo` int NOT NULL,
  `id_turma` int NOT NULL,
  `data_envio` datetime NOT NULL,
  `data_inicio` datetime DEFAULT NULL,
  `data_fim` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_jogo` (`id_jogo`),
  KEY `id_turma` (`id_turma`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogo_quiz_pergunta`
--

DROP TABLE IF EXISTS `jogo_quiz_pergunta`;
CREATE TABLE IF NOT EXISTS `jogo_quiz_pergunta` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_jogo` int NOT NULL,
  `texto_pergunta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ordem` int DEFAULT '0',
  `pontos` decimal(5,2) DEFAULT '1.00',
  PRIMARY KEY (`id`),
  KEY `id_jogo` (`id_jogo`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogo_quiz_resposta`
--

DROP TABLE IF EXISTS `jogo_quiz_resposta`;
CREATE TABLE IF NOT EXISTS `jogo_quiz_resposta` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_pergunta` int NOT NULL,
  `texto_resposta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_correta` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `id_pergunta` (`id_pergunta`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `matricula`
--

DROP TABLE IF EXISTS `matricula`;
CREATE TABLE IF NOT EXISTS `matricula` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_aluno` int DEFAULT NULL,
  `id_turma` int DEFAULT NULL,
  `data_inscricao` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_aluno` (`id_aluno`),
  KEY `id_turma` (`id_turma`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `matricula`
--

INSERT INTO `matricula` (`id`, `id_aluno`, `id_turma`, `data_inscricao`) VALUES
(1, 1, 1, '2025-11-17'),
(2, 2, 3, '2025-11-17'),
(3, 3, 2, '2025-11-17'),
(4, 5, 1, '2025-11-17'),
(6, 7, 4, '2025-11-19'),
(7, 8, 3, '2025-11-22');

-- --------------------------------------------------------

--
-- Estrutura para tabela `poema`
--

DROP TABLE IF EXISTS `poema`;
CREATE TABLE IF NOT EXISTS `poema` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_professor` int DEFAULT NULL,
  `titulo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `texto` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_professor` (`id_professor`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `poema`
--

INSERT INTO `poema` (`id`, `id_professor`, `titulo`, `texto`) VALUES
(1, 1, 'Ou Isto ou Aquilo', 'Ou se tem chuva e não se tem sol,\r\nou se tem sol e não se tem chuva.\r\nOu se calça a luva e não se põe o anel,\r\nou se põe o anel e não se calça a luva.\r\nQuem sobe nos ares não fica no chão,\r\nquem fica no chão não sobe nos ares.\r\nÉ uma grande pena que não se possa\r\nestar ao mesmo tempo nos dois lugares!\r\nOu guardo o dinheiro e não compro o doce,\r\nou compro o doce e gasto o dinheiro.\r\nOu isto ou aquilo: ou isto ou aquilo...\r\ne vivo escolhendo o dia inteiro!\r\nNão sei se brinco, não sei se estudo,\r\nse saio correndo ou fico tranquilo.\r\nMas não consegui entender ainda\r\nqual é melhor: se é isto ou aquilo.'),
(2, 1, 'Soneto de Finalidade', 'De tudo, ao meu amor serei atento,\r\nAntes, e com tal zelo, e sempre, e tanto,\r\nQue mesmo em face do maior encanto\r\nDele se encante mais meu pensamento.\r\nQuero vivê-lo em cada vão momento\r\nE, em louvor, hei de espalhar meu canto,\r\nE rir meu riso e derramar meu pranto\r\nAo seu pesar ou seu contentamento.\r\nE, assim, quando, mais tarde, me procure\r\nQuem sabe a morte — angústia de quem vive,\r\nQuem sabe a solidão — fim de quem ama,\r\nEu possa me dizer do amor (que tive):\r\nQue não seja imortal, posto que é chama,\r\nMas que seja infinito enquanto dure.'),
(3, 1, 'Ora (direis) ouvir estrelas', 'Ora (direis) ouvir estrelas! Certo,\r\nPerdeste o senso!” E eu vos direi, no entanto,\r\nQue, para ouvi-las, muita vez desperto\r\nE abro as janelas, pálido de espanto…\r\nE conversamos toda a noite, enquanto\r\nA Via Láctea, como um pálio aberto,\r\nCintila. E, ao vir do sol, saudoso e em pranto,\r\nInda as procuro pelo céu deserto.\r\nDireis agora: “Tresloucado amigo!\r\nQue conversas com elas? Que sentido\r\nTem o que dizem, quando estão contigo?”\r\nE eu vos direi: “Amai para entendê-las!\r\nPois só quem ama pode ter ouvido\r\nCapaz de ouvir e de entender estrelas.”'),
(4, 1, 'Canção do Exílio', 'Minha terra tem palmeiras,\r\nOnde canta o Sabiá;\r\nAs aves, que aqui gorjeiam,\r\nNão gorjeiam como lá.\r\nNosso céu tem mais estrelas,\r\nNossas várzeas têm mais flores,\r\nNossos bosques têm mais vida,\r\nNossa vida mais amores.\r\nEm cismar, sozinho, à noite,\r\nMais prazer encontro eu lá;\r\nMinha terra tem palmeiras,\r\nOnde canta o Sabiá.\r\nMinha terra tem primores,\r\nQue tais não encontro eu cá;\r\nEm cismar — sozinho, à noite —\r\nMais prazer encontro eu lá;\r\nMinha terra tem palmeiras,\r\nOnde canta o Sabiá.\r\nNão permita Deus que eu morra,\r\nSem que eu volte para lá;\r\nSem que desfrute os primores\r\nQue não encontro por cá;\r\nSem qu’inda aviste as palmeiras,\r\nOnde canta o SabiÁ.'),
(11, 2, 'A Bailarina', 'Esta menina\r\ntão pequenina\r\nquer ser bailarina.\r\nNão conhece nem dó nem ré\r\nmas sabe ficar na ponta do pé.\r\nNão conhece nem mi nem fá\r\nMas inclina o corpo para cá e para lá\r\nNão conhece nem lá nem si\r\nmas fecha os olhos e sorri.'),
(12, 3, 'O Bicho', 'Vi ontem um bicho\r\nNa imundície do pátio\r\nCatando comida entre os detritos.\r\nQuando achava alguma coisa,\r\nNão examinava nem cheirava:\r\nEngolia com voracidade.\r\nO bicho não era um cão,\r\nNão era um gato,\r\nNão era um rato.\r\nO bicho, meu Deus, era um homem.'),
(13, 4, 'No meio do caminho', 'No meio do caminho tinha uma pedra\r\ntinha uma pedra no meio do caminho\r\ntinha uma pedra\r\nno meio do caminho tinha uma pedra.\r\nNunca me esquecerei desse acontecimento\r\nna vida de minhas retinas tão fatigadas.\r\nNunca me esquecerei que no meio do caminho\r\ntinha uma pedra\r\ntinha uma pedra no meio do caminho\r\nno meio do caminho tinha uma pedra.'),
(14, 2, 'As Borboletas', 'Brancas\r\nAzuis\r\nAmarelas\r\nE pretas\r\nBrincam\r\nNa luz\r\nAs belas\r\nBorboletas.\r\nBorboletas brancas\r\nSão alegres e francas.\r\nBorboletas azuis\r\nGostam muito de luz.\r\nAs amarelinhas\r\nSão tão bonitinhas!\r\nE as pretas, então...\r\nOh, que escuridão!'),
(15, 2, 'Leilão de Jardim', 'Quem me compra um jardim com flores?\r\nborboletas de muitas cores,\r\nlavadeiras e passarinhos,\r\novos verdes e azuis nos ninhos?\r\nQuem me compra este caracol?\r\nQuem me compra um raio de sol?\r\nUm lagarto entre o muro e a hera,\r\numa estátua da Primavera?'),
(16, 3, 'Motivo', 'Eu canto porque o instante existe\r\ne a minha vida está completa.\r\nNão sou alegre nem sou triste:\r\nsou poeta.\r\nIrmão das coisas fugidias,\r\nnão sinto gozo nem tormento.\r\nAtravesso noites e dias\r\nno vento.'),
(17, 3, 'José', 'E agora, José?\r\nA festa acabou,\r\na luz apagou,\r\no povo sumiu,\r\na noite esfriou,\r\ne agora, José?\r\ne agora, você?\r\nvocê que é sem nome,\r\nque zomba dos outros,\r\nvocê que faz versos,\r\nque ama, protesta?\r\ne agora, José?'),
(18, 4, 'Autopsicografia', 'O poeta é um fingidor.\r\nFinge tão completamente\r\nQue chega a fingir que é dor\r\nA dor que deveras sente.\r\nE os que leem o que escreve,\r\nNa dor lida sentem bem,\r\nNão as duas que ele teve,\r\nMas só a que eles não têm.'),
(19, 4, 'Mar Português', 'Ó mar salgado, quanto do teu sal\r\nSão lágrimas de Portugal!\r\nPor te cruzarmos, quantas mães choraram,\r\nQuantos filhos em vão rezaram!\r\nQuantas noivas ficaram por casar\r\nPara que fosses nosso, ó mar!\r\nValeu a pena? Tudo vale a pena\r\nSe a alma não é pequena.');

-- --------------------------------------------------------

--
-- Estrutura para tabela `professor`
--

DROP TABLE IF EXISTS `professor`;
CREATE TABLE IF NOT EXISTS `professor` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `instituicao_ensino` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `professor`
--

INSERT INTO `professor` (`id`, `nome`, `email`, `senha`, `instituicao_ensino`) VALUES
(1, 'Roberto', 'roberto.prof@teste.com', 'roberto123', 'Universidade XYZ'),
(2, 'Ana Maria', 'ana.prof@teste.com', 'anamaria123', 'Colégio Alfa'),
(3, 'Claudia', 'claudia.prof@teste.com', 'claudia123', 'Unicid'),
(4, 'Wilson', 'wilson.prof@teste.com', 'wilson123', 'Colégio Maçã Verde');

-- --------------------------------------------------------

--
-- Estrutura para tabela `turma`
--

DROP TABLE IF EXISTS `turma`;
CREATE TABLE IF NOT EXISTS `turma` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_professor` int DEFAULT NULL,
  `nome_turma` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `meta_checkins` int DEFAULT '20',
  PRIMARY KEY (`id`),
  KEY `id_professor` (`id_professor`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `turma`
--

INSERT INTO `turma` (`id`, `id_professor`, `nome_turma`, `meta_checkins`) VALUES
(1, 1, 'TURMA A', 20),
(2, 4, 'TURMA B', 20),
(3, 2, 'TURMA C', 20),
(4, 3, 'TURMA D', 20);

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `jogo_cacapalavra`
--
ALTER TABLE `jogo_cacapalavra`
  ADD CONSTRAINT `fk_jogo_cacapalavra_jogo` FOREIGN KEY (`id_jogo`) REFERENCES `jogo` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `jogo_envio`
--
ALTER TABLE `jogo_envio`
  ADD CONSTRAINT `jogo_envio_ibfk_1` FOREIGN KEY (`id_jogo`) REFERENCES `jogo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jogo_envio_ibfk_2` FOREIGN KEY (`id_turma`) REFERENCES `turma` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `jogo_quiz_pergunta`
--
ALTER TABLE `jogo_quiz_pergunta`
  ADD CONSTRAINT `fk_pergunta_jogo` FOREIGN KEY (`id_jogo`) REFERENCES `jogo` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `jogo_quiz_resposta`
--
ALTER TABLE `jogo_quiz_resposta`
  ADD CONSTRAINT `fk_resposta_pergunta` FOREIGN KEY (`id_pergunta`) REFERENCES `jogo_quiz_pergunta` (`id`) ON DELETE CASCADE;

DELIMITER $$
--
-- Eventos
--
DROP EVENT IF EXISTS `ev_limpar_jogos_expirados`$$
CREATE DEFINER=`root`@`localhost` EVENT `ev_limpar_jogos_expirados` ON SCHEDULE EVERY 30 SECOND STARTS '2025-11-15 12:47:49' ON COMPLETION NOT PRESERVE ENABLE DO DELETE FROM jogo_envio 
    WHERE 
        data_fim IS NOT NULL 
        AND data_fim <= NOW()$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
