<?php
// app/Controllers/login.php

session_start();

header('Content-Type: application/json');

require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/app/Models/Administrateur.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validation de base
    if (empty($email) || empty($password)) {
        echo json_encode([
            'success' => false,
            'message' => 'Veuillez remplir tous les champs.'
        ]);
        exit;
    }

    // Validation du format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Format d\'email invalide.'
        ]);
        exit;
    }

    // Connexion à la base de données
    $database = new Database();
    $db = $database->getConnection();

    // Authentification
    $admin = new Administrateur($db);
    
    if ($admin->login($email, $password)) {
        // Stocker les informations dans la session
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin->id_administrateur;
        $_SESSION['admin_nom'] = $admin->nom_administrateur;
        $_SESSION['admin_email'] = $admin->email_administrateur;
        $_SESSION['login_time'] = time();

        echo json_encode([
            'success' => true,
            'message' => 'Connexion réussie !',
            'redirect' => '?page=admin_dashboard'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Email ou mot de passe incorrect.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ]);
}
?>