-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Aug 13, 2015 at 08:09 PM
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `Cidade`
--

CREATE TABLE IF NOT EXISTS `Cidade` (
`idCidade` int(11) NOT NULL,
  `Estado_idEstado` int(11) NOT NULL,
  `Cidade` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `Pedidos_Cancelados`
--

CREATE TABLE IF NOT EXISTS `Pedidos_Cancelados` (
`id_Pedidos_Cancelados` int(11) NOT NULL,
  `Pedido_idPedido` int(11) DEFAULT NULL,
  `Motivo` varchar(255) DEFAULT NULL,
  `Data_Cancelamento` date DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
(6, 'Lorisvaldo', 'Lorisvaldo', '3b50f8ad0251414d4a8a38cad20f89ea', 'lorisvaldo123456@gmail.com', 'Usuario_Comun');

-- --------------------------------------------------------

--
-- Table structure for table `Venda`
--

CREATE TABLE IF NOT EXISTS `Venda` (
`idVenda` int(11) NOT NULL,
  `Pedido_idPedido` int(11) NOT NULL,
  `Data_Venda` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
MODIFY `idBairro` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Cidade`
--
ALTER TABLE `Cidade`
MODIFY `idCidade` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Compras`
--
ALTER TABLE `Compras`
MODIFY `idCompras` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Email`
--
ALTER TABLE `Email`
MODIFY `idEmail` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Endereco`
--
ALTER TABLE `Endereco`
MODIFY `idEndereco` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Estado`
--
ALTER TABLE `Estado`
MODIFY `id_Estado` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=28;
--
-- AUTO_INCREMENT for table `Estoque`
--
ALTER TABLE `Estoque`
MODIFY `idEstoque` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Pedido`
--
ALTER TABLE `Pedido`
MODIFY `idPedido` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Pedidos_Cancelados`
--
ALTER TABLE `Pedidos_Cancelados`
MODIFY `id_Pedidos_Cancelados` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `Pedido_Produto`
--
ALTER TABLE `Pedido_Produto`
MODIFY `idPedido_Produto` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Pessoa`
--
ALTER TABLE `Pessoa`
MODIFY `idPessoa` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Pessoa_Fisica`
--
ALTER TABLE `Pessoa_Fisica`
MODIFY `idPessoa_Fisica` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Pessoa_Juridica`
--
ALTER TABLE `Pessoa_Juridica`
MODIFY `idPessoa_Juridica` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Produto`
--
ALTER TABLE `Produto`
MODIFY `idProduto` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Telefone`
--
ALTER TABLE `Telefone`
MODIFY `idTelefone` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `Usuario`
--
ALTER TABLE `Usuario`
MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `Venda`
--
ALTER TABLE `Venda`
MODIFY `idVenda` int(11) NOT NULL AUTO_INCREMENT;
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
