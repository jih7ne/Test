<div class="slide">
    <!-- Section Titre -->
    <section class="mb-12">
        <div class="text-center mb-10 animate-fade-in">
            <h1 class="text-4xl font-bold text-[#800000] mb-4 transform transition-transform duration-500 hover:scale-105">À Propos de UniversityTech</h1>
            <div class="w-24 h-1 bg-[#CCB800] mx-auto"></div>
        </div>
        
        <div class="flex flex-col md:flex-row bg-white rounded-xl shadow-xl p-8 mb-10 animate-slide-up">
            <!-- Logo de l'université -->
            <div class="md:w-1/4 mb-6 md:mb-0 md:pr-8 flex justify-center md:justify-start">
                <div class="relative w-48 h-48 md:w-64 md:h-64 animate-float">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#800000] to-[#600000] rounded-xl shadow-lg flex items-center justify-center p-4 transform transition-all duration-500 hover:scale-105 hover:shadow-2xl">
                        <div class="text-center">
                            <div class="w-20 h-20 md:w-24 md:h-24 mx-auto mb-4 bg-white rounded-full flex items-center justify-center transform transition-transform duration-500 hover:rotate-12">
                            <?php
                    // Déterminer le chemin correct pour le logo
                    $logo_path = 'images/logo.png';
                    if (file_exists(ROOT_PATH . '/public/images/logo.png')) {
                        $logo_path = 'images/logo.png';
                    }
                    ?>
                    <img src="<?php echo $logo_path; ?>" alt="UniversityTech Logo" class="h-20 w-auto" onerror="this.style.display='none'">
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">UniversityTech</h3>
                            <p class="text-sm text-[#CCB800] font-semibold">Excellence Digitale</p>
                        </div>
                        <!-- Effet de lueur -->
                        <div class="absolute inset-0 rounded-xl border-2 border-[#CCB800] opacity-0 animate-pulse"></div>
                    </div>
                </div>
            </div>
            
            <!-- Contenu texte -->
            <div class="md:w-3/4">
                <h2 class="text-2xl font-bold text-[#800000] mb-6 transform transition-all duration-500 hover:translate-x-2">Notre Vision de la Digitalisation Universitaire</h2>
                <p class="text-lg text-gray-700 mb-4 animate-fade-in-delay">
                    Dans un monde académique en pleine mutation, l'efficacité administrative est la clé de la réussite étudiante. UniversityTech est né de la volonté de combler le fossé entre les procédures administratives traditionnelles et les attentes numériques d'une nouvelle génération d'étudiants.
                </p>
                <p class="text-lg text-gray-700 mb-4">
                    Notre plateforme est la solution pour :
                </p>
                <ul class="list-disc pl-6 mt-4 space-y-2">
                    <li class="text-lg text-gray-700 animate-slide-right" style="animation-delay: 0.1s">
                        <span class="font-semibold text-[#800000]">Accélérer le traitement des dossiers</span> grâce à une automatisation intelligente.
                    </li>
                    <li class="text-lg text-gray-700 animate-slide-right" style="animation-delay: 0.2s">
                        <span class="font-semibold text-[#800000]">Offrir une traçabilité complète</span> des demandes de chaque étudiant.
                    </li>
                    <li class="text-lg text-gray-700 animate-slide-right" style="animation-delay: 0.3s">
                        <span class="font-semibold text-[#800000]">Libérer le personnel administratif</span> pour des tâches à plus forte valeur ajoutée.
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Section Fonctionnalités Clés -->
    <section class="mb-12">
        <div class="bg-white rounded-xl shadow-xl p-8">
            <!-- Titre avec style similaire à la première section -->
            <div class="text-center mb-10 animate-fade-in">
                <h2 class="text-4xl font-bold text-[#800000] mb-4 transform transition-transform duration-500 hover:scale-105">Fonctionnalités Clés de la Plateforme</h2>
                <div class="w-24 h-1 bg-[#CCB800] mx-auto"></div>
            </div>
            
            <p class="text-lg text-gray-700 mb-8 text-center animate-fade-in-delay">
                La plateforme UniversityTech se divise en deux espaces principaux :
            </p>
            
            <!-- Espace Étudiant -->
            <div class="mb-12 animate-slide-up" style="animation-delay: 0.1s">
                <div class="flex items-center mb-6 transform transition-all duration-500 hover:translate-x-2">
                    <div class="w-12 h-12 rounded-full bg-[#800000] flex items-center justify-center mr-4 animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#800000] transform transition-transform duration-500 hover:scale-105">I - Espace Étudiant (Espace de Demande et de Suivi)</h3>
                </div>
                
                <p class="text-lg text-gray-700 mb-6">
                    Cet espace permet aux étudiants de :
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-[#CCB800] transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl animate-fade-in" style="animation-delay: 0.2s">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-[#CCB800] flex items-center justify-center mr-3 transform transition-transform duration-500 hover:rotate-12">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-white">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </div>
                            <h4 class="text-xl font-semibold text-[#800000]">Demander des documents</h4>
                        </div>
                        <p class="text-gray-700">Remplissage de formulaire (Email, N° Apogée, CIN) avec vérification instantanée des informations par rapport à une base de données simulée.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-[#CCB800] transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl animate-fade-in" style="animation-delay: 0.3s">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-[#CCB800] flex items-center justify-center mr-3 transform transition-transform duration-500 hover:rotate-12">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-white">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </div>
                            <h4 class="text-xl font-semibold text-[#800000]">Suivre l'état des demandes</h4>
                        </div>
                        <p class="text-gray-700">Visualisation claire du statut (En attente, Validée, Refusée) avec notifications en temps réel.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-[#CCB800] transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl animate-fade-in" style="animation-delay: 0.4s">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-[#CCB800] flex items-center justify-center mr-3 transform transition-transform duration-500 hover:rotate-12">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-white">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-semibold text-[#800000]">Faire une réclamation</h4>
                        </div>
                        <p class="text-gray-700">Service dédié en cas de retard ou de refus non justifié, avec suivi de la réponse administrative.</p>
                    </div>
                </div>
            </div>
            
            <!-- Espace Administration -->
            <div class="animate-slide-up" style="animation-delay: 0.5s">
                <div class="flex items-center mb-6 transform transition-all duration-500 hover:translate-x-2">
                    <div class="w-12 h-12 rounded-full bg-[#800000] flex items-center justify-center mr-4 animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#800000] transform transition-transform duration-500 hover:scale-105">II - Espace Administration (Gestion des Services)</h3>
                </div>
                
                <p class="text-lg text-gray-700 mb-6">
                    Sécurisé par login/mot de passe, cet espace permet aux administrateurs de :
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl animate-fade-in" style="animation-delay: 0.6s">
                        <h4 class="text-xl font-semibold text-[#800000] mb-4 flex items-center transform transition-transform duration-500 hover:translate-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-2 text-[#CCB800] animate-pulse">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                            Dashboard
                        </h4>
                        <p class="text-gray-700">Consultation des statistiques de demandes (acceptées, refusées, en attente) avec visualisations graphiques.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl animate-fade-in" style="animation-delay: 0.7s">
                        <h4 class="text-xl font-semibold text-[#800000] mb-4 flex items-center transform transition-transform duration-500 hover:translate-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-2 text-[#CCB800] animate-pulse">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Gestion des Demandes
                        </h4>
                        <p class="text-gray-700">Consultation et regroupement des demandes par type de document, validation ou refus avec envoi automatique d'email (et raison en cas de refus).</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl animate-fade-in" style="animation-delay: 0.8s">
                        <h4 class="text-xl font-semibold text-[#800000] mb-4 flex items-center transform transition-transform duration-500 hover:translate-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-2 text-[#CCB800] animate-pulse">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                <line x1="12" y1="22.08" x2="12" y2="12"></line>
                            </svg>
                            Historique
                        </h4>
                        <p class="text-gray-700">Archivage complet des demandes traitées avec des filtres de recherche avancés.</p>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl animate-fade-in" style="animation-delay: 0.9s">
                        <h4 class="text-xl font-semibold text-[#800000] mb-4 flex items-center transform transition-transform duration-500 hover:translate-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-2 text-[#CCB800] animate-pulse">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            Gestion des Réclamations
                        </h4>
                        <p class="text-gray-700">Accès et réponse aux réclamations étudiantes avec suivi des résolutions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Engagement Qualité et Sécurité -->
    <section class="mb-12">
        <div class="bg-gradient-to-r from-[#800000] to-[#600000] text-white rounded-xl shadow-xl p-8 animate-slide-up">
            <h2 class="text-2xl font-bold mb-8 text-center transform transition-transform duration-500 hover:scale-105">Engagement Qualité et Sécurité</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center transform transition-all duration-300 hover:-translate-y-2 animate-fade-in" style="animation-delay: 0.1s">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#CCB800] text-white mb-6 transform transition-transform duration-500 hover:rotate-12 animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                            <polyline points="13 3 13 10 19 10"></polyline>
                            <polyline points="21 3 21 10 15 10"></polyline>
                            <path d="M11.5 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v11l-3.5-3.5L13 21l-1.5-5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Intuitive</h3>
                    <p>Design clair et expérience utilisateur simplifiée pour une prise en main immédiate par tous les utilisateurs.</p>
                </div>
                
                <div class="text-center transform transition-all duration-300 hover:-translate-y-2 animate-fade-in" style="animation-delay: 0.2s">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#CCB800] text-white mb-6 transform transition-transform duration-500 hover:rotate-12 animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Sécurisée</h3>
                    <p>Protection des données et confidentialité garantie avec chiffrement des informations sensibles.</p>
                </div>
                
                <div class="text-center transform transition-all duration-300 hover:-translate-y-2 animate-fade-in" style="animation-delay: 0.3s">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#CCB800] text-white mb-6 transform transition-transform duration-500 hover:rotate-12 animate-pulse">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Fiable</h3>
                    <p>Garantie d'un service continu et mise à jour régulière pour répondre aux évolutions des besoins universitaires.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* Animations CSS personnalisées */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideRight {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.8s ease-out forwards;
    }
    
    .animate-fade-in-delay {
        animation: fadeIn 0.8s ease-out 0.3s forwards;
        opacity: 0;
    }
    
    .animate-slide-up {
        animation: slideUp 0.8s ease-out forwards;
        opacity: 0;
    }
    
    .animate-slide-right {
        animation: slideRight 0.6s ease-out forwards;
        opacity: 0;
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
</style>