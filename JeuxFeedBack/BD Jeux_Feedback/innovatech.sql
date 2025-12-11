-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 11 déc. 2025 à 18:57
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `innovatech`
--

-- --------------------------------------------------------

--
-- Structure de la table `feedback`
--

CREATE TABLE `feedback` (
  `idFeedback` int(10) UNSIGNED NOT NULL,
  `note` int(10) UNSIGNED DEFAULT NULL,
  `commentaire` varchar(255) DEFAULT NULL,
  `idJeu` int(10) UNSIGNED NOT NULL,
  `idUtilisateur` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `feedback`
--

INSERT INTO `feedback` (`idFeedback`, `note`, `commentaire`, `idJeu`, `idUtilisateur`) VALUES
(2, 3, 'efzrsherheheh', 3, 1),
(3, 5, 'zaeeeeeeeeeeeeeeee', 2, 1),
(4, 1, 'cccccccccccccccccccccccccccccccccc', 3, 1),
(5, 4, 'ccccc cccc ccc', 2, 1),
(6, 5, 'gghhet,ùrkhhrmlhr', 4, 1),
(7, 2, 'fgfgfghhh', 6, 1),
(8, 1, 'c', 3, 1),
(9, 1, 'c', 3, 1),
(10, 5, 'cccccccc', 3, 1),
(11, 4, 'ccccccc', 4, 1),
(12, 5, 'cccccccc', 3, 1),
(13, 5, 'cccc', 6, 1),
(14, 5, 'cccccccccc', 6, 1),
(15, 5, 'cccccccccccccccccccccccccccccccccccc', 6, 1);

-- --------------------------------------------------------

--
-- Structure de la table `jeu`
--

CREATE TABLE `jeu` (
  `idJeu` int(10) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `lienJeu` varchar(2048) DEFAULT NULL,
  `categorie` varchar(100) DEFAULT NULL,
  `niveauImpact` varchar(50) DEFAULT NULL,
  `idAdmin` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `jeu`
--

INSERT INTO `jeu` (`idJeu`, `titre`, `description`, `lienJeu`, `categorie`, `niveauImpact`, `idAdmin`) VALUES
(2, 'test', 'aaaaaaaaaaaaaaaaaa', 'http://localhost/InnovaTech/view/BackOffice/addJeu.php', 'FPS', '50', NULL),
(3, 'test2', 'sxsdfddvcscfsdsds', 'http://localhost/InnovaTech/view/BackOffice/addJeu.php', 'FPS', '10', NULL),
(4, 'test3', 'qazzeedddccbfgn', 'http://localhost/InnovaTech/view/BackOffice/addJeu.php', 'xcdgb', '1', NULL),
(5, 'test4', 'asdcvbvbdd', 'http://localhost/InnovaTech/view/BackOffice/addJeu.php', 'hihiugiu', '2', NULL),
(6, 'test60', 'ggfeefdefggg', 'http://localhost/InnovaTech/view/BackOffice/addJeu.php', 'ghhghhh', '2', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`idFeedback`),
  ADD KEY `idJeu` (`idJeu`);

--
-- Index pour la table `jeu`
--
ALTER TABLE `jeu`
  ADD PRIMARY KEY (`idJeu`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `idFeedback` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `jeu`
--
ALTER TABLE `jeu`
  MODIFY `idJeu` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`idJeu`) REFERENCES `jeu` (`idJeu`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
