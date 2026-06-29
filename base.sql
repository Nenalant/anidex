-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des observations (les cartes)
CREATE TABLE IF NOT EXISTS observations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nom_animal VARCHAR(100) NOT NULL,
    type_animal VARCHAR(50) NOT NULL,
    photo_path VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    taille_cm INT,
    poids_g INT,
    date_obs DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table des amitiés
CREATE TABLE IF NOT EXISTS amities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id_1 INT NOT NULL,
    user_id_2 INT NOT NULL,
    statut ENUM('en_attente', 'accepte') DEFAULT 'en_attente',
    date_demande DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id_1) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id_2) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table des échanges (le système de trading)
CREATE TABLE IF NOT EXISTS echanges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    demandeur_id INT NOT NULL,      -- Celui qui propose l'échange
    receveur_id INT NOT NULL,       -- Celui qui reçoit la proposition
    obs_proposee_id INT NOT NULL,   -- L'animal que le demandeur donne
    obs_demandee_id INT NOT NULL,   -- L'animal que le demandeur veut voir
    statut ENUM('en_attente', 'accepte', 'refuse') DEFAULT 'en_attente',
    date_echange DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (demandeur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (receveur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (obs_proposee_id) REFERENCES observations(id),
    FOREIGN KEY (obs_demandee_id) REFERENCES observations(id)
);

-- Table pour tracker les cartes débloquées (qui a vu quoi)
CREATE TABLE IF NOT EXISTS cartes_debloquees (
    user_id INT NOT NULL,
    observation_id INT NOT NULL,
    debloquee_le DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, observation_id),
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (observation_id) REFERENCES observations(id) ON DELETE CASCADE
);