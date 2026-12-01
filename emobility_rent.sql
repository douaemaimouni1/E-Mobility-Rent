
CREATE DATABASE IF NOT EXISTS emobility_rent
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE emobility_rent;

-- ============================================
-- 1. UTILISATEURS
-- ============================================

CREATE TABLE IF NOT EXISTS utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    ville VARCHAR(100),
    adresse VARCHAR(255),
    photo_profil VARCHAR(255),

    role ENUM('CLIENT', 'PARTENAIRE', 'ADMIN')
        NOT NULL DEFAULT 'CLIENT',

    double_auth_active BOOLEAN NOT NULL DEFAULT FALSE,
    notifications_actives BOOLEAN NOT NULL DEFAULT TRUE,
    compte_actif BOOLEAN NOT NULL DEFAULT TRUE,

    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- 2. CATEGORIES
-- ============================================

CREATE TABLE IF NOT EXISTS categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

-- ============================================
-- 3. OBJETS A LOUER
-- ============================================

CREATE TABLE IF NOT EXISTS objet (
    id_objet INT AUTO_INCREMENT PRIMARY KEY,
    id_proprietaire INT NOT NULL,
    id_categorie INT NOT NULL,

    nom VARCHAR(150) NOT NULL,
    description TEXT,
    marque VARCHAR(100),
    modele VARCHAR(100),
    etat VARCHAR(100),

    type_objet ENUM('VEHICULE', 'EQUIPEMENT') NOT NULL,

    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_proprietaire)
        REFERENCES utilisateur(id_utilisateur),

    FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie)
);

-- ============================================
-- 4. VEHICULES ELECTRIQUES
-- ============================================

CREATE TABLE IF NOT EXISTS vehicule (
    id_objet INT PRIMARY KEY,

    autonomie_km DECIMAL(8,2),
    vitesse_max_kmh DECIMAL(8,2),
    poids_kg DECIMAL(8,2),
    puissance_w INT,

    FOREIGN KEY (id_objet)
        REFERENCES objet(id_objet)
        ON DELETE CASCADE
);

-- ============================================
-- 5. EQUIPEMENTS
-- ============================================

CREATE TABLE IF NOT EXISTS equipement (
    id_objet INT PRIMARY KEY,

    type_equipement VARCHAR(100),
    taille VARCHAR(50),
    caracteristiques TEXT,

    FOREIGN KEY (id_objet)
        REFERENCES objet(id_objet)
        ON DELETE CASCADE
);

-- ============================================
-- 6. PHOTOS DES OBJETS
-- ============================================

CREATE TABLE IF NOT EXISTS photo (
    id_photo INT AUTO_INCREMENT PRIMARY KEY,
    id_objet INT NOT NULL,
    chemin_photo VARCHAR(255) NOT NULL,
    est_principale BOOLEAN NOT NULL DEFAULT FALSE,

    FOREIGN KEY (id_objet)
        REFERENCES objet(id_objet)
        ON DELETE CASCADE
);

-- ============================================
-- 7. ANNONCES
-- ============================================

CREATE TABLE IF NOT EXISTS annonce (
    id_annonce INT AUTO_INCREMENT PRIMARY KEY,
    id_objet INT NOT NULL UNIQUE,

    titre VARCHAR(200) NOT NULL,
    prix_jour DECIMAL(10,2) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    adresse_retrait VARCHAR(255),

    date_debut_disponibilite DATE NOT NULL,
    date_fin_disponibilite DATE NOT NULL,

    livraison_possible BOOLEAN NOT NULL DEFAULT FALSE,
    prix_livraison DECIMAL(10,2) DEFAULT 0,

    statut ENUM('ACTIVE', 'ARCHIVEE', 'SUSPENDUE')
        NOT NULL DEFAULT 'ACTIVE',

    date_publication DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_objet)
        REFERENCES objet(id_objet),

    CHECK (prix_jour >= 0),
    CHECK (prix_livraison >= 0),
    CHECK (date_fin_disponibilite >= date_debut_disponibilite)
);

-- ============================================
-- 8. ANNONCES PREMIUM
-- ============================================

CREATE TABLE IF NOT EXISTS premium (
    id_premium INT AUTO_INCREMENT PRIMARY KEY,
    id_annonce INT NOT NULL,

    duree_jours INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,

    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,

    statut ENUM('EN_ATTENTE', 'ACTIVE', 'EXPIREE')
        NOT NULL DEFAULT 'EN_ATTENTE',

    FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce),

    CHECK (duree_jours IN (7, 15, 30)),
    CHECK (montant >= 0),
    CHECK (date_fin > date_debut)
);

-- ============================================
-- 9. RESERVATIONS
-- ============================================

CREATE TABLE IF NOT EXISTS reservation (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,

    id_client INT NOT NULL,
    id_annonce INT NOT NULL,

    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,

    montant_location DECIMAL(10,2) NOT NULL,
    frais_livraison DECIMAL(10,2) NOT NULL DEFAULT 0,
    montant_total DECIMAL(10,2) NOT NULL,

    mode_recuperation ENUM('RETRAIT', 'LIVRAISON')
        NOT NULL DEFAULT 'RETRAIT',

    adresse_livraison VARCHAR(255),

    statut ENUM(
        'EN_ATTENTE',
        'CONFIRMEE',
        'REFUSEE',
        'ANNULEE',
        'EN_COURS',
        'TERMINEE'
    ) NOT NULL DEFAULT 'EN_ATTENTE',

    date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_client)
        REFERENCES utilisateur(id_utilisateur),

    FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce),

    CHECK (date_fin >= date_debut),
    CHECK (montant_location >= 0),
    CHECK (frais_livraison >= 0),
    CHECK (montant_total >= 0)
);

-- ============================================
-- 10. MESSAGERIE
-- ============================================

CREATE TABLE IF NOT EXISTS message (
    id_message INT AUTO_INCREMENT PRIMARY KEY,

    id_expediteur INT NOT NULL,
    id_destinataire INT NOT NULL,
    id_annonce INT NOT NULL,

    contenu TEXT NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    est_lu BOOLEAN NOT NULL DEFAULT FALSE,

    FOREIGN KEY (id_expediteur)
        REFERENCES utilisateur(id_utilisateur),

    FOREIGN KEY (id_destinataire)
        REFERENCES utilisateur(id_utilisateur),

    FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce)
);

-- ============================================
-- 11. EVALUATION CROISEE
-- ============================================

CREATE TABLE IF NOT EXISTS avis (
    id_avis INT AUTO_INCREMENT PRIMARY KEY,

    id_reservation INT NOT NULL,
    id_auteur INT NOT NULL,

    type_evaluation ENUM(
        'CLIENT_VERS_PARTENAIRE',
        'PARTENAIRE_VERS_CLIENT'
    ) NOT NULL,

    note_objet TINYINT,
    note_sympathie TINYINT NOT NULL,

    commentaire TEXT,
    date_evaluation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    est_visible BOOLEAN NOT NULL DEFAULT FALSE,

    FOREIGN KEY (id_reservation)
        REFERENCES reservation(id_reservation),

    FOREIGN KEY (id_auteur)
        REFERENCES utilisateur(id_utilisateur),

    UNIQUE (id_reservation, type_evaluation),

    CHECK (note_objet IS NULL OR note_objet BETWEEN 1 AND 5),
    CHECK (note_sympathie BETWEEN 1 AND 5)
);

-- ============================================
-- 12. NOTIFICATIONS
-- ============================================

CREATE TABLE IF NOT EXISTS notification (
    id_notification INT AUTO_INCREMENT PRIMARY KEY,

    id_utilisateur INT NOT NULL,
    id_annonce INT NULL,
    id_reservation INT NULL,

    titre VARCHAR(200) NOT NULL,
    contenu TEXT NOT NULL,

    type_notification ENUM(
        'RESERVATION',
        'MESSAGE',
        'ANNONCE',
        'EVALUATION',
        'SYSTEME'
    ) NOT NULL,

    est_lue BOOLEAN NOT NULL DEFAULT FALSE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur),

    FOREIGN KEY (id_annonce)
        REFERENCES annonce(id_annonce),

    FOREIGN KEY (id_reservation)
        REFERENCES reservation(id_reservation)
);

-- ============================================
-- 13. CODES 2FA
-- ============================================

CREATE TABLE IF NOT EXISTS code_2fa (
    id_code INT AUTO_INCREMENT PRIMARY KEY,

    id_utilisateur INT NOT NULL,
    code_hash VARCHAR(255) NOT NULL,

    date_expiration DATETIME NOT NULL,
    date_utilisation DATETIME NULL,

    nombre_tentatives INT NOT NULL DEFAULT 0,

    FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur)
        ON DELETE CASCADE
);

-- ============================================
-- INDEX POUR LES RECHERCHES
-- ============================================

CREATE INDEX idx_annonce_ville
ON annonce(ville);

CREATE INDEX idx_annonce_prix
ON annonce(prix_jour);

CREATE INDEX idx_annonce_statut
ON annonce(statut);

CREATE INDEX idx_reservation_dates
ON reservation(id_annonce, date_debut, date_fin);

CREATE INDEX idx_reservation_client
ON reservation(id_client);

CREATE INDEX idx_message_destinataire
ON message(id_destinataire, date_envoi);

CREATE INDEX idx_notification_utilisateur
ON notification(id_utilisateur, est_lue);

-- ============================================
-- CATEGORIES INITIALES
-- ============================================

INSERT INTO categorie (nom, description)
VALUES
('Trottinette électrique', 'Location de trottinettes électriques'),
('Vélo électrique', 'Location de vélos à assistance électrique'),
('Scooter électrique', 'Location de scooters électriques'),
('Casque', 'Équipements de protection'),
('Gants', 'Gants de protection'),
('Autres équipements', 'Accessoires liés à la mobilité électrique')
ON DUPLICATE KEY UPDATE
description = VALUES(description);
