# Rapport du Projet: Gestion d'une Ecole

## 1. Introduction

Ce projet consiste a realiser une application web de gestion d'une ecole ou d'un etablissement universitaire. L'objectif principal est de faciliter la gestion des etudiants, enseignants, filieres, cours, inscriptions, notes et bulletins.

L'application a ete developpee avec les technologies demandees: SQL, PHP, HTML, CSS et JavaScript. Elle est prevue pour fonctionner avec XAMPP, MySQL et phpMyAdmin.

## 2. Objectifs du Projet

Les objectifs principaux du projet sont:

- Creer une base de donnees relationnelle normalisee.
- Gerer les etudiants, enseignants, cours et filieres.
- Permettre l'inscription des etudiants aux cours.
- Permettre aux enseignants de saisir les notes.
- Calculer les moyennes ponderees.
- Generer un bulletin de notes pour chaque etudiant.
- Mettre en place une authentification avec gestion des roles.

## 3. Technologies Utilisees

- HTML: structure des pages web.
- CSS: design et mise en forme de l'interface.
- JavaScript: interactions simples, comme la confirmation de suppression.
- PHP: logique applicative, authentification et communication avec la base de donnees.
- MySQL: stockage des donnees.
- PDO: connexion securisee entre PHP et MySQL.
- XAMPP: serveur local Apache + MySQL.
- phpMyAdmin: importation et gestion de la base de donnees.

## 4. Architecture du Projet

Le projet est organise de maniere simple afin de faciliter son installation dans XAMPP.

Structure principale:

```text
school_management/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/
│   ├── auth.php
│   └── database.php
├── ecole_db/
│   ├── 01_schema.sql
│   ├── 02_vues.sql
│   ├── 03_roles.sql
│   ├── 04_donnees_demo.sql
│   ├── 05_requetes.sql
│   └── 06_update_comptes_demo.sql
├── includes/
│   ├── header.php
│   └── footer.php
├── index.php
├── login_admin.php
├── login_enseignant.php
├── login_etudiant.php
├── dashboard.php
├── admin.php
├── inscriptions.php
├── notes.php
├── bulletin.php
└── logout.php
```

## 5. Base de Donnees

La base de donnees s'appelle `ecole_db`. Elle contient les tables suivantes:

### Table `filieres`

Cette table stocke les filieres de l'etablissement.

Champs principaux:

- `id_filiere`
- `nom`
- `niveau`
- `duree_annees`

### Table `enseignants`

Cette table stocke les informations des enseignants.

Champs principaux:

- `id_enseignant`
- `nom`
- `prenom`
- `email`
- `specialite`

### Table `etudiants`

Cette table stocke les informations des etudiants.

Champs principaux:

- `id_etudiant`
- `id_filiere`
- `matricule`
- `nom`
- `prenom`
- `email`
- `date_naissance`

### Table `cours`

Cette table stocke les cours proposes.

Champs principaux:

- `id_cours`
- `id_filiere`
- `id_enseignant`
- `intitule`
- `coefficient`
- `semestre`

### Table `inscriptions`

Cette table gere l'inscription des etudiants aux cours.

Champs principaux:

- `id_inscription`
- `id_etudiant`
- `id_cours`
- `annee_scolaire`
- `statut`

### Table `notes`

Cette table stocke les notes des etudiants.

Champs principaux:

- `id_note`
- `id_etudiant`
- `id_cours`
- `valeur`
- `type_eval`
- `date_saisie`

### Table `utilisateurs`

Cette table gere les comptes de connexion.

Champs principaux:

- `id_utilisateur`
- `nom`
- `email`
- `mot_de_passe`
- `role`
- `id_enseignant`
- `id_etudiant`

## 6. Relations entre les Tables

Les principales relations sont:

- Une filiere peut avoir plusieurs etudiants.
- Une filiere peut contenir plusieurs cours.
- Un enseignant peut enseigner plusieurs cours.
- Un etudiant peut etre inscrit a plusieurs cours.
- Un cours peut avoir plusieurs etudiants inscrits.
- Un etudiant peut avoir plusieurs notes.
- Un cours peut avoir plusieurs notes.

Ces relations sont assurees par des cles etrangeres dans la base de donnees.

## 7. Gestion des Roles

L'application contient trois roles:

### Administrateur

L'administrateur peut:

- Gerer les filieres.
- Gerer les enseignants.
- Gerer les etudiants.
- Gerer les cours.
- Gerer les inscriptions.
- Consulter les bulletins.

### Enseignant

L'enseignant peut:

- Acceder a son espace enseignant.
- Voir les cours qui lui sont attribues.
- Voir les etudiants inscrits a ses cours.
- Saisir les notes des etudiants.

### Etudiant

L'etudiant peut:

- Acceder a son espace etudiant.
- Consulter ses notes.
- Consulter son bulletin.
- Voir sa moyenne generale ponderee.

## 8. Authentification

L'authentification est geree en PHP avec les sessions. Les mots de passe sont stockes sous forme hachee avec `password_hash` et verifies avec `password_verify`.

Trois pages de connexion separees ont ete creees:

- `login_admin.php`
- `login_enseignant.php`
- `login_etudiant.php`

Chaque page accepte uniquement le role correspondant. Par exemple, un etudiant ne peut pas se connecter depuis la page enseignant.

## 9. Fonctionnalites Realisees

Les fonctionnalites realisees sont:

- Page d'accueil moderne avec choix de l'espace de connexion.
- Connexion separee pour administrateur, enseignant et etudiant.
- Tableau de bord.
- CRUD pour les filieres.
- CRUD pour les enseignants.
- CRUD pour les etudiants.
- CRUD pour les cours.
- Gestion des inscriptions.
- Saisie des notes.
- Calcul automatique des moyennes.
- Affichage du bulletin.
- Gestion des droits d'acces selon le role.

## 10. Interface Utilisateur

L'interface a ete realisee avec HTML et CSS. Elle est simple, claire et responsive.

La page d'accueil permet de choisir entre:

- Espace Etudiant
- Espace Enseignant
- Administration

Le design utilise:

- des cartes de connexion,
- des couleurs sobres,
- des formulaires clairs,
- des tableaux pour afficher les donnees,
- une navigation adaptee au role connecte.

## 11. Installation du Projet

Pour installer le projet:

1. Copier le dossier `school_management` dans:

```text
C:\xampp\htdocs\school_management
```

2. Demarrer Apache et MySQL depuis XAMPP.

3. Ouvrir phpMyAdmin:

```text
http://localhost/phpmyadmin
```

4. Importer les fichiers SQL dans cet ordre:

```text
ecole_db/01_schema.sql
ecole_db/02_vues.sql
ecole_db/04_donnees_demo.sql
```

5. Ouvrir l'application:

```text
http://localhost/school_management
```

## 12. Comptes de Test

Mot de passe pour tous les comptes:

```text
password
```

Comptes disponibles:

- Administrateur: `admin@ecole.test`
- Enseignant: `Ziani.messeghati@ecole.test`
- Etudiant: `rachid.elyadini@ecole.test`

## 13. Securite

Plusieurs elements de securite ont ete mis en place:

- Utilisation de PDO pour eviter les injections SQL.
- Mots de passe haches.
- Sessions PHP pour gerer la connexion.
- Verification du role avant l'acces aux pages.
- Protection des pages reservees avec `require_login` et `require_role`.
- Echappement des donnees affichees avec `htmlspecialchars`.

## 14. Difficultes Rencontrees

Les principales difficultes possibles dans ce type de projet sont:

- Bien organiser les relations entre les tables.
- Eviter les doublons dans les inscriptions.
- Calculer correctement les moyennes ponderees.
- Proteger chaque espace selon le role de l'utilisateur.
- Garder une interface simple et facile a utiliser.

## 15. Ameliorations Possibles

Le projet peut etre ameliore avec:

- Export PDF des bulletins.
- Gestion des absences.
- Gestion du planning et des salles.
- Ajout de notifications par email.
- Ajout d'un historique des modifications.
- Creation d'un espace de modification du profil.
- Ajout de filtres et de recherche dans les tableaux.

## 16. Conclusion

Ce projet permet de gerer les informations principales d'une ecole a travers une application web simple et fonctionnelle. Il respecte les fonctionnalites demandees dans le cahier des charges: gestion des etudiants, enseignants, cours, filieres, inscriptions, notes, bulletins et roles utilisateurs.

L'utilisation de PHP, MySQL, HTML, CSS et JavaScript rend le projet facile a installer et a tester avec XAMPP et phpMyAdmin.
