-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Oct 05, 2015 at 02:45 PM
-- Server version: 5.6.21
-- PHP Version: 5.6.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `gessodoisirmaos`
--

-- --------------------------------------------------------

--
-- Table structure for table `Bairro`
--

CREATE TABLE IF NOT EXISTS `Bairro` (
`idBairro` int(11) NOT NULL,
  `Cidade_idCidade` int(11) NOT NULL,
  `Bairro` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Bairro`
--

INSERT INTO `Bairro` (`idBairro`, `Cidade_idCidade`, `Bairro`) VALUES
(1, 1, 'Pioneiro'),
(2, 1, 'Santa Efigênia'),
(3, 1, 'Santa Luzia'),
(4, 1, 'Canada'),
(5, 2, 'Vitoria'),
(6, 2, 'Alvorada'),
(7, 2, 'Vila Operária'),
(8, 2, 'Conjunto Madri'),
(9, 4, 'Jardim Verão'),
(10, 4, 'Jardim Primavera'),
(11, 3, 'Vila Brasil'),
(12, 3, 'Jardim Quebec');

-- --------------------------------------------------------

--
-- Table structure for table `Cidade`
--

CREATE TABLE IF NOT EXISTS `Cidade` (
`idCidade` int(11) NOT NULL,
  `Estado_idEstado` int(11) NOT NULL,
  `Cidade` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Cidade`
--

INSERT INTO `Cidade` (`idCidade`, `Estado_idEstado`, `Cidade`) VALUES
(1, 18, 'Paiçandu'),
(2, 18, 'Maringá'),
(3, 18, 'Londrina'),
(4, 18, 'Sarandi'),
(5, 18, 'Curitiba');

-- --------------------------------------------------------

--
-- Table structure for table `Compras`
--

CREATE TABLE IF NOT EXISTS `Compras` (
`idCompras` int(11) NOT NULL,
  `Produto_idProduto` int(11) NOT NULL,
  `Quantidade` int(11) DEFAULT NULL,
  `Data_compra` date DEFAULT NULL,
  `Total_Compra` float DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Compras`
--

INSERT INTO `Compras` (`idCompras`, `Produto_idProduto`, `Quantidade`, `Data_compra`, `Total_Compra`) VALUES
(1, 1, 50, '2015-01-06', 1725),
(2, 2, 50, '2015-02-05', 2395),
(3, 4, 50, '2015-04-20', 4812.5),
(4, 5, 50, '2015-08-13', 5295),
(5, 3, 50, '2015-08-13', 3645),
(6, 2, 10, '2015-08-14', 479),
(7, 6, 32, '2015-08-27', 1849.6),
(8, 9, 45, '2015-08-27', 5665.5),
(9, 7, 25, '2015-08-27', 1722.5),
(10, 8, 37, '2015-08-27', 2432.38),
(11, 9, 10, '2015-03-27', 1259),
(12, 10, 30, '2015-08-31', 4437);

--
-- Triggers `Compras`
--
DELIMITER //
CREATE TRIGGER `Tgr_atualiza_estoque` AFTER INSERT ON `compras`
 FOR EACH ROW UPDATE estoque SET Quantidade = Quantidade + NEW.Quantidade 
WHERE  Produto_idProduto = new.Produto_idProduto
//
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `Email`
--

CREATE TABLE IF NOT EXISTS `Email` (
`idEmail` int(11) NOT NULL,
  `Pessoa_idPessoa` int(11) NOT NULL,
  `Email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Email`
--

INSERT INTO `Email` (`idEmail`, `Pessoa_idPessoa`, `Email`) VALUES
(1, 1, 'willrock1968@hotmail.com'),
(2, 2, 'Rodrigo@gmail.com'),
(3, 3, 'amanda@gmail.com'),
(4, 4, 'cocamar.empresa@gmail.com'),
(5, 5, 'camposverdes@gmail.com'),
(6, 6, 'alexandre@gmail.com'),
(7, 7, 'will@gmail.com'),
(8, 8, 'rogeriomarques@gmail.com'),
(9, 9, 'bungue@gmail.com'),
(10, 10, 'coama@gmail.com'),
(11, 11, 'santoinacio@colegio.com.br'),
(12, 12, 'unicesumar@gmail.com'),
(13, 13, 'paulo@gmail.com'),
(14, 14, 'sergio@gmail.com'),
(15, 15, ''),
(16, 16, 'cris@gmail.com'),
(17, 17, 'elizete@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `Endereco`
--

CREATE TABLE IF NOT EXISTS `Endereco` (
`idEndereco` int(11) NOT NULL,
  `Pessoa_idPessoa` int(11) NOT NULL,
  `Bairro_idBairro` int(11) NOT NULL,
  `Endereco` varchar(255) DEFAULT NULL,
  `Complemento` varchar(255) DEFAULT NULL,
  `Referencia` varchar(255) DEFAULT NULL,
  `Cep` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Endereco`
--

INSERT INTO `Endereco` (`idEndereco`, `Pessoa_idPessoa`, `Bairro_idBairro`, `Endereco`, `Complemento`, `Referencia`, `Cep`) VALUES
(1, 1, 2, 'Cabo Antônio 258', 'Casa', 'Perto do Vercindes', '87140-000'),
(2, 2, 8, 'Rua São João 356', 'Apartamento', 'Perto do MPB BAR', '87250-000'),
(3, 3, 8, 'Rua Santos Dumont 365', 'Casa', 'Perto da UEL', '87190-000'),
(4, 4, 6, 'Rua Aclimação 958', 'Empresa', 'Perto do Big', '87969-580'),
(5, 5, 6, 'Rua São José 369', 'empresa', 'Perto da Usina', '87125-000'),
(6, 6, 3, 'Rua Novo Centro', 'AP', 'Favela do Portuga', '87144-564'),
(7, 7, 3, 'Rua Etelvino 256', 'Casa', 'Perto da estação do oficio ', '87250-000'),
(8, 8, 1, 'Rua itambe 654', 'Casa', 'perto do jardim pioneiro', '87250-000'),
(9, 9, 1, 'Estrada nova 1525', 'empresa', 'perto da coamo', '87565-656'),
(10, 10, 5, 'rua santo amaro 98', 'empresa', 'perto do big', '87250-000'),
(11, 11, 7, 'av maua 2570', 'colegio', 'na maua', '87240-000'),
(12, 12, 6, 'rua aclimação 655', 'centro universitario', 'perto do cidade alta', '87897-887'),
(13, 13, 6, 'rua das flores 658', 'casa', 'perto da tuiti ', '87250-000'),
(14, 14, 11, 'rua maringá 687', 'casa', 'perto do parque', '87250-000'),
(15, 15, 6, 'rua samanta silva 655', 'casa', 'perto da li', '89787-987'),
(16, 16, 5, 'rua dos amores 877', 'casa', 'perto do centro', '87140-000'),
(17, 17, 4, 'rua das torres 256', 'casa', 'perto de longe', '87250-000');

-- --------------------------------------------------------

--
-- Table structure for table `Estado`
--

CREATE TABLE IF NOT EXISTS `Estado` (
`id_Estado` int(11) NOT NULL,
  `Codigo_IBGE` varchar(255) DEFAULT NULL,
  `Sigla` varchar(255) DEFAULT NULL,
  `Estado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Estado`
--

INSERT INTO `Estado` (`id_Estado`, `Codigo_IBGE`, `Sigla`, `Estado`) VALUES
(1, '12', 'AC', 'Acre'),
(2, '27', 'AL', 'Alagoas'),
(3, '13', 'AM', 'Amazonas'),
(4, '16', 'AP', 'Amapá'),
(5, '29', 'BA', 'Bahia'),
(6, '23', 'CE', 'Ceará'),
(7, '53', 'DF', 'Distrito Federal'),
(8, '32', 'ES', 'Espírito Santo'),
(9, '52', 'GO', 'Goiás'),
(10, '21', 'MA', 'Maranhão'),
(11, '31', 'MG', 'Minas Gerais'),
(12, '50', 'MS', 'Mato Grosso do Sul'),
(13, '51', 'MT', 'Mato Grosso'),
(14, '15', 'PA', 'Pará'),
(15, '25', 'PB', 'Paraíba'),
(16, '26', 'PE', 'Pernambuco'),
(17, '22', 'PI', 'Piauí'),
(18, '41', 'PR', 'Paraná'),
(19, '33', 'RJ', 'Rio de Janeiro'),
(20, '24', 'RN', 'Rio Grande do Norte'),
(21, '11', 'RO', 'Rondônia'),
(22, '14', 'RR', 'Roraima'),
(23, '43', 'RS', 'Rio Grande do Sul'),
(24, '42', 'SC', 'Santa Catarina'),
(25, '28', 'SE', 'Sergipe'),
(26, '35', 'SP', 'São Paulo'),
(27, '17', 'TO', 'Tocantins');

-- --------------------------------------------------------

--
-- Table structure for table `Estoque`
--

CREATE TABLE IF NOT EXISTS `Estoque` (
`idEstoque` int(11) NOT NULL,
  `Produto_idProduto` int(11) NOT NULL,
  `Quantidade` int(11) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Estoque`
--

INSERT INTO `Estoque` (`idEstoque`, `Produto_idProduto`, `Quantidade`) VALUES
(1, 1, 13),
(2, 2, 21),
(3, 3, 21),
(4, 4, 17),
(5, 5, 13),
(6, 6, 10),
(7, 7, 7),
(8, 8, 17),
(9, 9, 28),
(10, 10, 20);

-- --------------------------------------------------------

--
-- Table structure for table `Pedido`
--

CREATE TABLE IF NOT EXISTS `Pedido` (
`idPedido` int(11) NOT NULL,
  `Pessoa_idPessoa` int(11) NOT NULL,
  `Situacao` varchar(255) DEFAULT NULL,
  `Data_Pedido` date DEFAULT NULL,
  `Data_Entrega` date DEFAULT NULL,
  `Total_Bruto` float DEFAULT NULL,
  `Desconto` float DEFAULT NULL,
  `Acrescimo` float DEFAULT NULL,
  `Total_Liquido` float DEFAULT NULL,
  `Observacao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Pedido`
--

INSERT INTO `Pedido` (`idPedido`, `Pessoa_idPessoa`, `Situacao`, `Data_Pedido`, `Data_Entrega`, `Total_Bruto`, `Desconto`, `Acrescimo`, `Total_Liquido`, `Observacao`) VALUES
(1, 1, 'Faturado', '2014-11-11', '2015-08-20', 1309.11, 25, 0, 1284.11, 'Primeiro Pedido '),
(2, 3, 'Faturado', '2015-01-07', '2015-08-28', 1878.38, 60, 10, 1828.38, 'Segundo Pedido'),
(3, 5, 'Faturado', '2015-02-20', '2015-08-21', 3212, 50, 0, 3162, ''),
(4, 2, 'Aberto', '2015-04-15', '2015-08-21', 1293.5, 25, 0, 1268.5, 'Quarto Pedido'),
(5, 2, 'Cancelado', '2015-06-08', '2015-08-14', 1883, 10, 0, 1883, 'Quinto Pedido'),
(6, 2, 'Aberto', '2015-08-14', '2015-08-21', 1648.38, 50, 0, 1598.38, ''),
(7, 6, 'Entregue', '2015-08-17', '2015-08-21', 2181.85, 25.9, 0, 2155.95, ''),
(8, 1, 'Faturado', '2015-08-17', '2015-08-20', 726.48, 0, 35, 761.48, ''),
(9, 17, 'Faturado', '2015-08-27', '2015-09-18', 951.2, 50, 10, 911.2, ''),
(10, 16, 'Aberto', '2015-08-27', '2015-09-15', 472.7, 65, 25, 432.7, ''),
(11, 16, 'Faturado', '2015-08-27', '2015-10-07', 962.58, 0, 0, 962.58, ''),
(12, 17, 'Aberto', '2015-08-28', '2015-09-16', 894.5, 50, 15.5, 860, ''),
(13, 6, 'Aberto', '2015-08-28', '2015-09-17', 594.5, 25, 0, 569.5, ''),
(14, 17, 'Aberto', '2015-08-28', '2015-08-31', 1517.35, 50, 0, 1467.35, ''),
(15, 1, 'Faturado', '2015-08-28', '0000-00-00', 1348.74, 0, 0, 1348.74, ''),
(16, 1, 'Aberto', '2015-08-28', '2015-11-10', 986.48, 25, 0, 961.48, ''),
(17, 2, 'Faturado', '2015-08-31', '2015-09-08', 1146.91, 35.5, 0, 1111.41, ''),
(18, 6, 'Faturado', '2015-08-31', '2015-09-16', 2572.81, 23.9, 0, 2548.91, '');

-- --------------------------------------------------------

--
-- Table structure for table `Pedidos_Cancelados`
--

CREATE TABLE IF NOT EXISTS `Pedidos_Cancelados` (
`id_Pedidos_Cancelados` int(11) NOT NULL,
  `Pedido_idPedido` int(11) DEFAULT NULL,
  `Motivo` varchar(255) DEFAULT NULL,
  `Data_Cancelamento` date DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `Pedidos_Cancelados`
--

INSERT INTO `Pedidos_Cancelados` (`id_Pedidos_Cancelados`, `Pedido_idPedido`, `Motivo`, `Data_Cancelamento`) VALUES
(1, 5, 'Cliente desistiu de comprar os produtos', '2015-08-14');

-- --------------------------------------------------------

--
-- Table structure for table `Pedido_Produto`
--

CREATE TABLE IF NOT EXISTS `Pedido_Produto` (
`idPedido_Produto` int(11) NOT NULL,
  `Pedido_idPedido` int(11) NOT NULL,
  `Produto_idProduto` int(11) NOT NULL,
  `Quantidade` int(11) DEFAULT NULL,
  `Situacao` varchar(255) DEFAULT NULL,
  `SubTotal` float DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Pedido_Produto`
--

INSERT INTO `Pedido_Produto` (`idPedido_Produto`, `Pedido_idPedido`, `Produto_idProduto`, `Quantidade`, `Situacao`, `SubTotal`) VALUES
(1, 1, 1, 3, 'Faturado', 128.7),
(2, 1, 2, 3, 'Faturado', 188.7),
(3, 1, 3, 3, 'Faturado', 247.5),
(4, 1, 4, 3, 'Faturado', 345.51),
(5, 1, 5, 3, 'Faturado', 398.7),
(6, 2, 1, 4, 'Faturado', 171.6),
(7, 2, 2, 4, 'Faturado', 251.6),
(8, 2, 3, 4, 'Faturado', 330),
(9, 2, 4, 4, 'Faturado', 460.68),
(10, 2, 5, 5, 'Faturado', 664.5),
(11, 3, 1, 10, 'Faturado', 429),
(12, 3, 2, 10, 'Faturado', 629),
(13, 3, 3, 10, 'Faturado', 825),
(14, 3, 5, 10, 'Faturado', 1329),
(15, 4, 2, 10, 'Aberto', 629),
(16, 4, 4, 0, 'Aberto', 0),
(17, 4, 5, 5, 'Aberto', 664.5),
(18, 5, 1, 10, 'Cancelado', 429),
(19, 5, 2, 10, 'Cancelado', 629),
(20, 5, 3, 10, 'Cancelado', 825),
(21, 6, 1, 6, 'Aberto', 257.4),
(22, 6, 4, 4, 'Aberto', 460.68),
(23, 6, 5, 7, 'Aberto', 930.3),
(24, 7, 5, 5, 'Entregue', 664.5),
(25, 7, 4, 5, 'Entregue', 575.85),
(26, 7, 3, 5, 'Entregue', 412.5),
(27, 7, 2, 5, 'Entregue', 314.5),
(28, 7, 1, 5, 'Entregue', 214.5),
(29, 8, 4, 4, 'Faturado', 460.68),
(30, 8, 5, 2, 'Faturado', 265.8),
(31, 9, 6, 5, 'Faturado', 444.75),
(32, 9, 7, 5, 'Faturado', 472.7),
(33, 9, 8, 5, 'Faturado', 594.5),
(34, 9, 9, 5, 'Faturado', 894.5),
(35, 10, 6, 2, 'Aberto', 177.9),
(36, 10, 7, 4, 'Aberto', 378.16),
(37, 10, 8, 1, 'Aberto', 118.9),
(38, 10, 9, 2, 'Aberto', 357.8),
(39, 11, 6, 2, 'Faturado', 177.9),
(40, 11, 7, 2, 'Faturado', 189.08),
(41, 11, 8, 2, 'Faturado', 237.8),
(42, 11, 9, 2, 'Faturado', 357.8),
(43, 12, 6, 5, 'Aberto', 444.75),
(44, 12, 7, 5, 'Aberto', 472.7),
(45, 12, 8, 5, 'Aberto', 594.5),
(46, 12, 9, 5, 'Aberto', 894.5),
(47, 13, 8, 5, 'Aberto', 594.5),
(48, 13, 9, 5, 'Aberto', 894.5),
(49, 14, 1, 5, 'Aberto', 214.5),
(50, 14, 2, 5, 'Aberto', 314.5),
(51, 14, 3, 5, 'Aberto', 412.5),
(52, 14, 4, 5, 'Aberto', 575.85),
(53, 15, 4, 2, 'Faturado', 230.34),
(54, 15, 9, 4, 'Faturado', 715.6),
(55, 15, 8, 2, 'Faturado', 237.8),
(56, 15, 3, 2, 'Faturado', 165),
(57, 16, 7, 2, 'Aberto', 189.08),
(58, 16, 6, 8, 'Aberto', 711.6),
(59, 16, 1, 2, 'Aberto', 85.8),
(60, 17, 1, 2, 'Faturado', 85.8),
(61, 17, 9, 4, 'Faturado', 715.6),
(62, 17, 4, 3, 'Faturado', 345.51),
(63, 18, 10, 10, 'Faturado', 2101.5),
(64, 18, 4, 3, 'Faturado', 345.51),
(65, 18, 2, 2, 'Faturado', 125.8);

--
-- Triggers `Pedido_Produto`
--
DELIMITER //
CREATE TRIGGER `Tgr_baixa_estoque` AFTER INSERT ON `pedido_produto`
 FOR EACH ROW UPDATE estoque SET Quantidade = Quantidade - NEW.Quantidade 
WHERE  Produto_idProduto = new.Produto_idProduto
//
DELIMITER ;
DELIMITER //
CREATE TRIGGER `Tgr_volta_estoque` AFTER UPDATE ON `pedido_produto`
 FOR EACH ROW IF (NEW.Situacao = 'CANCELADO') THEN
BEGIN UPDATE estoque as e SET e.Quantidade = e.Quantidade + NEW.Quantidade WHERE e.Produto_idProduto = NEW.Produto_idProduto; END; END IF
//
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `Pessoa`
--

CREATE TABLE IF NOT EXISTS `Pessoa` (
`idPessoa` int(11) NOT NULL,
  `Nome` varchar(255) DEFAULT NULL,
  `Observacao` varchar(255) DEFAULT NULL,
  `ativo` varchar(255) DEFAULT NULL,
  `data_cadastro` date DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Pessoa`
--

INSERT INTO `Pessoa` (`idPessoa`, `Nome`, `Observacao`, `ativo`, `data_cadastro`) VALUES
(1, 'Willian dos Reis de Souza', 'Primeiro Cliente', 'Ativo', '2015-08-13'),
(2, 'Rodrigo Thomaz de Souza da Silva', 'Segundo Cliente', 'Ativo', '2015-08-13'),
(3, 'Amanda Marinho dos Santos', 'Terceiro Cliente', 'Ativo', '2015-08-13'),
(4, 'Cocamar Industria', 'Quarto Cliente', 'Ativo', '2015-08-13'),
(5, 'Campos Verdes', 'Quinto Cliente', 'Ativo', '2015-08-13'),
(6, 'Alexandre Hungaro Vansan', 'Cliente novo', 'Ativo', '2015-08-17'),
(7, 'Willian Cesar', 'Cliente novo ', 'Ativo', '2015-08-17'),
(8, 'Rogério Marques ', '', 'Ativo', '2015-08-27'),
(9, 'Bunge ', '', 'Ativo', '2015-08-27'),
(10, 'Coamo Industria', '', 'Ativo', '2015-08-27'),
(11, 'Colégio  Santo Inácio ', '', 'Ativo', '2015-08-27'),
(12, 'Unicesumar Centro de Ensino', '', 'Ativo', '2015-08-27'),
(13, 'Paulo ', '', 'Ativo', '2015-08-27'),
(14, 'Sergio Ramos ', '', 'Ativo', '2015-08-27'),
(15, 'Patrick da Silva', '', 'Ativo', '2015-08-27'),
(16, 'Cristiane Shiela', '', 'Ativo', '2015-08-27'),
(17, 'Elizete Reiko ', '', 'Ativo', '2015-08-27');

-- --------------------------------------------------------

--
-- Table structure for table `Pessoa_Fisica`
--

CREATE TABLE IF NOT EXISTS `Pessoa_Fisica` (
`idPessoa_Fisica` int(11) NOT NULL,
  `Pessoa_idPessoa` int(11) DEFAULT NULL,
  `Cpf` varchar(255) DEFAULT NULL,
  `Rg` varchar(255) DEFAULT NULL,
  `Data_Nascimento` date DEFAULT NULL,
  `Genero` varchar(255) DEFAULT NULL,
  `Estado_Civil` varchar(255) DEFAULT NULL,
  `Conjugue` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `Pessoa_Fisica`
--

INSERT INTO `Pessoa_Fisica` (`idPessoa_Fisica`, `Pessoa_idPessoa`, `Cpf`, `Rg`, `Data_Nascimento`, `Genero`, `Estado_Civil`, `Conjugue`) VALUES
(1, 1, '058.622.609-51', '9.768.033 7', '1987-02-12', 'Masculino', 'Casado', 'natalia'),
(2, 2, '789.878.978-72', '8.987.897 8', '1996-07-10', 'Masculino', 'Casado', 'sabrina marques'),
(3, 3, '889.789.787-87', '9.879.878 7', '1992-01-10', 'Masculino', 'Casado', 'Tassio'),
(4, 6, '987.879.878-78', '9.878.979 8', '1985-10-10', 'Masculino', 'Casado', 'Veridiana'),
(5, 7, '879.879.878-78', '9.878.987 8', '1984-10-10', 'Masculino', 'Solteiro', ''),
(6, 8, '897.879.879-87', '9.879.878 8', '1985-06-10', 'Masculino', 'Casado', 'Rosangela Rodrigues'),
(7, 13, '898.798.788-87', '8.798.789 7', '2000-10-10', 'Masculino', 'Solteiro', ''),
(8, 14, '877.897.879-87', '7.897.898 7', '1997-10-12', 'Masculino', 'Solteiro', ''),
(9, 15, '897.879.87', '8.798.798 7', '2001-11-10', 'Masculino', 'Solteiro', ''),
(10, 16, '897.987.987-88', '8.897.897 7', '1985-10-10', 'Feminino', 'Casado', 'jorge'),
(11, 17, '897.878.77', '8.979.878 8', '1981-10-10', 'Feminino', 'Solteiro', '');

-- --------------------------------------------------------

--
-- Table structure for table `Pessoa_Juridica`
--

CREATE TABLE IF NOT EXISTS `Pessoa_Juridica` (
`idPessoa_Juridica` int(11) NOT NULL,
  `Pessoa_idPessoa` int(11) NOT NULL,
  `Razao_Social` varchar(255) DEFAULT NULL,
  `Cnpj` varchar(255) DEFAULT NULL,
  `Inscricao_Estadual` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Pessoa_Juridica`
--

INSERT INTO `Pessoa_Juridica` (`idPessoa_Juridica`, `Pessoa_idPessoa`, `Razao_Social`, `Cnpj`, `Inscricao_Estadual`) VALUES
(1, 4, 'Coperativa Agroindustrial', '78.987.897/89', '879878987'),
(2, 5, 'Comércio de Produtos Agricolas', '87.988.798/87', '897987897'),
(3, 9, 'Bunge comercio de cereais', '98.798.789/87', '79879879'),
(4, 10, 'Coama Agroindustria', '87.897.897/88', '8978978978'),
(5, 11, 'Colégio  Santo Inacio', '87.987.987/98', '432423432'),
(6, 12, 'Centro univeritario de maringá', '87.987.987/87', '46465489');

-- --------------------------------------------------------

--
-- Table structure for table `Produto`
--

CREATE TABLE IF NOT EXISTS `Produto` (
`idProduto` int(11) NOT NULL,
  `Produto` varchar(255) DEFAULT NULL,
  `Observacao` varchar(255) DEFAULT NULL,
  `Preco_compra` float DEFAULT NULL,
  `Preco_venda` float DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Produto`
--

INSERT INTO `Produto` (`idProduto`, `Produto`, `Observacao`, `Preco_compra`, `Preco_venda`) VALUES
(1, 'Moldura de Apoio 8 cm', 'Produto Pronto para moldura', 34.5, 42.9),
(2, 'Moldura de Apoio 10 cm', 'Produto pronto para moldura ', 47.9, 62.9),
(3, 'Moldura de Apoio 12 cm', 'Produto pronto para moldura', 72.9, 82.5),
(4, 'Moldura de Apoio 15 cm', 'Moldura pronta para apoio', 96.25, 115.17),
(5, 'Moldura de Apoio 20 cm', 'Moldura Pronta para apoio', 105.9, 132.9),
(6, 'Moldura de Apoio inclinada 8 CM', '', 57.8, 88.95),
(7, 'Moldura de Apoio inclinada 10 cm ', '', 68.9, 94.54),
(8, 'Moldura de Apoio inclinada 12 cm', '', 65.74, 118.9),
(9, 'Moldura de Apoio inclinada 15 cm', '', 125.9, 178.9),
(10, 'Moldura de Apoio inclinada 20 cm ', '', 147.9, 210.15);

--
-- Triggers `Produto`
--
DELIMITER //
CREATE TRIGGER `trg_atualiza_produto_estoque` AFTER INSERT ON `produto`
 FOR EACH ROW INSERT INTO estoque (Produto_idProduto, Quantidade) VALUES (NEW.idProduto, 0)
//
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `Telefone`
--

CREATE TABLE IF NOT EXISTS `Telefone` (
`idTelefone` int(11) NOT NULL,
  `Pessoa_idPessoa` int(11) NOT NULL,
  `Telefone1` varchar(255) DEFAULT NULL,
  `Tipo1` varchar(255) DEFAULT NULL,
  `Contato1` varchar(255) DEFAULT NULL,
  `Telefone2` varchar(255) DEFAULT NULL,
  `Tipo2` varchar(255) DEFAULT NULL,
  `Contato2` varchar(255) DEFAULT NULL,
  `Telefone3` varchar(255) DEFAULT NULL,
  `Tipo3` varchar(255) DEFAULT NULL,
  `Contato3` varchar(255) DEFAULT NULL,
  `Telefone4` varchar(255) DEFAULT NULL,
  `Tipo4` varchar(255) DEFAULT NULL,
  `Contato4` varchar(255) DEFAULT NULL,
  `Telefone5` varchar(255) DEFAULT NULL,
  `Tipo5` varchar(255) DEFAULT NULL,
  `Contato5` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Telefone`
--

INSERT INTO `Telefone` (`idTelefone`, `Pessoa_idPessoa`, `Telefone1`, `Tipo1`, `Contato1`, `Telefone2`, `Tipo2`, `Contato2`, `Telefone3`, `Tipo3`, `Contato3`, `Telefone4`, `Tipo4`, `Contato4`, `Telefone5`, `Tipo5`, `Contato5`) VALUES
(1, 1, '(44)3256-4548', 'Residencial', 'will', '(44)6589-7878', 'Residencial', 'will', '(44)3265-8989', 'Residencial', 'will', '(44)9696-8989', 'Residencial', 'will', '(44)9696-7978', 'Residencial', 'will'),
(2, 2, '(45)4679-8789', 'Residencial', 'Rodrigo', '(99)6898-9889', 'Residencial', 'Rodrigo', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', ''),
(3, 3, '(44)5678-8978', 'Residencial', 'Amanda', '(99)8989-7878', 'Residencial', 'Amanda', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', ''),
(4, 4, '(45)6489-7897', '', 'sergio', '(44)5687-8987', '', 'ricardo', '(44)5678-9878', '', 'Andressa', '', '', '', '', '', ''),
(5, 5, '(44)5687-9879', 'Residencial', 'Alessandro', '(44)8987-9878', 'Residencial', 'Fernanda', '(44)8798-7987', 'Residencial', 'Samantha', '(44)4578-9878', 'Residencial', 'moacir', '', 'Residencial', ''),
(6, 6, '(44)5687-89788', 'Residencial', 'alexandre', '(87)8979-8878', 'Residencial', 'alexandre', '(78)9879-8878', 'Residencial', 'alexandre', '(44)4456-5455', 'Residencial', 'alexandre', '(45)6545-6545', 'Residencial', 'alexandre'),
(7, 7, '(44)8978-9787', 'Residencial', 'will', '(44)8987-8987', '', 'will', '(78)7877-7745', '', 'will', '(44)8798-7888', '', 'will', '(89)8787-8788', '', 'will'),
(8, 8, '(54)6879-8798', 'Residencial', 'rodrigo', '(45)6879-8788', 'Residencial', 'ricardo', '(45)6878-9878', 'Residencial', 'maria', '(98)9898-8787', 'Residencial', 'rogerio', '(46)4897-8798', 'Residencial', 'rogerio'),
(9, 9, '(45)6487-8978', 'Residencial', 'leandro', '(45)6789-7898', 'Residencial', 'sandro', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', ''),
(10, 10, '(45)6454-8978', '', 'samara', '', '', '', '', '', '', '', '', '', '', '', ''),
(11, 11, '(45)6879-78978', 'Comercial', 'moreno', '(45)4654-8798', 'Comercial', 'sabrina', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', ''),
(12, 12, '(56)4654-8798', '', 'Ricardo ', '', '', '', '', '', '', '', '', '', '', '', ''),
(13, 13, '(89)8798-7897', 'Residencial', 'paulo', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', ''),
(14, 14, '(89)7897-89789', 'Residencial', 'sergio', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', ''),
(15, 15, '(56)4654-8997', 'Comercial', 'patrick', '', '', '', '', '', '', '', '', '', '', '', ''),
(16, 16, '(45)6489-9789', 'Residencial', 'cis', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', '', '', 'Residencial', ''),
(17, 17, '(87)9788-7887', 'Celular', 'Elizete', '', '', '', '', '', '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `Usuario`
--

CREATE TABLE IF NOT EXISTS `Usuario` (
`idUsuario` int(11) NOT NULL,
  `Nome` varchar(255) DEFAULT NULL,
  `Usuario` varchar(255) DEFAULT NULL,
  `Senha` varchar(255) DEFAULT NULL,
  `Email` varchar(255) DEFAULT NULL,
  `Nivel_Acesso` varchar(255) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Usuario`
--

INSERT INTO `Usuario` (`idUsuario`, `Nome`, `Usuario`, `Senha`, `Email`, `Nivel_Acesso`) VALUES
(4, 'Willian dos Reis de Souza', 'willrock', '92cea06f7c1259d7c64039c5d11a18bc', 'willrock1968@hotmail.com', 'Administrador'),
(6, 'Lorisvaldo', 'Lorisvaldo', '25d55ad283aa400af464c76d713c07ad', 'lorisvaldo123456@gmail.com', 'Usuario_Comun');

-- --------------------------------------------------------

--
-- Table structure for table `Venda`
--

CREATE TABLE IF NOT EXISTS `Venda` (
`idVenda` int(11) NOT NULL,
  `Pedido_idPedido` int(11) NOT NULL,
  `Data_Venda` date DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `Venda`
--

INSERT INTO `Venda` (`idVenda`, `Pedido_idPedido`, `Data_Venda`) VALUES
(1, 2, '2015-03-16'),
(2, 1, '2015-04-21'),
(3, 3, '2015-05-20'),
(4, 8, '2015-08-17'),
(5, 17, '2015-08-31'),
(6, 9, '2015-08-31'),
(7, 15, '2015-08-31'),
(8, 11, '2015-08-31'),
(9, 18, '2015-08-31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Bairro`
--
ALTER TABLE `Bairro`
 ADD PRIMARY KEY (`idBairro`,`Cidade_idCidade`), ADD KEY `fk_Bairro_Cidade1_idx` (`Cidade_idCidade`);

--
-- Indexes for table `Cidade`
--
ALTER TABLE `Cidade`
 ADD PRIMARY KEY (`idCidade`,`Estado_idEstado`), ADD KEY `fk_Cidade_Estado_idx` (`Estado_idEstado`);

--
-- Indexes for table `Compras`
--
ALTER TABLE `Compras`
 ADD PRIMARY KEY (`idCompras`,`Produto_idProduto`), ADD KEY `fk_Compras_Produto1_idx` (`Produto_idProduto`);

--
-- Indexes for table `Email`
--
ALTER TABLE `Email`
 ADD PRIMARY KEY (`idEmail`,`Pessoa_idPessoa`), ADD KEY `fk_Email_Pessoa1_idx` (`Pessoa_idPessoa`);

--
-- Indexes for table `Endereco`
--
ALTER TABLE `Endereco`
 ADD PRIMARY KEY (`idEndereco`,`Pessoa_idPessoa`,`Bairro_idBairro`), ADD KEY `fk_Endereco_Bairro1_idx` (`Bairro_idBairro`), ADD KEY `fk_Endereco_Pessoa1_idx` (`Pessoa_idPessoa`);

--
-- Indexes for table `Estado`
--
ALTER TABLE `Estado`
 ADD PRIMARY KEY (`id_Estado`);

--
-- Indexes for table `Estoque`
--
ALTER TABLE `Estoque`
 ADD PRIMARY KEY (`idEstoque`,`Produto_idProduto`), ADD KEY `fk_Estoque_Produto1_idx` (`Produto_idProduto`);

--
-- Indexes for table `Pedido`
--
ALTER TABLE `Pedido`
 ADD PRIMARY KEY (`idPedido`,`Pessoa_idPessoa`), ADD KEY `fk_Pedido_Pessoa1_idx` (`Pessoa_idPessoa`);

--
-- Indexes for table `Pedidos_Cancelados`
--
ALTER TABLE `Pedidos_Cancelados`
 ADD PRIMARY KEY (`id_Pedidos_Cancelados`), ADD KEY `Pedido_idPedido` (`Pedido_idPedido`);

--
-- Indexes for table `Pedido_Produto`
--
ALTER TABLE `Pedido_Produto`
 ADD PRIMARY KEY (`idPedido_Produto`,`Pedido_idPedido`,`Produto_idProduto`), ADD KEY `fk_Pedido_has_Produto_Produto1_idx` (`Produto_idProduto`), ADD KEY `fk_Pedido_has_Produto_Pedido1_idx` (`Pedido_idPedido`);

--
-- Indexes for table `Pessoa`
--
ALTER TABLE `Pessoa`
 ADD PRIMARY KEY (`idPessoa`);

--
-- Indexes for table `Pessoa_Fisica`
--
ALTER TABLE `Pessoa_Fisica`
 ADD PRIMARY KEY (`idPessoa_Fisica`), ADD KEY `Pessoa_idPessoa` (`Pessoa_idPessoa`);

--
-- Indexes for table `Pessoa_Juridica`
--
ALTER TABLE `Pessoa_Juridica`
 ADD PRIMARY KEY (`idPessoa_Juridica`,`Pessoa_idPessoa`), ADD KEY `fk_Pessoa_Juridica_Pessoa1_idx` (`Pessoa_idPessoa`);

--
-- Indexes for table `Produto`
--
ALTER TABLE `Produto`
 ADD PRIMARY KEY (`idProduto`);

--
-- Indexes for table `Telefone`
--
ALTER TABLE `Telefone`
 ADD PRIMARY KEY (`idTelefone`,`Pessoa_idPessoa`), ADD KEY `fk_Telefone_Pessoa1_idx` (`Pessoa_idPessoa`);

--
-- Indexes for table `Usuario`
--
ALTER TABLE `Usuario`
 ADD PRIMARY KEY (`idUsuario`);

--
-- Indexes for table `Venda`
--
ALTER TABLE `Venda`
 ADD PRIMARY KEY (`idVenda`,`Pedido_idPedido`), ADD KEY `fk_Venda_Pedido1_idx` (`Pedido_idPedido`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Bairro`
--
ALTER TABLE `Bairro`
MODIFY `idBairro` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `Cidade`
--
ALTER TABLE `Cidade`
MODIFY `idCidade` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `Compras`
--
ALTER TABLE `Compras`
MODIFY `idCompras` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `Email`
--
ALTER TABLE `Email`
MODIFY `idEmail` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `Endereco`
--
ALTER TABLE `Endereco`
MODIFY `idEndereco` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `Estado`
--
ALTER TABLE `Estado`
MODIFY `id_Estado` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=28;
--
-- AUTO_INCREMENT for table `Estoque`
--
ALTER TABLE `Estoque`
MODIFY `idEstoque` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `Pedido`
--
ALTER TABLE `Pedido`
MODIFY `idPedido` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=19;
--
-- AUTO_INCREMENT for table `Pedidos_Cancelados`
--
ALTER TABLE `Pedidos_Cancelados`
MODIFY `id_Pedidos_Cancelados` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `Pedido_Produto`
--
ALTER TABLE `Pedido_Produto`
MODIFY `idPedido_Produto` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=66;
--
-- AUTO_INCREMENT for table `Pessoa`
--
ALTER TABLE `Pessoa`
MODIFY `idPessoa` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `Pessoa_Fisica`
--
ALTER TABLE `Pessoa_Fisica`
MODIFY `idPessoa_Fisica` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `Pessoa_Juridica`
--
ALTER TABLE `Pessoa_Juridica`
MODIFY `idPessoa_Juridica` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `Produto`
--
ALTER TABLE `Produto`
MODIFY `idProduto` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `Telefone`
--
ALTER TABLE `Telefone`
MODIFY `idTelefone` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `Usuario`
--
ALTER TABLE `Usuario`
MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `Venda`
--
ALTER TABLE `Venda`
MODIFY `idVenda` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=10;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `Bairro`
--
ALTER TABLE `Bairro`
ADD CONSTRAINT `fk_Bairro_Cidade1` FOREIGN KEY (`Cidade_idCidade`) REFERENCES `cidade` (`idCidade`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Cidade`
--
ALTER TABLE `Cidade`
ADD CONSTRAINT `fk_Cidade_Estado` FOREIGN KEY (`Estado_idEstado`) REFERENCES `estado` (`id_Estado`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Compras`
--
ALTER TABLE `Compras`
ADD CONSTRAINT `fk_Compras_Produto1` FOREIGN KEY (`Produto_idProduto`) REFERENCES `produto` (`idProduto`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Email`
--
ALTER TABLE `Email`
ADD CONSTRAINT `fk_Email_Pessoa1` FOREIGN KEY (`Pessoa_idPessoa`) REFERENCES `pessoa` (`idPessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Endereco`
--
ALTER TABLE `Endereco`
ADD CONSTRAINT `fk_Endereco_Bairro1` FOREIGN KEY (`Bairro_idBairro`) REFERENCES `bairro` (`idBairro`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_Endereco_Pessoa1` FOREIGN KEY (`Pessoa_idPessoa`) REFERENCES `pessoa` (`idPessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Estoque`
--
ALTER TABLE `Estoque`
ADD CONSTRAINT `fk_Estoque_Produto1` FOREIGN KEY (`Produto_idProduto`) REFERENCES `produto` (`idProduto`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Pedido`
--
ALTER TABLE `Pedido`
ADD CONSTRAINT `fk_Pedido_Pessoa1` FOREIGN KEY (`Pessoa_idPessoa`) REFERENCES `pessoa` (`idPessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Pedidos_Cancelados`
--
ALTER TABLE `Pedidos_Cancelados`
ADD CONSTRAINT `pedidos_cancelados_ibfk_1` FOREIGN KEY (`Pedido_idPedido`) REFERENCES `pedido` (`idPedido`);

--
-- Constraints for table `Pedido_Produto`
--
ALTER TABLE `Pedido_Produto`
ADD CONSTRAINT `fk_Pedido_has_Produto_Pedido1` FOREIGN KEY (`Pedido_idPedido`) REFERENCES `pedido` (`idPedido`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_Pedido_has_Produto_Produto1` FOREIGN KEY (`Produto_idProduto`) REFERENCES `produto` (`idProduto`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Pessoa_Fisica`
--
ALTER TABLE `Pessoa_Fisica`
ADD CONSTRAINT `pessoa_fisica_ibfk_1` FOREIGN KEY (`Pessoa_idPessoa`) REFERENCES `pessoa` (`idPessoa`);

--
-- Constraints for table `Pessoa_Juridica`
--
ALTER TABLE `Pessoa_Juridica`
ADD CONSTRAINT `fk_Pessoa_Juridica_Pessoa1` FOREIGN KEY (`Pessoa_idPessoa`) REFERENCES `pessoa` (`idPessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Telefone`
--
ALTER TABLE `Telefone`
ADD CONSTRAINT `fk_Telefone_Pessoa1` FOREIGN KEY (`Pessoa_idPessoa`) REFERENCES `pessoa` (`idPessoa`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `Venda`
--
ALTER TABLE `Venda`
ADD CONSTRAINT `fk_Venda_Pedido1` FOREIGN KEY (`Pedido_idPedido`) REFERENCES `pedido` (`idPedido`) ON DELETE NO ACTION ON UPDATE NO ACTION;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
