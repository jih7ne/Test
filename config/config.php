<?php
// config/config.php

// Charger l'autoloader de Composer
require_once ROOT_PATH . '/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

// Fonction helper pour récupérer les variables d'environnement
function env($key, $default = null) {
    return $_ENV[$key] ?? $default;
}

// Configuration de la base de données
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'demandes'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASSWORD', env('DB_PASSWORD', ''));

// Configuration Email
define('MAIL_HOST', env('MAIL_HOST', 'smtp.gmail.com'));
define('MAIL_PORT', env('MAIL_PORT', 587));
define('MAIL_USERNAME', env('MAIL_USERNAME'));
define('MAIL_PASSWORD', env('MAIL_PASSWORD'));
define('MAIL_FROM_EMAIL', env('MAIL_FROM_EMAIL'));
define('MAIL_FROM_NAME', env('MAIL_FROM_NAME', 'UniversityTech'));
define('MAIL_ENCRYPTION', env('MAIL_ENCRYPTION', 'tls'));

// Configuration Application
define('APP_NAME', env('APP_NAME', 'UniversityTech'));
define('APP_URL', env('APP_URL', 'http://localhost'));
define('APP_ENV', env('APP_ENV', 'development'));
?>