<?php
// app/Models/Demande.php

class Demande {
    private $conn;
    private $table = "demande";

    public $id_demande;
    public $id_etudiant;
    public $type_demande;
    public $statut;
    public $date;
    public $commentaire;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Créer une nouvelle demande
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (id_etudiant, type_demande, statut, date, commentaire) 
                  VALUES (:id_etudiant, :type_demande, :statut, :date, :commentaire)";
        
        $stmt = $this->conn->prepare($query);
        
        // Nettoyage des données
        $this->id_etudiant = htmlspecialchars(strip_tags($this->id_etudiant));
        $this->type_demande = htmlspecialchars(strip_tags($this->type_demande));
        $this->statut = 'en_attente';
        $this->date = date('Y-m-d');
        $this->commentaire = htmlspecialchars(strip_tags($this->commentaire ?? ''));
        
        // Liaison des paramètres
        $stmt->bindParam(":id_etudiant", $this->id_etudiant);
        $stmt->bindParam(":type_demande", $this->type_demande);
        $stmt->bindParam(":statut", $this->statut);
        $stmt->bindParam(":date", $this->date);
        $stmt->bindParam(":commentaire", $this->commentaire);
        
        if($stmt->execute()) {
            $this->id_demande = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }

    // Créer les informations pour convention de stage
    public function createConventionStage($data) {
        $query = "INSERT INTO convention_stage 
                  (id_demande, Nom_entreprise, email_entreprise, representant_entreprise, 
                   adresse_entreprise, ville_entreprise, secteur, date_stage, 
                   telephone_entreprise, tel_encadrant, email_encadrant) 
                  VALUES (:id_demande, :nom_entreprise, :email_entreprise, :representant_entreprise,
                          :adresse_entreprise, :ville_entreprise, :secteur, :date_stage,
                          :telephone_entreprise, :tel_encadrant, :email_encadrant)";
        
        $stmt = $this->conn->prepare($query);
        
        // Nettoyage et liaison des données
        $stmt->bindParam(":id_demande", $this->id_demande);
        $stmt->bindParam(":nom_entreprise", $data['nom_entreprise']);
        $stmt->bindParam(":email_entreprise", $data['email_entreprise']);
        $stmt->bindParam(":representant_entreprise", $data['representant_entreprise']);
        $stmt->bindParam(":adresse_entreprise", $data['adresse_entreprise']);
        $stmt->bindParam(":ville_entreprise", $data['ville_entreprise']);
        $stmt->bindParam(":secteur", $data['secteur']);
        $stmt->bindParam(":date_stage", $data['date_stage']);
        $stmt->bindParam(":telephone_entreprise", $data['telephone_entreprise']);
        $stmt->bindParam(":tel_encadrant", $data['tel_encadrant']);
        $stmt->bindParam(":email_encadrant", $data['email_encadrant']);
        
        return $stmt->execute();
    }

    // Créer les informations pour relevé de notes
    public function createReleveNotes($data) {
        $query = "INSERT INTO releve_notes 
                  (id_demande, annee_universitaire, semestre) 
                  VALUES (:id_demande, :annee_universitaire, :semestre)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":id_demande", $this->id_demande, PDO::PARAM_INT);
        $stmt->bindParam(":annee_universitaire", $data['annee_universitaire'], PDO::PARAM_INT);
        
        // Gérer le semestre qui peut être NULL
        if (isset($data['semestre']) && $data['semestre'] !== null && $data['semestre'] !== '') {
            $stmt->bindParam(":semestre", $data['semestre'], PDO::PARAM_INT);
        } else {
            $stmt->bindValue(":semestre", null, PDO::PARAM_NULL);
        }
        
        return $stmt->execute();
    }

    // Créer les informations pour attestation de réussite
    public function createAttestationReussite($data) {
        $query = "INSERT INTO attestation_reussite 
                  (id_demande, annee_universitaire) 
                  VALUES (:id_demande, :annee_universitaire)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":id_demande", $this->id_demande, PDO::PARAM_INT);
        $stmt->bindParam(":annee_universitaire", $data['annee_universitaire'], PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Récupérer toutes les demandes d'un étudiant avec leurs détails
    public function getByEtudiant($id_etudiant) {
        $query = "SELECT d.*, 
                         cs.Nom_entreprise, cs.date_stage,
                         rn.annee_universitaire as rn_annee, rn.semestre,
                         ar.annee_universitaire as ar_annee
                  FROM " . $this->table . " d
                  LEFT JOIN convention_stage cs ON d.id_demande = cs.id_demande
                  LEFT JOIN releve_notes rn ON d.id_demande = rn.id_demande
                  LEFT JOIN attestation_reussite ar ON d.id_demande = ar.id_demande
                  WHERE d.id_etudiant = :id_etudiant 
                  ORDER BY d.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_etudiant", $id_etudiant);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer toutes les demandes (pour l'admin)
    public function getAll() {
        $query = "SELECT d.*, 
                         e.nom_etudiant, e.email, e.num_apogee,
                         cs.Nom_entreprise, cs.date_stage,
                         rn.annee_universitaire as rn_annee, rn.semestre,
                         ar.annee_universitaire as ar_annee
                  FROM " . $this->table . " d
                  INNER JOIN etudiant e ON d.id_etudiant = e.id_etudiant
                  LEFT JOIN convention_stage cs ON d.id_demande = cs.id_demande
                  LEFT JOIN releve_notes rn ON d.id_demande = rn.id_demande
                  LEFT JOIN attestation_reussite ar ON d.id_demande = ar.id_demande
                  ORDER BY d.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer une demande spécifique avec tous ses détails
    public function getById($id_demande) {
        $query = "SELECT d.*, 
                         e.nom_etudiant, e.prenom_etudiant, e.email, e.num_apogee, e.cin,
                         cs.*,
                         rn.annee_universitaire as rn_annee, rn.semestre,
                         ar.annee_universitaire as ar_annee
                  FROM " . $this->table . " d
                  INNER JOIN etudiant e ON d.id_etudiant = e.id_etudiant
                  LEFT JOIN convention_stage cs ON d.id_demande = cs.id_demande
                  LEFT JOIN releve_notes rn ON d.id_demande = rn.id_demande
                  LEFT JOIN attestation_reussite ar ON d.id_demande = ar.id_demande
                  WHERE d.id_demande = :id_demande";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_demande", $id_demande);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>