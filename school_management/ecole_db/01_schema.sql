CREATE DATABASE IF NOT EXISTS ecole_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ecole_db;

DROP VIEW IF EXISTS vue_bulletin;
DROP TABLE IF EXISTS notes;
DROP TABLE IF EXISTS inscriptions;
DROP TABLE IF EXISTS cours;
DROP TABLE IF EXISTS utilisateurs;
DROP TABLE IF EXISTS etudiants;
DROP TABLE IF EXISTS enseignants;
DROP TABLE IF EXISTS filieres;

CREATE TABLE filieres (
  id_filiere INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL UNIQUE,
  niveau VARCHAR(50) NOT NULL,
  duree_annees TINYINT NOT NULL CHECK (duree_annees BETWEEN 1 AND 8),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE enseignants (
  id_enseignant INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  specialite VARCHAR(120) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE etudiants (
  id_etudiant INT PRIMARY KEY AUTO_INCREMENT,
  id_filiere INT NOT NULL,
  matricule VARCHAR(30) NOT NULL UNIQUE,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  date_naissance DATE NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_etudiants_filieres
    FOREIGN KEY (id_filiere) REFERENCES filieres(id_filiere)
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE utilisateurs (
  id_utilisateur INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('admin','enseignant','etudiant') NOT NULL,
  id_enseignant INT NULL,
  id_etudiant INT NULL,
  actif TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_utilisateurs_enseignants
    FOREIGN KEY (id_enseignant) REFERENCES enseignants(id_enseignant)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_utilisateurs_etudiants
    FOREIGN KEY (id_etudiant) REFERENCES etudiants(id_etudiant)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cours (
  id_cours INT PRIMARY KEY AUTO_INCREMENT,
  id_filiere INT NOT NULL,
  id_enseignant INT NOT NULL,
  intitule VARCHAR(150) NOT NULL,
  coefficient DECIMAL(3,1) NOT NULL CHECK (coefficient >= 0.5),
  semestre TINYINT NOT NULL CHECK (semestre BETWEEN 1 AND 6),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cours_filieres
    FOREIGN KEY (id_filiere) REFERENCES filieres(id_filiere)
    ON UPDATE CASCADE,
  CONSTRAINT fk_cours_enseignants
    FOREIGN KEY (id_enseignant) REFERENCES enseignants(id_enseignant)
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inscriptions (
  id_inscription INT PRIMARY KEY AUTO_INCREMENT,
  id_etudiant INT NOT NULL,
  id_cours INT NOT NULL,
  annee_scolaire VARCHAR(9) NOT NULL,
  statut ENUM('inscrit','valide','abandon') NOT NULL DEFAULT 'inscrit',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_inscription (id_etudiant, id_cours, annee_scolaire),
  CONSTRAINT fk_inscriptions_etudiants
    FOREIGN KEY (id_etudiant) REFERENCES etudiants(id_etudiant)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_inscriptions_cours
    FOREIGN KEY (id_cours) REFERENCES cours(id_cours)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notes (
  id_note INT PRIMARY KEY AUTO_INCREMENT,
  id_etudiant INT NOT NULL,
  id_cours INT NOT NULL,
  valeur DECIMAL(4,2) NOT NULL CHECK (valeur BETWEEN 0 AND 20),
  type_eval VARCHAR(50) NOT NULL,
  date_saisie DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notes_etudiants
    FOREIGN KEY (id_etudiant) REFERENCES etudiants(id_etudiant)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_notes_cours
    FOREIGN KEY (id_cours) REFERENCES cours(id_cours)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
