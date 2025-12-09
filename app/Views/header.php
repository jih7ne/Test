<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniversityTech - Services Étudiants Digitalisés</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts pour Times New Roman -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <style>
        :root {
            --primary: #800000;
            --secondary: #CCB800;
            --background: #F5F5DC;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: var(--background);
        }
        
        .typewriter {
            overflow: hidden;
            border-right: .15em solid white;
            white-space: nowrap;
            margin: 0 auto;
            animation: typing 3.5s steps(40, end), blink-caret .75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: white; }
        }
        
        .slide {
            animation: slideFade 0.8s ease-in-out;
        }
        
        @keyframes slideFade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .scrolling-text {
            animation: scrollText 30s linear infinite;
            display: inline-block;
            padding-left: 100%;
        }
        
        @keyframes scrollText {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
        
        /* Animation pour les cartes de documents */
        .document-card {
            transition: all 0.3s ease;
        }
        
        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(128, 0, 0, 0.15);
        }
        
        /* Animation pour les boutons */
        .btn-primary {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: scale(1.05);
        }
        
        .btn-primary::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        .btn-primary:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }
        
        /* Overlay pour l'image de fond */
        .hero-overlay {
            background: linear-gradient(to right, rgba(128, 0, 0, 0.85), rgba(96, 0, 0, 0.7));
        }
        
        /* Animation pour les icônes */
        .icon-hover {
            transition: transform 0.3s ease;
        }
        
        .icon-hover:hover {
            transform: scale(1.1);
        }

        /* Badge admin */
        .admin-badge {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .admin-badge::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 10px;
            padding: 2px;
            background: linear-gradient(45deg, #CCB800, #FFD700);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
        }
    </style>
</head>
<body class="bg-[#F5F5DC] font-['Times_New_Roman',Times,serif]">
    
    <!-- Bandeau Supérieur (Top Bar Dynamique) -->
    <div class="bg-[#800000] text-white py-2 overflow-hidden relative">
        <div class="whitespace-nowrap scrolling-text">
            <span class="inline-flex items-center mx-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 mr-2 icon-hover">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                Téléphone : +212 5 39 00 00 00
            </span>
            <span class="inline-flex items-center mx-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 mr-2 icon-hover">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
                Email : contact@universitytech.univ
            </span>
            <span class="inline-flex items-center mx-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 mr-2 icon-hover">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                Adresse : Campus Principal, Ville Universitaire
            </span>
            <!-- Duplication pour un défilement continu -->
            <span class="inline-flex items-center mx-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 mr-2 icon-hover">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                Téléphone : +212 5 39 00 00 00
            </span>
            <span class="inline-flex items-center mx-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 mr-2 icon-hover">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
                Email : contact@universitytech.univ
            </span>
            <span class="inline-flex items-center mx-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 mr-2 icon-hover">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                Adresse : Campus Principal, Ville Universitaire
            </span>
        </div>
    </div>

    <!-- Header Dynamique (Menu de Navigation) -->
    <header class="bg-white shadow-lg sticky top-0 z-10">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <!-- Logo / Nom du site -->
                <div class="mb-4 md:mb-0 flex items-center space-x-4">
                    <?php
                    // Déterminer le chemin correct pour le logo
                    $logo_path = 'images/logo.png';
                    if (file_exists(ROOT_PATH . '/public/images/logo.png')) {
                        $logo_path = 'images/logo.png';
                    }
                    ?>
                    <img src="<?php echo $logo_path; ?>" alt="UniversityTech Logo" class="h-20 w-auto" onerror="this.style.display='none'">
                    <div>
                        <a href="?page=accueil" class="text-3xl font-bold text-[#800000] hover:text-[#CCB800] transition-colors duration-300">UniversityTech</a>
                        <p class="text-sm text-gray-600 italic">Services étudiants digitalisés</p>
                    </div>
                </div>
                
                <!-- Navigation -->
                <nav class="w-full md:w-auto">
                    <ul class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-8">
                        <li>
                            <a href="?page=accueil" class="text-[#800000] hover:text-[#CCB800] font-medium text-lg transition-colors duration-300 relative group">
                                Accueil
                                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#CCB800] transition-all duration-300 group-hover:w-full"></span>
                            </a>
                        </li>
                        <li>
                            <a href="?page=a_propos" class="text-[#800000] hover:text-[#CCB800] font-medium text-lg transition-colors duration-300 relative group">
                                À Propos
                                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#CCB800] transition-all duration-300 group-hover:w-full"></span>
                            </a>
                        </li>
                        <li>
                            <a href="?page=demande_document" class="bg-[#CCB800] text-white px-6 py-2 rounded-lg font-medium hover:bg-[#b3a300] transition-colors duration-300 shadow-md flex items-center btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                                Demander Document
                            </a>
                        </li>
                        <li>
                            <a href="?page=reclamation" class="text-[#800000] hover:text-[#CCB800] font-medium text-lg transition-colors duration-300 relative group">
                                Poser Réclamation
                                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#CCB800] transition-all duration-300 group-hover:w-full"></span>
                            </a>
                        </li>
                        <li>
                            <a href="?page=admin_login" class="admin-badge bg-gradient-to-r from-[#800000] to-[#600000] text-white px-6 py-2 rounded-lg font-medium hover:from-[#600000] hover:to-[#400000] transition-all duration-300 shadow-md flex items-center btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                Admin
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Contenu Principal -->
    <main class="container mx-auto px-4 py-8">
    
<?php
// Définir les chemins d'images pour utilisation dans les vues
$img_uni = file_exists(ROOT_PATH . '/public/images/uni.jpg') ? 'images/uni.jpg' : '';
?>