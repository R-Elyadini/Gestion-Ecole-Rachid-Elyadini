USE ecole_db;

UPDATE enseignants
SET nom = 'Messeghati',
    prenom = 'Ziani',
    email = 'Ziani.messeghati@ecole.test'
WHERE id_enseignant = 1;

UPDATE etudiants
SET nom = 'Elyadini',
    prenom = 'Rachid',
    email = 'rachid.elyadini@ecole.test'
WHERE id_etudiant = 1;

UPDATE utilisateurs
SET nom = 'Ziani Messeghati',
    email = 'Ziani.messeghati@ecole.test'
WHERE role = 'enseignant' AND id_enseignant = 1;

UPDATE utilisateurs
SET nom = 'Rachid Elyadini',
    email = 'rachid.elyadini@ecole.test'
WHERE role = 'etudiant' AND id_etudiant = 1;
