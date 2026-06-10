-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3308
-- Généré le : mer. 10 juin 2026 à 19:19
-- Version du serveur :  5.7.31
-- Version de PHP : 7.4.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `concours`
--

-- --------------------------------------------------------

--
-- Structure de la table `candidat`
--

DROP TABLE IF EXISTS `candidat`;
CREATE TABLE IF NOT EXISTS `candidat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `candidat`
--

INSERT INTO `candidat` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `date_inscription`) VALUES
(1, 'Sawadogo', 'Abdel Walid', 'abdelsawadogo06@gmail.com', '$2y$10$L/I5wzxDT3yLAzCWkPn57.2cH9P8jNqku8WZY03mV6pb7knFdoa6m', '2026-05-21 23:46:27'),
(2, 'Zou', 'Assanou Béranger', 'zouassanouberanger@gmail.com', '$2y$10$L/I5wzxDT3yLAzCWkPn57.2cH9P8jNqku8WZY03mV6pb7knFdoa6m', '2026-05-22 01:02:51');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom_client` varchar(100) NOT NULL,
  `produit` varchar(100) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` float NOT NULL,
  `montant` float NOT NULL,
  `date_commande` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `nom_client`, `produit`, `quantite`, `prix_unitaire`, `montant`, `date_commande`) VALUES
(7, 'Sawadogo Abdel Walid', 'Sujet d\'Informatique Technique - Session Principale', 7, 8000, 56000, '2026-05-22 20:57:36');

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date_envoi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id`, `nom`, `prenom`, `adresse`, `description`, `date_envoi`) VALUES
(1, 'Sawadogo', 'Abdel Walid', 'abdelsawadogo06@gmail.com', 'J\'ai un soucis', '2026-05-22 03:37:15'),
(2, 'Sawadogo', 'Abdel Walid', 'abdelsawadogo06@gmail.com', 'Je n\'ai plus de soucis', '2026-05-22 03:40:47'),
(3, 'Sawadogo', 'Abdel Walid', 'abdelsawadogo06@gmail.com', 'Bonjour merci pour le site', '2026-05-22 03:42:29'),
(4, 'Sawadogo', 'Abdel Walid', 'abdelsawadogo06@gmail.com', 'Bonjour merci pour le site', '2026-05-22 03:44:15'),
(5, 'Sawadogo', 'Abdel Walid', 'abdelsawadogo06@gmail.com', 'Bonjour je suis nouveau sur le site', '2026-05-22 04:18:31'),
(6, 'Sawadogo', 'Abdel Walid', 'abdelsawadogo06@gmail.com', 'Bonjour comment vas-tu?', '2026-05-22 07:05:19');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
