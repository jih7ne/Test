<?php
// app/Models/Administrateur.php

class Administrateur {
    private $conn;
    private $table = "administrateur";

    public $id_administrateur;
    public $nom_administrateur;
    public $email_administrateur;
    public $mdp_administrateur;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Authentification de l'administrateur
     */
    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE email_administrateur = :email 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Vérifier le mot de passe
            if(password_verify($password, $row['mdp_administrateur'])) {
                $this->id_administrateur = $row['id_administrateur'];
                $this->nom_administrateur = $row['nom_administrateur'];
                $this->email_administrateur = $row['email_administrateur'];
                return true;
            }
        }
        
        return false;
    }

    /**
     * Récupérer un administrateur par ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_administrateur = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id_administrateur = $row['id_administrateur'];
            $this->nom_administrateur = $row['nom_administrateur'];
            $this->email_administrateur = $row['email_administrateur'];
            return true;
        }
        
        return false;
    }

    /**
     * Créer un nouvel administrateur
     */
    public function create($nom, $email, $password) {
        $query = "INSERT INTO " . $this->table . " 
                  (nom_administrateur, email_administrateur, mdp_administrateur) 
                  VALUES (:nom, :email, :password)";
        
        $stmt = $this->conn->prepare($query);
        
        // Hasher le mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    /**
     * Obtenir les statistiques du dashboard
     */
    public function getStatistiques() {
        $stats = [];
        
        // Total des demandes
        $query = "SELECT COUNT(*) as total FROM demande";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['total_demandes'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Demandes en attente
        $query = "SELECT COUNT(*) as total FROM demande WHERE statut = 'en_attente'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['en_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Demandes validées
        $query = "SELECT COUNT(*) as total FROM demande WHERE statut = 'validee'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['validees'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Demandes refusées
        $query = "SELECT COUNT(*) as total FROM demande WHERE statut = 'refusee'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['refusees'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Statistiques par type de document
        $query = "SELECT type_demande, COUNT(*) as total 
                  FROM demande 
                  GROUP BY type_demande";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['par_type'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Demandes récentes (dernières 7 jours)
        $query = "SELECT COUNT(*) as total FROM demande 
                  WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['recentes'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Réclamations non traitées
        $query = "SELECT COUNT(*) as total FROM reclamation WHERE statut = 'en_attente'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['reclamations_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return $stats;
    }

    /**
     * Obtenir les demandes récentes pour le dashboard
     */
    public function getDemandesRecentes($limit = 5) {
        $query = "SELECT d.*, e.nom_etudiant, e.num_apogee, e.email
                  FROM demande d
                  INNER JOIN etudiant e ON d.id_etudiant = e.id_etudiant
                  ORDER BY d.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>