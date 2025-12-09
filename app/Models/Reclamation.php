<?php
// app/Models/Reclamation.php
require_once __DIR__ . '/../../config/database.php';

class Reclamation {
    private $pdo;

    public function __construct() {
        // On crée d'abord une instance de ta classe Database
        $db = new Database();
        // Puis on récupère la connexion
        $this->pdo = $db->getConnection();
    }

    // ============================================================
    // PARTIE ÉTUDIANT
    // ============================================================

    /**
     * Vérifie si une demande existe et appartient bien à l'étudiant (via son email)
     */
    public function verifierDemande($id_demande, $email_etudiant) {
        $sql = "SELECT d.id_demande, d.id_etudiant 
                FROM demande d
                JOIN etudiant e ON d.id_etudiant = e.id_etudiant
                WHERE d.id_demande = :id_demande AND e.email = :email";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_demande' => $id_demande,
            ':email' => $email_etudiant
        ]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crée une nouvelle réclamation dans la base de données
     */
    public function create($id_etudiant, $id_demande, $type, $message) {
        // 1. Vérification : Est-ce qu'une réclamation est déjà en attente pour cette demande ?
        // (Pour éviter que l'étudiant spamme le bouton envoyer)
        $checkSql = "SELECT id_reclamation FROM reclamation 
                     WHERE id_demande = :id_demande AND statut = 'en_attente'";
        $stmtCheck = $this->pdo->prepare($checkSql);
        $stmtCheck->execute([':id_demande' => $id_demande]);
        
        if ($stmtCheck->fetch()) {
            return "duplicate"; // Code pour dire "Déjà envoyé"
        }

        // 2. Insertion de la réclamation
        $sql = "INSERT INTO reclamation (id_etudiant, id_demande, type_reclamation, text_reclamation, date, statut) 
                VALUES (:id_etudiant, :id_demande, :type, :text, CURDATE(), 'en_attente')";
        
        $stmt = $this->pdo->prepare($sql);
        
        if ($stmt->execute([
            ':id_etudiant' => $id_etudiant,
            ':id_demande' => $id_demande,
            ':type' => $type,
            ':text' => $message
        ])) {
            return "success";
        }

        return "error";
    }

    // ============================================================
    // PARTIE ADMINISTRATEUR
    // ============================================================

    /**
     * Récupère TOUTES les réclamations pour le tableau de bord Admin
     * Trie : Les "En attente" d'abord, puis par date décroissante
     */
    public function getAllWithDetails() {
        // Utilisation de LEFT JOIN pour afficher la réclamation 
        // MEME SI la liaison avec l'étudiant échoue pour une raison obscure.
        $sql = "SELECT r.*, e.nom_etudiant, e.email, e.num_apogee 
                FROM reclamation r
                LEFT JOIN etudiant e ON r.id_etudiant = e.id_etudiant
                ORDER BY r.date DESC";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une réclamation précise (utile pour envoyer l'email)
     */
    public function getById($id_reclamation) {
        $sql = "SELECT r.*, e.nom_etudiant, e.email 
                FROM reclamation r
                JOIN etudiant e ON r.id_etudiant = e.id_etudiant
                WHERE r.id_reclamation = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id_reclamation]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Enregistre la réponse de l'administrateur et change le statut
     */
    public function repondre($id_reclamation, $reponse, $id_admin) {
        $sql = "UPDATE reclamation 
                SET reponse = :reponse, 
                    statut = 'traitee', 
                    id_administrateur = :id_admin 
                WHERE id_reclamation = :id_id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':reponse' => $reponse,
            ':id_admin' => $id_admin,
            ':id_id' => $id_reclamation
        ]);
    }
}