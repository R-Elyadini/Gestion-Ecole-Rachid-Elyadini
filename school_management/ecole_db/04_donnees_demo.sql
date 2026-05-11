USE ecole_db;

INSERT INTO filieres (nom, niveau, duree_annees) VALUES
('Informatique', 'Licence', 3),
('Gestion', 'Licence', 3),
('Mathematiques Appliquees', 'Master', 2);

INSERT INTO enseignants (nom, prenom, email, specialite) VALUES
('Messeghati', 'Ziani', 'Ziani.messeghati@ecole.test', 'Bases de donnees'),
('Alaoui', 'Mina', 'mina.alaoui@ecole.test', 'Developpement web'),
('Ziani', 'Rachid', 'rachid.ziani@ecole.test', 'Gestion de projet');

INSERT INTO etudiants (id_filiere, matricule, nom, prenom, email, date_naissance) VALUES
(1, 'INF-2026-001', 'Elyadini', 'Rachid', 'rachid.elyadini@ecole.test', '2004-02-10'),
(1, 'INF-2026-002', 'Berrada', 'Youssef', 'youssef.berrada@ecole.test', '2003-11-21'),
(2, 'GES-2026-001', 'Fassi', 'Imane', 'imane.fassi@ecole.test', '2004-06-15');

INSERT INTO cours (id_filiere, id_enseignant, intitule, coefficient, semestre) VALUES
(1, 1, 'SQL et modelisation', 2.0, 1),
(1, 2, 'Programmation PHP', 2.5, 1),
(2, 3, 'Management des organisations', 1.5, 1);

INSERT INTO inscriptions (id_etudiant, id_cours, annee_scolaire, statut) VALUES
(1, 1, '2025-2026', 'inscrit'),
(1, 2, '2025-2026', 'inscrit'),
(2, 1, '2025-2026', 'inscrit'),
(2, 2, '2025-2026', 'inscrit'),
(3, 3, '2025-2026', 'inscrit');

INSERT INTO notes (id_etudiant, id_cours, valeur, type_eval) VALUES
(1, 1, 15.50, 'Controle'),
(1, 1, 14.00, 'Examen'),
(1, 2, 16.00, 'Projet'),
(2, 1, 11.00, 'Controle'),
(2, 2, 13.50, 'Projet'),
(3, 3, 12.00, 'Examen');

INSERT INTO utilisateurs (nom, email, mot_de_passe, role, id_enseignant, id_etudiant) VALUES
('Administrateur', 'admin@ecole.test', '$2y$10$MuL8YH8Nl10vcztp0RQ5FOpMbwniT7m5HkoYc3NA5akjBQ7JfIH8e', 'admin', NULL, NULL),
('Ziani Messeghati', 'Ziani.messeghati@ecole.test', '$2y$10$MuL8YH8Nl10vcztp0RQ5FOpMbwniT7m5HkoYc3NA5akjBQ7JfIH8e', 'enseignant', 1, NULL),
('Rachid Elyadini', 'rachid.elyadini@ecole.test', '$2y$10$MuL8YH8Nl10vcztp0RQ5FOpMbwniT7m5HkoYc3NA5akjBQ7JfIH8e', 'etudiant', NULL, 1);
