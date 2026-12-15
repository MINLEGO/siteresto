-- Données de DÉMONSTRATION (associations inventées, pas des informations sur les vrais restaurants).
-- À lancer après iteration3_migration.sql, sur les données de resto2.sql. Relançable.
-- Les restaurants 10 et 11 restent volontairement sans type ; « fastfood » et « crepe » sans restaurant.
INSERT IGNORE INTO proposer (idR, idTC) VALUES
  (1, 10), (1, 11),
  (2, 8), (2, 10),
  (3, 2),
  (4, 1), (4, 11),
  (5, 3),
  (6, 1), (6, 9),
  (7, 1),
  (8, 1), (8, 5), (8, 6),
  (9, 10);
