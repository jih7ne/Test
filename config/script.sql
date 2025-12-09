

-- ============================================
-- 1. TABLE FILIERE
-- ============================================
CREATE TABLE IF NOT EXISTS filiere (
    id_filiere INT(11) NOT NULL AUTO_INCREMENT,
    nom_filiere VARCHAR(100) NOT NULL,
    annee_scolaire VARCHAR(20) DEFAULT NULL,
    PRIMARY KEY (id_filiere)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. TABLE ETUDIANT
-- ============================================
CREATE TABLE IF NOT EXISTS etudiant (
    id_etudiant INT(11) NOT NULL AUTO_INCREMENT,
    nom_etudiant VARCHAR(100) NOT NULL,
    CIN VARCHAR(20) NOT NULL,
    num_apogee VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    date_naissance DATE DEFAULT NULL,
    niv_scolaire VARCHAR(50) DEFAULT NULL,
    statut VARCHAR(50) DEFAULT 'actif',
    id_filiere INT(11) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_etudiant),
    UNIQUE KEY unique_cin (CIN),
    UNIQUE KEY unique_apogee (num_apogee),
    UNIQUE KEY unique_email (email),
    KEY fk_etudiant_filiere (id_filiere),
    CONSTRAINT fk_etudiant_filiere FOREIGN KEY (id_filiere) REFERENCES filiere(id_filiere) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. TABLE ADMINISTRATEUR
-- ============================================
CREATE TABLE IF NOT EXISTS administrateur (
    id_administrateur INT(11) NOT NULL AUTO_INCREMENT,
    nom_administrateur VARCHAR(100) NOT NULL,
    email_administrateur VARCHAR(100) NOT NULL,
    mdp_administrateur VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_administrateur),
    UNIQUE KEY unique_email_admin (email_administrateur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. TABLE DEMANDE
-- ============================================
CREATE TABLE IF NOT EXISTS demande (
    id_demande INT(11) NOT NULL AUTO_INCREMENT,
    id_etudiant INT(11) NOT NULL,
    type_demande ENUM('attestation_scolarite', 'attestation_reussite', 'releve_notes', 'convention_stage') NOT NULL,
    statut ENUM('en_attente', 'validee', 'refusee') DEFAULT 'en_attente',
    date DATE NOT NULL,
    commentaire TEXT DEFAULT NULL,
    raison_refus TEXT DEFAULT NULL,
    id_administrateur INT(11) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_demande),
    KEY fk_demande_etudiant (id_etudiant),
    KEY fk_demande_admin (id_administrateur),
    CONSTRAINT fk_demande_etudiant FOREIGN KEY (id_etudiant) REFERENCES etudiant(id_etudiant) ON DELETE CASCADE,
    CONSTRAINT fk_demande_admin FOREIGN KEY (id_administrateur) REFERENCES administrateur(id_administrateur) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. TABLE CONVENTION_STAGE
-- ============================================
CREATE TABLE IF NOT EXISTS convention_stage (
    id_demande INT(11) NOT NULL,
    Nom_entreprise VARCHAR(200) NOT NULL,
    email_entreprise VARCHAR(100) NOT NULL,
    representant_entreprise VARCHAR(100) DEFAULT NULL,
    adresse_entreprise TEXT DEFAULT NULL,
    ville_entreprise VARCHAR(100) DEFAULT NULL,
    secteur VARCHAR(100) DEFAULT NULL,
    date_stage DATE DEFAULT NULL,
    telephone_entreprise VARCHAR(20) DEFAULT NULL,
    tel_encadrant VARCHAR(20) DEFAULT NULL,
    email_encadrant VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (id_demande),
    CONSTRAINT fk_convention_demande FOREIGN KEY (id_demande) REFERENCES demande(id_demande) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. TABLE RELEVE_NOTES
-- ============================================
CREATE TABLE IF NOT EXISTS releve_notes (
    id_releve INT(11) NOT NULL AUTO_INCREMENT,
    id_demande INT(11) NOT NULL,
    annee_universitaire INT(11) NOT NULL,
    semestre INT(11) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_releve),
    KEY fk_releve_demande (id_demande),
    CONSTRAINT fk_releve_demande FOREIGN KEY (id_demande) REFERENCES demande(id_demande) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. TABLE ATTESTATION_REUSSITE
-- ============================================
CREATE TABLE IF NOT EXISTS attestation_reussite (
    id_attestation INT(11) NOT NULL AUTO_INCREMENT,
    id_demande INT(11) NOT NULL,
    annee_universitaire INT(11) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_attestation),
    KEY fk_attestation_demande (id_demande),
    CONSTRAINT fk_attestation_demande FOREIGN KEY (id_demande) REFERENCES demande(id_demande) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. TABLE RECLAMATION
-- ============================================
CREATE TABLE IF NOT EXISTS reclamation (
    id_reclamation INT(11) NOT NULL AUTO_INCREMENT,
    id_etudiant INT(11) NOT NULL,
    id_demande INT(11) DEFAULT NULL,
    text_reclamation TEXT NOT NULL,
    date DATE NOT NULL,
    statut ENUM('en_attente', 'traitee') DEFAULT 'en_attente',
    reponse TEXT DEFAULT NULL,
    id_administrateur INT(11) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_reclamation),
    KEY fk_reclamation_etudiant (id_etudiant),
    KEY fk_reclamation_demande (id_demande),
    KEY fk_reclamation_admin (id_administrateur),
    CONSTRAINT fk_reclamation_etudiant FOREIGN KEY (id_etudiant) REFERENCES etudiant(id_etudiant) ON DELETE CASCADE,
    CONSTRAINT fk_reclamation_demande FOREIGN KEY (id_demande) REFERENCES demande(id_demande) ON DELETE SET NULL,
    CONSTRAINT fk_reclamation_admin FOREIGN KEY (id_administrateur) REFERENCES administrateur(id_administrateur) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. TABLE MODULE
-- ============================================
CREATE TABLE IF NOT EXISTS module (
    id_module INT(11) NOT NULL AUTO_INCREMENT,
    nom_module VARCHAR(100) NOT NULL,
    id_filiere INT(11) DEFAULT NULL,
    PRIMARY KEY (id_module),
    KEY fk_module_filiere (id_filiere),
    CONSTRAINT fk_module_filiere FOREIGN KEY (id_filiere) REFERENCES filiere(id_filiere) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. TABLE PROF
-- ============================================
CREATE TABLE IF NOT EXISTS prof (
    id_prof INT(11) NOT NULL AUTO_INCREMENT,
    nom_prof VARCHAR(100) NOT NULL,
    id_module INT(11) DEFAULT NULL,
    PRIMARY KEY (id_prof),
    KEY fk_prof_module (id_module),
    CONSTRAINT fk_prof_module FOREIGN KEY (id_module) REFERENCES module(id_module) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 11. TABLE NOTE
-- ============================================
CREATE TABLE IF NOT EXISTS note (
    id_etudiant INT(11) NOT NULL,
    id_module INT(11) NOT NULL,
    note DECIMAL(5,2) DEFAULT NULL,
    session VARCHAR(20) NOT NULL,
    resultat VARCHAR(20) DEFAULT NULL,
    date DATE DEFAULT NULL,
    PRIMARY KEY (id_etudiant, id_module, session),
    KEY fk_note_module (id_module),
    CONSTRAINT fk_note_etudiant FOREIGN KEY (id_etudiant) REFERENCES etudiant(id_etudiant) ON DELETE CASCADE,
    CONSTRAINT fk_note_module FOREIGN KEY (id_module) REFERENCES module(id_module) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

