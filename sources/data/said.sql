-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le :  lun. 29 juin 2020 à 08:38
-- Version du serveur :  10.4.10-MariaDB
-- Version de PHP :  7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `said`
--

-- --------------------------------------------------------

--
-- Structure de la table `commentaire`
--

DROP TABLE IF EXISTS `commentaire`;
CREATE TABLE IF NOT EXISTS `commentaire` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(255) NOT NULL,
  `dateEtHeure` datetime DEFAULT NULL,
  `commentaire` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `livre`
--

DROP TABLE IF EXISTS `livre`;
CREATE TABLE IF NOT EXISTS `livre` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `auteur` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `chemin` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `livre`
--

INSERT INTO `livre` (`id`, `titre`, `auteur`, `description`, `image`, `chemin`) VALUES
(1, 'Apprenez a programmer en Langage C', 'Open Classrooms', 'Si tu est null en programmation, cet cours est fait pour toi!', 'img/livres/C.jpg', 'pdf/C.pdf'),
(2, 'Support de cours JAVAScript', 'Cours gratuits PDF', 'Apprenez a creez des puissant sites web dynamiques avec JavaScript', 'img/livres/javascript.jpg', 'pdf/javascript.pdf'),
(3, 'Les bases de langages JAVA', 'Cours gratuits', 'Debuter la programmation avec JAVA ..Ce cours est fait pour toi!', 'img/livres/JAVA.jpg', 'pdf/java.pdf'),
(4, 'Apprenez Bootstrap', 'Open Classrooms', 'Decouvrez la merveille de bootstrap avec son systeme de grilles puissant.', 'img/livres/bootstrap.jpg', 'pdf/bootstrap.pdf'),
(5, 'Apprendre GTK (GiMP ToolKits)', 'Programmation Zenk-Security', 'Le but de ce tutorial sera de vous apprendre a coder, de facon simple, une application fenêtrée en utilisant GTK', 'img/livres/gtk.jpg', 'pdf/gtk.pdf'),
(6, 'Cours python pour les debutants', 'Cours gratuits', 'le devise est : Efficient + Rapide + Universel = Python', 'img/livres/python.jpg', 'pdf/python.pdf'),
(7, 'Modelisation et gestion des BD avec MySQL', 'Cours gratuit', 'Dans ce tutoriel vous apprendrez à modéliser une base de donnée en utilisant le logiciel Mysql', 'img/livres/mysql.jpg', 'pdf/mysql.pdf'),
(8, 'Apprendre JQuery', 'Best Cours programmation', 'Maitriser frameworks JQuery et explorer ses aouts et puissance', 'img/livres/jquery.jpg', 'pdf/jquery.pdf'),
(9, 'Creation des pages web dynamyques en PHP', 'Source inconnue', 'Apprennez a creer votre propre siteWeb dynamiques avec la puissance de PhP', 'img/livres/php.jpg', 'pdf/php.pdf'),
(10, 'la programmation en C++ moderne', 'Ze Best Cours ', 'En tant qu\'heritier du langage C, le C++ est d\'une grande efficacite.', 'img/livres/c++.jpg', 'pdf/c++.pdf'),
(11, 'Apprennez le langage HTML', 'www.ccim.be/ccim328/html/index.htm', 'Le HyperText Markup Language, generalement abrege HTML ou dans sa derniere version HTML5 est un langage de balisage', 'img/livres/html.jpg', 'pdf/html.pdf'),
(12, 'Cours Qt', 'par Thierry Vaira', 'une API orientee objet et developpee en C++, conjointement par The Qt Company et Qt Project', 'img/livres/qt.jpg', 'pdf/qt.pdf'),
(39, 'Conception orientee-Objets avec UML', 'par Rémi Bastide', 'UML est un langage pour visualiser, specifier,\r\nconcevoir et documenter les artefacts d\'un\r\nsysteme à base logicielle', 'img/livres/uml.jpg', 'pdf/uml.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `recherche`
--

DROP TABLE IF EXISTS `recherche`;
CREATE TABLE IF NOT EXISTS `recherche` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `motCle` varchar(255) NOT NULL,
  `dateEtHeure` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
