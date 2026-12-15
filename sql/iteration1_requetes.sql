-- Itération 1 · I1-04 · Équipe : à compléter
-- Objectif : obtenir le nom des restaurants et la note attribuée
-- dans les critiques de l’utilisateur demandé dans le sujet.
USE lmoulinetprima_resto2;
-- Récupérer les critiques de l'utilisateur jj.soueix@gmail.com
SELECT r.nomR,c.note FROM critiquer c JOIN utilisateur u ON u.idU = c.idU JOIN resto r ON r.idR = c.idR WHERE u.mailU = 'jj.soueix@gmail.com';

-- Écrire ici votre requête SELECT, puis la tester.
-- Reporter le résultat commenté dans docs/iteration1.md.
