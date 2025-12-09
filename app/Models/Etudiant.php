<?php
// app/Models/Etudiant.php

class Etudiant {
    private $conn;
    private $table = "Etudiant";

    public $id_etudiant;
    public $nom_etudiant;
    public $CIN;
    public $num_apogee;
    public $email;
    public $date_naissance;
    public $niv_scolaire;
    public $statut;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Vérifier les informations de l'étudiant (email, N° apogée et CIN)
    public function verifierEtudiant($email, $num_apogee, $cin) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE email = :email 
                  AND num_apogee = :num_apogee 
                  AND CIN = :cin 
                  AND statut = 'actif'
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":num_apogee", $num_apogee);
        $stmt->bindParam(":cin", $cin);
        
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            $this->id_etudiant = $row['id_etudiant'];
            $this->nom_etudiant = $row['nom_etudiant'];
            $this->CIN = $row['CIN'];
            $this->num_apogee = $row['num_apogee'];
            $this->email = $row['email'];
            $this->date_naissance = $row['date_naissance'];
            $this->niv_scolaire = $row['niv_scolaire'];
            $this->statut = $row['statut'];
            return true;
        }
        
        return false;
    }

    // Récupérer un étudiant par ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_etudiant = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            $this->id_etudiant = $row['id_etudiant'];
            $this->nom_etudiant = $row['nom_etudiant'];
            $this->CIN = $row['CIN'];
            $this->num_apogee = $row['num_apogee'];
            $this->email = $row['email'];
            $this->date_naissance = $row['date_naissance'];
            $this->niv_scolaire = $row['niv_scolaire'];
            $this->statut = $row['statut'];
            return true;
        }
        
        return false;
    }
}
?>