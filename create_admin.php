<?php
// create_admin.php - À placer dans le dossier racine du projet
// Ce script permet de créer un administrateur facilement

// Activez l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Définir ROOT_PATH
define('ROOT_PATH', __DIR__);

// Charger la configuration
require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/app/Models/Administrateur.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();
$admin = new Administrateur($db);

// Informations de l'administrateur à créer
$nom = 'Administrateur Principal';
$email = 'admin@exemple.com';
$password = 'admin123'; // À CHANGER EN PRODUCTION!

// Créer l'administrateur
$id = $admin->create($nom, $email, $password);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création Administrateur</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #c3e6cb;
            margin: 20px 0;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
            margin: 20px 0;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #bee5eb;
            margin: 20px 0;
        }
        .credentials {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ffeaa7;
            margin: 20px 0;
        }
        .credentials strong {
            display: block;
            margin-bottom: 10px;
            color: #856404;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background: #5568d3;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ffeaa7;
            margin: 20px 0;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        h2 {
            color: #555;
            margin-top: 30px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Création d'un Administrateur</h1>
        
        <?php if ($id): ?>
            <div class="success">
                ✅ <strong>Administrateur créé avec succès!</strong><br>
                ID de l'administrateur: <?php echo $id; ?>
            </div>
            
            <div class="credentials">
                <strong>📋 Identifiants de connexion:</strong>
                <p>
                    <strong>Email:</strong> <code><?php echo htmlspecialchars($email); ?></code><br>
                    <strong>Mot de passe:</strong> <code><?php echo htmlspecialchars($password); ?></code>
                </p>
            </div>
            
            <div class="warning">
                ⚠️ <strong>IMPORTANT - SÉCURITÉ:</strong><br>
                1. Changez immédiatement le mot de passe après la première connexion<br>
                2. Supprimez ce fichier <code>create_admin.php</code> après utilisation<br>
                3. Ne partagez jamais vos identifiants
            </div>
            
            <div class="info">
                <strong>🎯 Prochaines étapes:</strong><br>
                1. Cliquez sur le bouton ci-dessous pour vous connecter<br>
                2. Utilisez les identifiants affichés ci-dessus<br>
                3. Accédez au tableau de bord administrateur<br>
                4. <strong>N'oubliez pas de supprimer ce fichier!</strong>
            </div>
            
            <a href="?page=admin_login">Se connecter au Dashboard Admin</a>
            
        <?php else: ?>
            <div class="error">
                ❌ <strong>Erreur lors de la création de l'administrateur</strong><br>
                Vérifiez la connexion à la base de données et réessayez.
            </div>
            
            <h2>🔍 Vérifications à effectuer:</h2>
            <ul>
                <li>La base de données est-elle créée?</li>
                <li>Les tables existent-elles? (notamment la table <code>administrateur</code>)</li>
                <li>Les informations de connexion dans <code>.env</code> sont-elles correctes?</li>
                <li>L'email <?php echo htmlspecialchars($email); ?> existe-t-il déjà?</li>
            </ul>
        <?php endif; ?>
        
        <h2>📚 Documentation Rapide</h2>
        <p>
            <strong>Structure du projet:</strong><br>
            - <code>app/Models/Administrateur.php</code> : Modèle administrateur<br>
            - <code>app/Controllers/login.php</code> : Contrôleur de connexion<br>
            - <code>app/Views/admin_login.php</code> : Page de connexion<br>
            - <code>app/Views/admin_dashboard.php</code> : Dashboard administrateur
        </p>
        
        <p>
            <strong>Routes disponibles:</strong><br>
            - <code>?page=admin_login</code> : Page de connexion admin<br>
            - <code>?page=admin_dashboard</code> : Dashboard (après connexion)<br>
            - <code>?page=logout</code> : Déconnexion
        </p>
    </div>
</body>
</html>