USE ecole_db;

-- Moyenne ponderee d'un etudiant par semestre.
SELECT
  e.matricule,
  CONCAT(e.prenom, ' ', e.nom) AS etudiant,
  c.semestre,
  ROUND(SUM(moyenne_cours.note * c.coefficient) / SUM(c.coefficient), 2) AS moyenne_generale
FROM (
  SELECT id_etudiant, id_cours, AVG(valeur) AS note
  FROM notes
  GROUP BY id_etudiant, id_cours
) moyenne_cours
JOIN etudiants e ON moyenne_cours.id_etudiant = e.id_etudiant
JOIN cours c ON moyenne_cours.id_cours = c.id_cours
WHERE e.id_etudiant = 1 AND c.semestre = 1
GROUP BY e.id_etudiant, c.semestre;

-- Liste des inscrits par cours.
SELECT c.intitule, e.matricule, e.nom, e.prenom, i.annee_scolaire, i.statut
FROM inscriptions i
JOIN cours c ON i.id_cours = c.id_cours
JOIN etudiants e ON i.id_etudiant = e.id_etudiant
ORDER BY c.intitule, e.nom;

-- Bulletin detaille.
SELECT * FROM vue_bulletin WHERE id_etudiant = 1 ORDER BY semestre, intitule;
