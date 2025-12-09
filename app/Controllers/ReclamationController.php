<?php
require_once __DIR__ . '/../Models/Reclamation.php';
// require_once __DIR__ . '/../Services/EmailService.php'; // À décommenter quand tu voudras activer l'envoi de mail final


class ReclamationController {

    /**
     * =================================================================
     * PARTIE ÉTUDIANT : SOUMISSION
     * =================================================================
     */
    public function soumettre() {
        // On vérifie que la requête est bien de type POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Nettoyage des données reçues (Sécurité)
            $email = trim($_POST['email']);
            $id_demande = trim($_POST['id_demande']);
            $type = $_POST['type_reclamation']; // Retard ou Refus
            $message = trim($_POST['message']);

            // 2. Vérification que les champs ne sont pas vides
            if (empty($email) || empty($id_demande) || empty($type) || empty($message)) {
                $_SESSION['error'] = "Veuillez remplir tous les champs obligatoires.";
                header('Location: index.php?page=reclamation');
                exit;
            }

            // 3. Appel du Modèle
            $reclamationModel = new Reclamation();

            // 4. Vérification : Cette demande appartient-elle bien à cet étudiant ?
            $demandeInfo = $reclamationModel->verifierDemande($id_demande, $email);

            if ($demandeInfo) {
                // L'identification est bonne, on tente de créer la réclamation
                $id_etudiant = $demandeInfo['id_etudiant'];
                
                $resultat = $reclamationModel->create($id_etudiant, $id_demande, $type, $message);

                if ($resultat === "success") {
                    $_SESSION['success'] = "Votre réclamation a été enregistrée avec succès. Vous recevrez une réponse par email.";
                } elseif ($resultat === "duplicate") {
                    $_SESSION['error'] = "Vous avez déjà une réclamation en cours de traitement pour cette demande.";
                } else {
                    $_SESSION['error'] = "Une erreur technique est survenue. Veuillez réessayer plus tard.";
                }
            } else {
                // Sécurité : On ne dit pas si c'est l'email ou l'ID qui est faux pour éviter le bruteforce
                $_SESSION['error'] = "Aucune demande trouvée avec ce numéro associée à cet email.";
            }

            // 5. Redirection vers la page
            header('Location: index.php?page=reclamation');
            exit;
        }
    }

    /**
     * =================================================================
     * PARTIE ADMIN : AFFICHAGE DU TABLEAU DE BORD
     * =================================================================
     */
    public function indexAdmin() {
        // 1. Vérification Admin
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // (Tu peux ajouter ici ta vérification if(!isset($_SESSION['admin_logged_in'])...)

        // 2. Récupération des données
        $reclamationModel = new Reclamation();
        $reclamations = $reclamationModel->getAllWithDetails();

        // 3. Chargement de la vue (Le tableau)
        require_once __DIR__ . '/../Views/admin_reclamations.php';
    }
    /**
     * =================================================================
     * PARTIE ADMIN : TRAITEMENT DE LA RÉPONSE
     * =================================================================
     */
    public function traiterReponse() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (session_status() === PHP_SESSION_NONE) { session_start(); }

            $id_reclamation = $_POST['id_reclamation'];
            $reponse = trim($_POST['reponse_admin']);
            $id_admin = $_SESSION['admin_id'] ?? 1;

            if (empty($reponse)) {
                $_SESSION['error'] = "La réponse ne peut pas être vide.";
                header('Location: index.php?page=admin_reclamations');
                exit;
            }

            $reclamationModel = new Reclamation();
            
            // 1. Mise à jour BDD
            if ($reclamationModel->repondre($id_reclamation, $reponse, $id_admin)) {
                
                // 2. ENVOI DE L'EMAIL
                $rec = $reclamationModel->getById($id_reclamation);
                
                if ($rec) {
                    // Inclusion du service
                    require_once __DIR__ . '/../Services/EmailService.php';
                    
                    // Appel statique (plus simple)
                    $emailSent = EmailService::envoyerReponseReclamation(
                        $rec['email'], 
                        $rec['nom_etudiant'], 
                        $reponse
                    );

                    if ($emailSent) {
                        $_SESSION['success'] = "Réponse enregistrée et email envoyé avec succès !";
                    } else {
                        $_SESSION['success'] = "Réponse enregistrée (mais erreur lors de l'envoi du mail).";
                    }
                }

            } else {
                $_SESSION['error'] = "Erreur technique lors de la sauvegarde.";
            }

            header('Location: index.php?page=admin_reclamations');
            exit;
        }
    }
}