-- ============================================
-- Base de donnees : Systeme de bibliotheque
-- ============================================

CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque;

-- ===== TABLE ADMINISTRATEURS =====
CREATE TABLE IF NOT EXISTS administrateurs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe    VARCHAR(255) NOT NULL,
    telephone       VARCHAR(20),
    date_creation   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    actif           TINYINT(1) DEFAULT 1,
    INDEX idx_email (email)
);

-- ===== TABLE LIVRES =====
CREATE TABLE IF NOT EXISTS livres (
    isbn               VARCHAR(20)  PRIMARY KEY,
    titre              VARCHAR(255) NOT NULL,
    auteur             VARCHAR(255) NOT NULL,
    annee              INT          NOT NULL,
    categorie          VARCHAR(100) NOT NULL,
    disponible         TINYINT(1)   DEFAULT 1,
    nombre_copies      INT DEFAULT 1,
    nombre_empruntes   INT DEFAULT 0,
    date_ajout         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_titre (titre),
    INDEX idx_categorie (categorie),
    INDEX idx_disponible (disponible)
);

-- ===== TABLE ETUDIANTS =====
CREATE TABLE IF NOT EXISTS etudiants (
    code_apogee        VARCHAR(20)  PRIMARY KEY,
    nom                VARCHAR(100) NOT NULL,
    prenom             VARCHAR(100) NOT NULL,
    email              VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe       VARCHAR(255),
    telephone          VARCHAR(20),
    adresse            VARCHAR(255),
    date_naissance     DATE,
    genre              ENUM('M', 'F', 'Autre') DEFAULT 'M',
    date_inscription   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    actif              TINYINT(1) DEFAULT 1,
    INDEX idx_email (email),
    INDEX idx_actif (actif)
);

-- ===== TABLE EMPRUNTS =====
CREATE TABLE IF NOT EXISTS emprunts (
    id_emprunt         INT AUTO_INCREMENT PRIMARY KEY,
    code_apogee        VARCHAR(20) NOT NULL,
    isbn               VARCHAR(20) NOT NULL,
    date_emprunt       DATE        NOT NULL,
    date_retour_prevue DATE        NOT NULL,
    date_retour        DATE        DEFAULT NULL,
    date_creation      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    statut             ENUM('En cours', 'Retourné', 'En retard') DEFAULT 'En cours',
    remarques          TEXT,
    FOREIGN KEY (code_apogee) REFERENCES etudiants(code_apogee) ON DELETE CASCADE,
    FOREIGN KEY (isbn) REFERENCES livres(isbn) ON DELETE CASCADE,
    INDEX idx_etudiant (code_apogee),
    INDEX idx_livre (isbn),
    INDEX idx_statut (statut),
    INDEX idx_date_emprunt (date_emprunt)
);

-- ===== TABLE HISTORIQUE STATISTIQUES =====
CREATE TABLE IF NOT EXISTS statistiques (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    date_stat          DATE DEFAULT CURDATE(),
    total_livres       INT DEFAULT 0,
    total_etudiants    INT DEFAULT 0,
    emprunts_actifs    INT DEFAULT 0,
    emprunts_retardes  INT DEFAULT 0,
    date_enregistrement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_date (date_stat)
);

-- ===== DONNEES DE TEST - ADMINISTRATEUR =====
INSERT INTO administrateurs (nom, email, mot_de_passe, telephone, actif) VALUES
('Administrateur Principal', 'admin@bibliotheque.com', '$2y$10$YIjlrBZpZLD8.E8QnNnVAOh5C8K4fKqGHf9c9vH8YL8hJ6G5v6Bm2', '+212600000000', 1);

-- ===== DONNEES DE TEST - LIVRES =====
INSERT INTO livres (isbn, titre, auteur, annee, categorie, disponible, nombre_copies) VALUES
('978-2-07-036024-5', 'Le Petit Prince',           'Antoine de Saint-Exupery', 1943, 'Roman',        1, 3),
('978-2-07-040850-4', 'Les Miserables',             'Victor Hugo',              1862, 'Roman',        1, 2),
('978-2-10-082515-4', 'Algorithmique',              'Thomas Cormen',            2009, 'Informatique', 1, 1),
('978-0-13-110362-7', 'The C Programming Language', 'Kernighan & Ritchie',      1988, 'Informatique', 1, 2),
('978-0-201-63361-0', 'Design Patterns',            'Gang of Four',             1994, 'Informatique', 1, 1),
('978-2-07-036025-2', 'Musée Hors du Temps',       'Antoine de Saint-Exupery', 1992, 'Roman',        1, 1);

-- ===== DONNEES DE TEST - ETUDIANTS =====
INSERT INTO etudiants (code_apogee, nom, prenom, email, mot_de_passe, telephone, adresse, date_naissance, genre, actif) VALUES
('12345678', 'Benali',  'Yassine', 'yassine.benali@univ.ma', '$2y$10$D9e8V5N0QK7L9X2M3Z1P5exPjV5T4R8s7K9L2O0P9Q8R7S6T5U4', '+212612345678', '123 Rue de la Liberté', '2000-03-15', 'M', 1),
('87654321', 'Chaoui',  'Sara',    'sara.chaoui@univ.ma',    '$2y$10$9a8b7c6d5e4f3g2h1i0j9k8l7m6n5o4p3q2r1s0t9u8v7w6x5y4', '+212687654321', '456 Avenue Hassan II', '2001-05-22', 'F', 1),
('11111111', 'Fassi',   'Mohammed', 'mohammed.fassi@univ.ma',  '$2y$10$abc123def456ghi789jkl012mno345pqr678stu901vwx234y5z', '+212698765432', '789 Boulevard de la Paix', '1999-11-10', 'M', 1);

-- ===== DONNEES DE TEST - EMPRUNTS =====
INSERT INTO emprunts (code_apogee, isbn, date_emprunt, date_retour_prevue, date_retour, statut) VALUES
('12345678', '978-2-07-036024-5', '2026-04-15', '2026-05-15', NULL, 'En cours'),
('12345678', '978-2-10-082515-4', '2026-04-10', '2026-05-10', '2026-04-28', 'Retourné'),
('87654321', '978-2-07-040850-4', '2026-04-20', '2026-05-20', NULL, 'En cours'),
('87654321', '978-0-13-110362-7', '2026-03-20', '2026-04-20', NULL, 'En retard'),
('11111111', '978-0-201-63361-0', '2026-04-22', '2026-05-22', NULL, 'En cours');

-- ===== INDICES DE PERFORMANCE =====
CREATE INDEX idx_livre_titre ON livres(titre);
CREATE INDEX idx_livre_auteur ON livres(auteur);
CREATE INDEX idx_etudiant_nom ON etudiants(nom, prenom);
CREATE INDEX idx_emprunt_statut ON emprunts(statut);

-- ===== COMPTEURS POUR STATISTIQUES INITIALES =====
UPDATE livres SET nombre_empruntes = (SELECT COUNT(*) FROM emprunts WHERE emprunts.isbn = livres.isbn AND emprunts.date_retour IS NULL) WHERE 1=1;

-- ===== MESSAGE DE CONFIRMATION =====
-- Base de données créée avec succès!
-- Tables créées: administrateurs, livres, etudiants, emprunts, statistiques
-- Données de test insérées (1 admin, 3 étudiants, 6 livres, 5 emprunts)
-- Prêt pour l'authentification et gestion!
