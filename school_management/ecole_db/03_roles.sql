USE ecole_db;

CREATE USER IF NOT EXISTS 'ecole_admin'@'localhost' IDENTIFIED BY 'Admin@12345';
CREATE USER IF NOT EXISTS 'ecole_enseignant'@'localhost' IDENTIFIED BY 'Ens@12345';
CREATE USER IF NOT EXISTS 'ecole_etudiant'@'localhost' IDENTIFIED BY 'Etu@12345';

GRANT ALL PRIVILEGES ON ecole_db.* TO 'ecole_admin'@'localhost';
GRANT SELECT ON ecole_db.filieres TO 'ecole_enseignant'@'localhost';
GRANT SELECT ON ecole_db.etudiants TO 'ecole_enseignant'@'localhost';
GRANT SELECT ON ecole_db.cours TO 'ecole_enseignant'@'localhost';
GRANT SELECT, INSERT, UPDATE ON ecole_db.notes TO 'ecole_enseignant'@'localhost';
GRANT SELECT ON ecole_db.vue_bulletin TO 'ecole_etudiant'@'localhost';

FLUSH PRIVILEGES;
