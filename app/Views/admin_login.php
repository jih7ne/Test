<?php
// app/Views/admin_login.php
// Note: session_start() est géré dans le contrôleur login.php, pas ici

// Si déjà connecté, rediriger vers le dashboard
if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ?page=admin_dashboard');
    exit;
}

// Message de déconnexion réussie
$logout_message = '';
if (isset($_GET['message']) && $_GET['message'] === 'logout_success') {
    $logout_message = 'Vous avez été déconnecté avec succès';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - <?php echo APP_NAME ?? 'UniversityTech'; ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: linear-gradient(135deg, #800000 0%, #600000 50%, #400000 100%);
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }
        
        .animate-slide-up {
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .login-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full flex justify-center items-center">

    <div class="w-full max-w-md animate-slide-up">
        <!-- Logo et Titre -->
        <div class="text-center mb-8 animate-fade-in">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-[#CCB800] text-white mb-4 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">Espace Administrateur</h1>
            <p class="text-[#CCB800] font-medium">UniversityTech</p>
        </div>

        <!-- Carte de Connexion -->
        <div class="login-card rounded-2xl shadow-2xl p-8 border-2 border-[#CCB800]">
            
            <?php if ($logout_message): ?>
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="font-semibold"><?php echo htmlspecialchars($logout_message); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div id="alert-message" class="mb-6 hidden"></div>

            <form id="loginForm" method="POST" action="?page=login" class="space-y-6">
                
                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-2">
                        Adresse Email <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                        </div>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required
                            class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent transition-all duration-300"
                            placeholder="admin@exemple.com"
                            autocomplete="email"
                            autofocus
                        >
                    </div>
                </div>

                <!-- Mot de Passe -->
                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-2">
                        Mot de Passe <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent transition-all duration-300"
                            placeholder="••••••••"
                            autocomplete="current-password"
                        >
                    </div>
                </div>

                <!-- Se souvenir de moi -->
                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        id="remember" 
                        name="remember"
                        class="w-4 h-4 text-[#800000] border-gray-300 rounded focus:ring-[#800000]"
                    >
                    <label for="remember" class="ml-2 text-sm text-gray-700">
                        Se souvenir de moi
                    </label>
                </div>

                <!-- Bouton de Connexion -->
                <button 
                    type="submit" 
                    id="loginBtn"
                    class="w-full bg-gradient-to-r from-[#800000] to-[#600000] text-white py-3 rounded-lg font-bold text-lg hover:from-[#600000] hover:to-[#400000] transition-all duration-300 shadow-lg transform hover:scale-105 flex items-center justify-center"
                >
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                    <span id="btnText">Se connecter</span>
                    <svg id="loader" class="hidden animate-spin w-6 h-6 ml-2" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </form>

            <!-- Lien Retour -->
            <div class="mt-6 text-center border-t border-gray-200 pt-6">
                <a href="?page=accueil" class="text-[#800000] hover:text-[#600000] font-medium transition-colors duration-300 inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour à l'accueil
                </a>
            </div>
        </div>

        <!-- Note de Sécurité -->
        <div class="mt-6 text-center text-white/80 text-sm">
            <p>Connexion sécurisée</p>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const btn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            const loader = document.getElementById('loader');
            const alertBox = document.getElementById('alert-message');
            
            // Désactiver le bouton et afficher le loader
            btn.disabled = true;
            btnText.textContent = 'Connexion...';
            loader.classList.remove('hidden');
            alertBox.classList.add('hidden');
            
            // Récupérer les données du formulaire
            const formData = new FormData(form);
            
            // Envoyer la requête
            fetch('?page=login', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Si la réponse contient "admin_dashboard", c'est un succès
                if (data.includes('admin_dashboard') || data.includes('Tableau de Bord')) {
                    // Redirection réussie
                    window.location.href = '?page=admin_dashboard';
                } else {
                    // Afficher le message d'erreur
                    alertBox.className = 'mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded animate-fade-in';
                    alertBox.innerHTML = `
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            <span class="font-semibold">Email ou mot de passe incorrect</span>
                        </div>
                    `;
                    alertBox.classList.remove('hidden');
                    
                    // Réactiver le bouton
                    btn.disabled = false;
                    btnText.textContent = 'Se connecter';
                    loader.classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alertBox.className = 'mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded animate-fade-in';
                alertBox.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span class="font-semibold">Une erreur est survenue. Veuillez réessayer.</span>
                    </div>
                `;
                alertBox.classList.remove('hidden');
                
                btn.disabled = false;
                btnText.textContent = 'Se connecter';
                loader.classList.add('hidden');
            });
        });
    </script>
</body>
    </div>
</html>