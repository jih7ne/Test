<?php
// public/index.php - VERSION MISE À JOUR

// Activez l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Définissez le chemin racine
define('ROOT_PATH', dirname(__DIR__)); // Remonte d'un niveau depuis /public

// Charger la configuration (qui charge aussi le .env)
require_once ROOT_PATH . '/config/config.php';


//nouha
// Gestion de la soumission du formulaire de réclamation
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'soumettre_reclamation') {
    require_once ROOT_PATH . '/app/Controllers/ReclamationController.php';
    $controller = new ReclamationController();
    $controller->soumettre();
    exit;   
    }
elseif ($_GET['action'] === 'traiter_reclamation_admin') {
        require_once ROOT_PATH . '/app/Controllers/ReclamationController.php';
        $controller = new ReclamationController();
        $controller->traiterReponse();
        exit;
    }   
elseif ($_GET['action'] === 'traiter_reclamation_admin') {
        require_once ROOT_PATH . '/app/Controllers/ReclamationController.php';
        $controller = new ReclamationController();
        $controller->traiterReponse();
        exit;
    }
}


// Router simple
$page = $_GET['page'] ?? 'accueil';

// Pages qui ne nécessitent pas de header/footer
//nouha
$standalone_pages = ['traiter_demande', 'login', 'logout', 'admin_dashboard','admin_login', 'admin_demandes', 'admin_reclamations', 'admin_historique'];

// Pages disponibles
$pages = [
    'accueil', 
    'a_propos', 
    'demande_document', //nouha
    'reclamation',
    'traiter_demande',
    'admin_login',
    'login',
    'logout',
    'admin_dashboard',
    'admin_demandes',
    'admin_reclamations',
    'admin_historique'
];

if (!in_array($page, $pages)) {
    $page = 'accueil';
}

// Si c'est une page standalone (traiter_demande, login, logout, admin)
if (in_array($page, $standalone_pages)) {
    // Pages de contrôleur
    if ($page === 'traiter_demande' || $page === 'login' || $page === 'logout') {
        include ROOT_PATH . '/app/Controllers/' . $page . '.php';
    } 
    
    //nouha
    elseif ($page === 'admin_reclamations') {
        require_once ROOT_PATH . '/app/Controllers/ReclamationController.php';
        $controller = new ReclamationController();
        $controller->indexAdmin(); // C'est ici qu'on récupère les données !
    }
    // Pages admin (vues complètes)
    else {
        include ROOT_PATH . '/app/Views/' . $page . '.php';
    }
    
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pour les pages normales, inclure header/footer
include ROOT_PATH . '/app/Views/header.php';
include ROOT_PATH . '/app/Views/' . $page . '.php';
include ROOT_PATH . '/app/Views/footer.php';
?>