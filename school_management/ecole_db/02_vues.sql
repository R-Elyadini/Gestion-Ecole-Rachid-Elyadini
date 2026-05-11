USE ecole_db;

CREATE OR REPLACE VIEW vue_bulletin AS
SELECT
  e.id_etudiant,
  e.matricule,
  CONCAT(e.prenom, ' ', e.nom) AS etudiant,
  f.nom AS filiere,
  c.id_cours,
  c.intitule,
  c.semestre,
  c.coefficient,
  ROUND(AVG(n.valeur), 2) AS note,
  CASE WHEN AVG(n.valeur) >= 10 THEN 'Valide' ELSE 'Non valide' END AS statut
FROM notes n
JOIN etudiants e ON n.id_etudiant = e.id_etudiant
JOIN filieres f ON e.id_filiere = f.id_filiere
JOIN cours c ON n.id_cours = c.id_cours
GROUP BY
  e.id_etudiant,
  e.matricule,
  e.prenom,
  e.nom,
  f.nom,
  c.id_cours,
  c.intitule,
  c.semestre,
  c.coefficient;
