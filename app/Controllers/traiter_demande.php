<?php
// app/Controllers/traiter_demande.php

header('Content-Type: application/json');

// Inclure les fichiers nécessaires
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/app/Models/Etudiant.php';
require_once ROOT_PATH . '/app/Models/Demande.php';
require_once ROOT_PATH . '/app/Services/EmailService.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $email = trim($_POST['email'] ?? '');
    $num_apogee = trim($_POST['num_apogee'] ?? '');
    $cin = trim($_POST['cin'] ?? '');
    $type_demande = $_POST['type_demande'] ?? '';

    // Validation de base
    if (empty($email) || empty($num_apogee) || empty($cin) || empty($type_demande)) {
        echo json_encode([
            'success' => false,
            'message' => 'Veuillez remplir tous les champs obligatoires.'
        ]);
        exit;
    }

    // Connexion à la base de données
    $database = new Database();
    $db = $database->getConnection();

    // Vérifier les informations de l'étudiant
    $etudiant = new Etudiant($db);
    
    if (!$etudiant->verifierEtudiant($email, $num_apogee, $cin)) {
        echo json_encode([
            'success' => false,
            'message' => 'Les informations fournies ne correspondent à aucun étudiant dans notre base de données. Veuillez vérifier votre email, numéro Apogée et CIN.'
        ]);
        exit;
    }

    // Créer la demande
    $demande = new Demande($db);
    $demande->id_etudiant = $etudiant->id_etudiant;
    $demande->type_demande = $type_demande;

    if ($demande->create()) {
        $success = true;
        $errorMessage = '';

        // Traiter les informations supplémentaires selon le type de demande
        switch ($type_demande) {
            case 'convention_stage':
                $conventionData = [
                    'nom_entreprise' => trim($_POST['nom_entreprise'] ?? ''),
                    'email_entreprise' => trim($_POST['email_entreprise'] ?? ''),
                    'representant_entreprise' => trim($_POST['representant_entreprise'] ?? ''),
                    'adresse_entreprise' => trim($_POST['adresse_entreprise'] ?? ''),
                    'ville_entreprise' => trim($_POST['ville_entreprise'] ?? ''),
                    'secteur' => trim($_POST['secteur'] ?? ''),
                    'date_stage' => trim($_POST['date_stage'] ?? ''),
                    'telephone_entreprise' => trim($_POST['telephone_entreprise'] ?? ''),
                    'tel_encadrant' => trim($_POST['tel_encadrant'] ?? ''),
                    'email_encadrant' => trim($_POST['email_encadrant'] ?? '')
                ];

                if (!$demande->createConventionStage($conventionData)) {
                    $success = false;
                    $errorMessage = 'Erreur lors de l\'enregistrement des informations de l\'entreprise.';
                }
                break;

            case 'releve_notes':
                $anneeUniversitaire = trim($_POST['annee_universitaire'] ?? '');
                
                if (empty($anneeUniversitaire)) {
                    $success = false;
                    $errorMessage = 'Veuillez sélectionner l\'année universitaire.';
                } else {
                    $semestreValue = trim($_POST['semestre'] ?? '');
                    $releveData = [
                        'annee_universitaire' => (int)$anneeUniversitaire,
                        'semestre' => !empty($semestreValue) ? (int)$semestreValue : null
                    ];

                    if (!$demande->createReleveNotes($releveData)) {
                        $success = false;
                        $errorMessage = 'Erreur lors de l\'enregistrement des informations du relevé de notes.';
                    }
                }
                break;

            case 'attestation_reussite':
                $anneeUniversitaire = trim($_POST['annee_universitaire'] ?? '');
                
                if (empty($anneeUniversitaire)) {
                    $success = false;
                    $errorMessage = 'Veuillez sélectionner l\'année universitaire.';
                } else {
                    $attestationData = [
                        'annee_universitaire' => (int)$anneeUniversitaire
                    ];

                    if (!$demande->createAttestationReussite($attestationData)) {
                        $success = false;
                        $errorMessage = 'Erreur lors de l\'enregistrement des informations de l\'attestation de réussite.';
                    }
                }
                break;
        }

        if (!$success) {
            echo json_encode([
                'success' => false,
                'message' => $errorMessage
            ]);
            exit;
        }

        // Envoyer l'email de confirmation
        try {
            EmailService::envoyerEmailConfirmation(
                $etudiant->email,
                $etudiant->nom_etudiant,
                $type_demande,
                $demande->id_demande
            );
        } catch (Exception $e) {
            // L'email n'a pas été envoyé mais la demande est enregistrée
        }

        // Préparer le message de succès selon le type de demande
        $typeMessages = [
            'convention_stage' => 'Convention de Stage',
            'releve_notes' => 'Relevé de Notes',
            'attestation_reussite' => 'Attestation de Réussite',
            'attestation_scolarite' => 'Attestation de Scolarité'
        ];

        $typeMessage = $typeMessages[$type_demande] ?? 'Document';

        echo json_encode([
            'success' => true,
            'message' => "Votre demande de {$typeMessage} a été enregistrée avec succès ! Un email de confirmation vous a été envoyé. Numéro de demande : #{$demande->id_demande}"
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Une erreur est survenue lors de l\'enregistrement de votre demande. Veuillez réessayer.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ]);
}
?>