-- Marche Fermier | MySQL 8 | Base vide uniquement. Migration incluse.
SET NAMES utf8mb4;

CREATE TABLE `commercant` (
  `id_commercant` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nom_boutique` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `gestionnaire` (
  `id_gestionnaire` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `jour_marche` (
  `id_jour` int NOT NULL,
  `date_marche` date NOT NULL,
  `heure_ouverture` time NOT NULL,
  `heure_fermeture` time NOT NULL,
  `statut` enum('ouvert','ferme') COLLATE utf8mb4_general_ci DEFAULT 'ouvert',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `reservation` (
  `id_reservation` int NOT NULL,
  `date_reservation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('confirmee','annulee') COLLATE utf8mb4_general_ci DEFAULT 'confirmee',
  `id_commercant` int NOT NULL,
  `id_stand` int NOT NULL,
  `id_jour` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `stand` (
  `id_stand` int NOT NULL,
  `numero` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `longueur` decimal(5,2) NOT NULL,
  `position` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `commercant`
  ADD PRIMARY KEY (`id_commercant`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `gestionnaire`
  ADD PRIMARY KEY (`id_gestionnaire`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `jour_marche`
  ADD PRIMARY KEY (`id_jour`);

ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`),
  ADD UNIQUE KEY `reservation_unique` (`id_commercant`,`id_jour`),
  ADD UNIQUE KEY `stand_unique` (`id_stand`,`id_jour`),
  ADD KEY `id_jour` (`id_jour`);

ALTER TABLE `stand`
  ADD PRIMARY KEY (`id_stand`),
  ADD UNIQUE KEY `numero` (`numero`);

ALTER TABLE `commercant`
  MODIFY `id_commercant` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `gestionnaire`
  MODIFY `id_gestionnaire` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `jour_marche`
  MODIFY `id_jour` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `reservation`
  MODIFY `id_reservation` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `stand`
  MODIFY `id_stand` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`id_commercant`) REFERENCES `commercant` (`id_commercant`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`id_stand`) REFERENCES `stand` (`id_stand`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_ibfk_3` FOREIGN KEY (`id_jour`) REFERENCES `jour_marche` (`id_jour`) ON DELETE CASCADE;

ALTER TABLE reservation
  ADD COLUMN active_marker TINYINT GENERATED ALWAYS AS (CASE WHEN statut = 'confirmee' THEN 1 ELSE NULL END) STORED,
  ADD INDEX idx_reservation_commercant (id_commercant),
  ADD INDEX idx_reservation_stand (id_stand),
  DROP INDEX reservation_unique,
  DROP INDEX stand_unique,
  ADD UNIQUE KEY reservation_unique (id_commercant, id_jour, active_marker),
  ADD UNIQUE KEY stand_unique (id_stand, id_jour, active_marker);