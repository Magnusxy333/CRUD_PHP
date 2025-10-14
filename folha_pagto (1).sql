-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Oct 13, 2025 at 08:23 PM
-- Server version: 5.6.13
-- PHP Version: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `folha_pagto`
--
CREATE DATABASE IF NOT EXISTS `folha_pagto` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `folha_pagto`;

-- --------------------------------------------------------

--
-- Table structure for table `tb_funcionarios`
--

CREATE TABLE IF NOT EXISTS `tb_funcionarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `N_Registro` varchar(20) DEFAULT NULL,
  `Nome_Funcionario` varchar(100) DEFAULT NULL,
  `data_admissao` date DEFAULT NULL,
  `cargo` varchar(50) DEFAULT NULL,
  `qtde_salarios` decimal(5,2) DEFAULT NULL,
  `salario_bruto` decimal(10,2) DEFAULT NULL,
  `inss` decimal(10,2) DEFAULT NULL,
  `salario_liquido` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=125 ;

--
-- Dumping data for table `tb_funcionarios`
--

INSERT INTO `tb_funcionarios` (`id`, `N_Registro`, `Nome_Funcionario`, `data_admissao`, `cargo`, `qtde_salarios`, `salario_bruto`, `inss`, `salario_liquido`) VALUES
(65, '1', 'HUMBERTO LUIZ DE TOLEDO', '1995-07-11', 'Desenvolvedor', '8.00', '11296.00', '1242.56', '10053.44'),
(66, '2', 'JOÃO CARLOS DE SOUZA', '1990-12-23', 'Engenheiro de Software', '12.00', '16944.00', '1863.84', '15080.16'),
(67, '3', 'AFONSO HENRIQUES NETO', '2008-03-15', 'Gerente de Projetos', '8.00', '11296.00', '1242.56', '10053.44'),
(68, '4', 'BRUNO ZOLOTAREFF DOS SANTOS', '2015-09-01', 'Desenvolvedor', '5.00', '7060.00', '776.60', '6283.40'),
(69, '5', 'CARLOS ALBERTO VAZ', '2021-07-20', 'Assistente Administrativo', '3.00', '4236.00', '465.96', '3770.04'),
(70, '6', 'CRISTINA BLANCO PADOVANI', '2004-11-10', 'Engenheiro de Software', '9.00', '12708.00', '1397.88', '11310.12'),
(71, '7', 'DENER EVANGELISTA DA CRUZ', '2018-05-25', 'Analista de Sistemas', '5.00', '7060.00', '776.60', '6283.40'),
(72, '8', 'JORGINA FRANCISCA SEVERINO DOS SANTOS', '1998-12-01', 'Gerente de Projetos', '8.00', '11296.00', '1242.56', '10053.44'),
(73, '9', 'LUIZ TOMAZ FILHO', '2003-04-03', 'Engenheiro de Software', '7.00', '9884.00', '1087.24', '8796.76'),
(74, '10', 'RAFAEL ALJONA ORTEGA', '2019-10-17', 'Designer', '4.00', '5648.00', '621.28', '5026.72'),
(75, '11', 'CLAUDIA OLIVEIRA', '2002-09-12', 'Gerente de Projetos', '8.00', '11296.00', '1242.56', '10053.44'),
(76, '12', 'CRISTHIANE BONASORTE DOS REIS', '2005-04-18', 'Engenheiro de Software', '9.00', '12708.00', '1397.88', '11310.12'),
(77, '13', 'DARLI REGINA PASCHOALINI VACCARI', '1999-07-22', 'Gerente de Projetos', '9.00', '12708.00', '1397.88', '11310.12'),
(78, '14', 'DERMEVAL SANTOS CERQUEIRA', '2006-11-05', 'Engenheiro de Software', '8.00', '11296.00', '1242.56', '10053.44'),
(79, '15', 'JOSÉ FLÁVIO MESSIAS', '2001-01-29', 'Analista de Sistemas', '7.00', '9884.00', '1087.24', '8796.76'),
(80, '16', 'LUIZ PERETTI', '2004-03-10', 'Engenheiro de Software', '8.00', '11296.00', '1242.56', '10053.44'),
(81, '17', 'LUCINEIDE BISPO DOS REIS LUZ', '2016-06-14', 'Analista de Sistemas', '6.00', '8472.00', '931.92', '7540.08'),
(82, '18', 'MAURO ARAÚJO DE SOUSA', '2017-08-28', 'Desenvolvedor', '5.00', '7060.00', '776.60', '6283.40'),
(83, '19', 'MIGUEL FERREIRA LUZ', '2014-02-17', 'Analista de Sistemas', '6.00', '8472.00', '931.92', '7540.08'),
(84, '20', 'RAIMUNDO DONIZETE DE CAMARGO', '2015-11-03', 'Designer', '5.00', '7060.00', '776.60', '6283.40'),
(85, '21', 'RENATO MARQUES DE BARROS', '2020-04-01', 'Designer', '4.00', '5648.00', '621.28', '5026.72'),
(86, '22', 'RENNAN SANTOS DE ARAUJO', '2022-01-05', 'Assistente Administrativo', '3.00', '4236.00', '465.96', '3770.04'),
(87, '23', 'SEBASTIÃO GONÇALVES DE CAMPOS', '2019-07-11', 'Designer', '4.00', '5648.00', '621.28', '5026.72'),
(88, '24', 'SERGIO AUGUSTO DE MELLO SENRA', '2021-03-20', 'Assistente Administrativo', '3.00', '4236.00', '465.96', '3770.04'),
(89, '25', 'SERGIO LUIZ VOLPIANO', '2018-12-19', 'Desenvolvedor', '5.00', '7060.00', '776.60', '6283.40'),
(90, '26', 'SIRLEI NASCIMENTO', '2020-10-08', 'Analista de Sistemas', '4.00', '5648.00', '621.28', '5026.72'),
(91, '27', 'TANIA REGINA EXPOSITO FERREIRA', '2023-05-15', 'Assistente Administrativo', '3.00', '4236.00', '465.96', '3770.04'),
(92, '28', 'VALDIR PIRES DE ALMEIDA', '2016-09-01', 'Desenvolvedor', '5.00', '7060.00', '776.60', '6283.40'),
(93, '29', 'VIVIANE DA CUNHA', '2022-11-21', 'Assistente Administrativo', '3.00', '4236.00', '465.96', '3770.04'),
(94, '30', 'WALQUIRIA NOGUEIRA', '2019-03-05', 'Analista de Sistemas', '6.00', '8472.00', '931.92', '7540.08'),
(115, '31', 'SILVIO CÉSAR DE OLIVEIRA', '2007-02-14', 'Engenheiro de Software', '8.00', '11296.00', '1242.56', '10053.44'),
(116, '32', 'CELSO LUIZ PEREIRA', '2014-04-20', 'Gerente de Projetos', '9.00', '12708.00', '1397.88', '11310.12'),
(117, '33', 'DIOGO OLIVEIRA MENDES', '2023-01-10', 'Designer', '4.00', '5648.00', '621.28', '5026.72'),
(118, '34', 'ELIANA CONCEIÇÃO SILVA', '2017-11-15', 'Analista de Sistemas', '5.00', '7060.00', '776.60', '6283.40'),
(119, '35', 'FELIPE BASTOS DE SOUZA', '2000-08-03', 'Engenheiro de Software', '12.00', '16944.00', '1863.84', '15080.16'),
(120, '36', 'GABRIELA SANTOS', '2021-06-05', 'Desenvolvedor', '5.00', '7060.00', '776.60', '6283.40'),
(121, '37', 'HELENA ALMEIDA PAULA', '2018-02-09', 'Gerente de Projetos', '8.00', '11296.00', '1242.56', '10053.44'),
(122, '38', 'IGOR DIAS PEREIRA', '2006-12-07', 'Analista de Sistemas', '7.00', '9884.00', '1087.24', '8796.76'),
(123, '39', 'JULIANA LIMA COSTA', '2020-09-17', 'Assistente Administrativo', '3.00', '4236.00', '465.96', '3770.04'),
(124, '40', 'KAREN MENDES DE BRITO', '2015-05-30', 'Desenvolvedor', '6.00', '8472.00', '931.92', '7540.08');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
