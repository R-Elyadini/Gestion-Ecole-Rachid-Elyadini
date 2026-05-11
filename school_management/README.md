# Gestion Ecole / Universite

Application web PHP + MySQL pour gerer une ecole: filieres, enseignants, cours, etudiants, inscriptions, notes et bulletins.

## Prerequis

- XAMPP avec Apache et MySQL demarres
- PHP 8+
- phpMyAdmin

## Installation

1. Copier le dossier `school_management` dans `C:\xampp\htdocs\school_management`.
2. Ouvrir phpMyAdmin: `http://localhost/phpmyadmin`.
3. Importer les fichiers SQL dans cet ordre:
   - `ecole_db/01_schema.sql`
   - `ecole_db/02_vues.sql`
   - `ecole_db/04_donnees_demo.sql`
   - optionnel: `ecole_db/03_roles.sql`
4. Verifier la configuration dans `config/database.php`.
5. Ouvrir l'application: `http://localhost/school_management`.

## Comptes de test

Mot de passe pour tous les comptes demo: `password`

- Admin: `admin@ecole.test`
- Enseignant: `Ziani.messeghati@ecole.test`
- Etudiant: `rachid.elyadini@ecole.test`

## Fonctionnalites

- Authentification avec mots de passe haches
- Gestion des acces par role
- CRUD admin: filieres, enseignants, cours, etudiants
- Inscriptions des etudiants aux cours
- Saisie des notes par les enseignants sur leurs cours
- Calcul de moyennes ponderees
- Bulletin par etudiant
