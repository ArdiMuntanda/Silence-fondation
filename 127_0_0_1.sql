-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 02 fév. 2022 à 12:52
-- Version du serveur :  10.4.13-MariaDB
-- Version de PHP : 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `silence`
--
CREATE DATABASE IF NOT EXISTS `silence` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `silence`;

-- --------------------------------------------------------

--
-- Structure de la table `actions`
--

DROP TABLE IF EXISTS `actions`;
CREATE TABLE IF NOT EXISTS `actions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `action` varchar(255) COLLATE utf8_bin NOT NULL,
  `description` text COLLATE utf8_bin NOT NULL,
  `photos` text COLLATE utf8_bin NOT NULL,
  `moment` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=62 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Déchargement des données de la table `actions`
--

INSERT INTO `actions` (`id`, `action`, `description`, `photos`, `moment`) VALUES
(1, 'Action numéro 1 de Silence fondation\r\n', 'La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée.', 'photos/Image  8.png,photos/Image \r\n 9.png,photos/Image 75.png', '2021-07-05'),
(2, 'Action numéro 1 de Silence fondation\r\n', 'La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée par l’évangile de Jésus- Christ. La Fondation nommée \"Silence Fondation\" repose sur les principes de la charité prônée.', 'photos/Image  9.png,photos/Image 75.png,photos/Image  8.png,photos/Image 75.png', '2021-07-05');

-- --------------------------------------------------------

--
-- Structure de la table `admin_msg`
--

DROP TABLE IF EXISTS `admin_msg`;
CREATE TABLE IF NOT EXISTS `admin_msg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` text COLLATE utf8_bin NOT NULL,
  `destinataires` varchar(255) COLLATE utf8_bin NOT NULL,
  `moment` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Structure de la table `apropos`
--

DROP TABLE IF EXISTS `apropos`;
CREATE TABLE IF NOT EXISTS `apropos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `histoire` text COLLATE utf8_bin NOT NULL,
  `vision` text COLLATE utf8_bin NOT NULL,
  `fonctionnement` text COLLATE utf8_bin NOT NULL,
  `president` text COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Déchargement des données de la table `apropos`
--

INSERT INTO `apropos` (`id`, `histoire`, `vision`, `fonctionnement`, `president`) VALUES
(1, '<p>Silence fondation, est une organisation une association sans but lucratif n&eacute;e d&#39;une ob&eacute;issance &agrave; la volont&eacute; divine. Un jour pendant qu&#39;il &eacute;tait dans son appartement, Sophos MULANG Seraphin, je&ucirc;ne entrepreneur congolais &eacute;tudiant en Chypre du nord, E&ucirc;t une vision dans laquelle il voyait un groupe des gens soutenir les pauvres dans leurs insuffisances. Plusieurs questions ont surgi dans son Esprit.&nbsp; Les jours ayant suivis ce jour, toutes les discussions, tous les partages qu&#39;il pouvait avoir avec les personnes de son environnement les ramenait toujours &agrave; l&#39;offrande aux orphelins et voil&agrave; il a alors compris que c&#39;&eacute;tait la volont&eacute; divine, soutenir les pauvres dans leurs insuffisances. Il s&#39;est prostern&eacute; face &agrave; la volont&eacute; supr&ecirc;me et ainsi fut lanc&eacute; Silence fondation le 07 f&eacute;vrier 2021 avec l&#39;aide de ses amis et anciens coll&egrave;gues d&#39;universit&eacute;. &nbsp;&nbsp;&nbsp;&nbsp;</p>\r\n', '<p>La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ.</p>\r\n', '<p>La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ.</p>\r\n\r\n<p>La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ.</p>\r\n', '<p>La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ. La Fondation nomm&eacute;e &quot;Silence Fondation&quot; repose sur les principes de la charit&eacute; pr&ocirc;n&eacute;e par l&rsquo;&eacute;vangile de J&eacute;sus- Christ.</p>\r\n');

-- --------------------------------------------------------

--
-- Structure de la table `factures`
--

DROP TABLE IF EXISTS `factures`;
CREATE TABLE IF NOT EXISTS `factures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_membre` varchar(255) COLLATE utf8_bin NOT NULL,
  `montant` int(11) NOT NULL,
  `monnaie` varchar(255) COLLATE utf8_bin NOT NULL,
  `motif` text COLLATE utf8_bin DEFAULT NULL,
  `moment` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Déchargement des données de la table `factures`
--

INSERT INTO `factures` (`id`, `id_membre`, `montant`, `monnaie`, `motif`, `moment`) VALUES
(1, 'S865001', 40, 'USD', 'contribution mensuelle', '2021-09-27'),
(2, 'S865001', 20, 'USD', NULL, '2021-09-27'),
(3, 'S865001', 20, 'USD', NULL, '2021-09-27'),
(4, 'S865001', 20, 'USD', NULL, '2021-09-27'),
(5, 'S865001', 20, 'USD', NULL, '2021-09-27');

-- --------------------------------------------------------

--
-- Structure de la table `forum_message`
--

DROP TABLE IF EXISTS `forum_message`;
CREATE TABLE IF NOT EXISTS `forum_message` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(255) COLLATE utf8_bin NOT NULL,
  `message` text COLLATE utf8_bin NOT NULL,
  `id_topic` int(11) NOT NULL,
  `id_reponse` int(11) DEFAULT NULL,
  `moment` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Structure de la table `membres`
--

DROP TABLE IF EXISTS `membres`;
CREATE TABLE IF NOT EXISTS `membres` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_membre` varchar(10) COLLATE utf8_bin DEFAULT NULL,
  `profil` text COLLATE utf8_bin DEFAULT NULL,
  `noms` varchar(255) COLLATE utf8_bin NOT NULL,
  `type` varchar(255) COLLATE utf8_bin NOT NULL DEFAULT 'Adhérent',
  `email` varchar(255) COLLATE utf8_bin NOT NULL,
  `tel` varchar(20) COLLATE utf8_bin NOT NULL,
  `mdp` text COLLATE utf8_bin DEFAULT NULL,
  `genre` varchar(1) COLLATE utf8_bin NOT NULL DEFAULT 'M',
  `nationalite` varchar(255) COLLATE utf8_bin NOT NULL,
  `naissance` date NOT NULL,
  `etat_civil` varchar(255) COLLATE utf8_bin NOT NULL,
  `fonction` varchar(255) COLLATE utf8_bin NOT NULL,
  `etude` varchar(255) COLLATE utf8_bin NOT NULL,
  `whatsapp` varchar(20) COLLATE utf8_bin NOT NULL,
  `adresse` text COLLATE utf8_bin NOT NULL,
  `source` varchar(255) COLLATE utf8_bin NOT NULL,
  `motif` text COLLATE utf8_bin NOT NULL,
  `contribution` varchar(10) COLLATE utf8_bin NOT NULL,
  `status` int(1) NOT NULL DEFAULT 0,
  `code_membre` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `moment` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Déchargement des données de la table `membres`
--

INSERT INTO `membres` (`id`, `id_membre`, `profil`, `noms`, `type`, `email`, `tel`, `mdp`, `genre`, `nationalite`, `naissance`, `etat_civil`, `fonction`, `etude`, `whatsapp`, `adresse`, `source`, `motif`, `contribution`, `status`, `code_membre`, `moment`) VALUES
(1, 'S865001', 'photos/6.jpg', 'Artios Nsiambote Muntanda', 'Adhérent', 'ardimuntanda1@gmail.com', '+905391099210', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 'M', 'congolaise', '2000-12-23', 'Célibataire', 'étudiant', 'Génie électrique et électronique', '+905391099210', 'rue Turgut Giray Budak Pasa, ville Girne', 'par Mr.Sophos', '                                                                                                                                                je veux adhérer parce que c\'est cool                                                                                                                                    ', '200$', 1, '1234', '2021-07-03'),
(3, 'S717003', NULL, 'Sophos Mulang', 'Administrateur', 'silencefondation@gmail.com', '+90 533 000 0000', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 'M', 'Congolaise', '2022-01-16', 'Célibataire', 'CEO de Silence society', 'Business administration', '+90 533 847 7056', 'kyrenia, Avenue sht. Aslan seckin , OZ-EN apart 2 porte 7', '-', '-', '500$', 1, '1234', '2022-01-16');

-- --------------------------------------------------------

--
-- Structure de la table `partenaires`
--

DROP TABLE IF EXISTS `partenaires`;
CREATE TABLE IF NOT EXISTS `partenaires` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `partenaire` varchar(255) COLLATE utf8_bin NOT NULL,
  `logo` text COLLATE utf8_bin NOT NULL,
  `moment` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Déchargement des données de la table `partenaires`
--

INSERT INTO `partenaires` (`id`, `partenaire`, `logo`, `moment`) VALUES
(5, 'Silence Society', 'logos/Plan de travail 1-2.png', '2021-09-23');

-- --------------------------------------------------------

--
-- Structure de la table `topics`
--

DROP TABLE IF EXISTS `topics`;
CREATE TABLE IF NOT EXISTS `topics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `topic` text COLLATE utf8_bin NOT NULL,
  `pseudo` varchar(255) COLLATE utf8_bin NOT NULL,
  `moment` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
