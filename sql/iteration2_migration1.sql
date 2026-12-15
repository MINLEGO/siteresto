-- Migration 1 (itération 2) : un hash bcrypt fait 60 caractères, mdpU passe de varchar(50) à varchar(255)
ALTER TABLE utilisateur
  MODIFY mdpU varchar(255) DEFAULT NULL;
