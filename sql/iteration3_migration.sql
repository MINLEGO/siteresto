-- Migration 2 (itération 3) : types de cuisine.
-- Pas de USE : lancer le script sur la base du site (son nom change selon le serveur).
-- Relançable : les tables et les lignes déjà présentes sont conservées.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS typeCuisine (
  idTC bigint(20) NOT NULL,
  libelleTC varchar(50) NOT NULL,
  PRIMARY KEY (idTC),
  UNIQUE KEY libelleTC (libelleTC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Association restaurant <-> type : la clé primaire composée interdit les doublons
CREATE TABLE IF NOT EXISTS proposer (
  idR bigint(20) NOT NULL,
  idTC bigint(20) NOT NULL,
  PRIMARY KEY (idR, idTC),
  KEY idTC (idTC),
  CONSTRAINT proposer_ibfk_1 FOREIGN KEY (idR) REFERENCES resto (idR),
  CONSTRAINT proposer_ibfk_2 FOREIGN KEY (idTC) REFERENCES typeCuisine (idTC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO typeCuisine (idTC, libelleTC) VALUES
  (1, 'sud ouest'),
  (2, 'japonaise'),
  (3, 'orientale'),
  (4, 'fastfood'),
  (5, 'vegetarienne'),
  (6, 'vegan'),
  (7, 'crepe'),
  (8, 'sandwich'),
  (9, 'tartes'),
  (10, 'viande'),
  (11, 'grillade');
