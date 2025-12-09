<div class="slide">
    <!-- Section 1: Image d'En-tête avec texte animé -->
    <section class="mb-16">
        <div class="relative h-96 rounded-xl overflow-hidden shadow-xl">
            <?php if (!empty($img_uni)): ?>
            <!-- Image de fond universitaire -->
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?php echo $img_uni; ?>');">
                <!-- Overlay noir transparent -->
                <div class="absolute inset-0 bg-black/40"></div>
            <?php else: ?>
            <!-- Fallback avec dégradé si l'image n'existe pas -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#800000] to-[#600000]">
            <?php endif; ?>
                <!-- Texte au centre -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center p-8">
                        <h2 class="typewriter text-4xl md:text-5xl font-bold text-white mb-4">UniversityTech : Simplifiez votre vie universitaire.</h2>
                        <p class="text-xl text-white opacity-90 mt-6">Services étudiants digitalisés pour une administration efficace</p>
                        <div class="mt-8">
                            <a href="?page=demande_document" class="bg-[#CCB800] text-white px-8 py-3 rounded-lg font-medium hover:bg-[#b3a300] transition-all duration-300 shadow-lg btn-primary inline-flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                                Commencer maintenant
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Documents Disponibles avec containers BLANCS -->
    <section class="mb-16">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-[#800000] mb-4">Nos Documents Disponibles</h2>
            <p class="text-lg text-gray-700 max-w-3xl mx-auto">Découvrez la liste des documents officiels que vous pouvez demander en ligne via notre plateforme.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Carte 1: Attestation de Scolarité -->
            <div class="document-card bg-white rounded-xl p-6 border-2 border-[#800000] shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-[#800000] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-[#800000] text-center mb-3">Attestation de Scolarité</h3>
                <p class="text-gray-700 text-center mb-6">Preuve de votre inscription pour l'année universitaire en cours.</p>
                <div class="text-center">
                    <a href="?page=demande_document" class="bg-[#800000] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#600000] transition-colors duration-300 btn-primary inline-block">
                        Demander ce document
                    </a>
                </div>
            </div>

            <!-- Carte 2: Attestation de Réussite -->
            <div class="document-card bg-white rounded-xl p-6 border-2 border-[#800000] shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-[#800000] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-[#800000] text-center mb-3">Attestation de Réussite</h3>
                <p class="text-gray-700 text-center mb-6">Certificat confirmant l'obtention de votre diplôme.</p>
                <div class="text-center">
                    <a href="?page=demande_document" class="bg-[#800000] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#600000] transition-colors duration-300 btn-primary inline-block">
                        Demander ce document
                    </a>
                </div>
            </div>

            <!-- Carte 3: Relevé de Notes -->
            <div class="document-card bg-white rounded-xl p-6 border-2 border-[#800000] shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-[#800000] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-[#800000] text-center mb-3">Relevé de Notes</h3>
                <p class="text-gray-700 text-center mb-6">Document officiel listant les résultats détaillés de vos modules.</p>
                <div class="text-center">
                    <a href="?page=demande_document" class="bg-[#800000] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#600000] transition-colors duration-300 btn-primary inline-block">
                        Demander ce document
                    </a>
                </div>
            </div>

            <!-- Carte 4: Convention de Stage -->
            <div class="document-card bg-white rounded-xl p-6 border-2 border-[#800000] shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-[#800000] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-[#800000] text-center mb-3">Convention de Stage</h3>
                <p class="text-gray-700 text-center mb-6">Document légal indispensable pour encadrer votre période de stage.</p>
                <div class="text-center">
                    <a href="?page=demande_document" class="bg-[#800000] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#600000] transition-colors duration-300 btn-primary inline-block">
                        Demander ce document
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Notre Mission - SLIDESHOW ROUGE TRANSPARENT -->
    <section class="mb-16">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-[#800000] mb-4">Notre Mission</h2>
            <p class="text-lg text-gray-700">Objectifs clés de l'application UniversityTech</p>
        </div>

        <div class="relative max-w-4xl mx-auto">
            <!-- Slideshow container -->
            <div id="mission-slideshow" class="relative h-80 overflow-hidden rounded-xl">
                <!-- Slide 1: Gain de Temps -->
                <div id="mission-slide-1" class="mission-slide absolute inset-0 p-8 flex flex-col justify-center opacity-100 bg-[#800000]/10 border-2 border-[#800000]/30 rounded-xl" style="z-index: 10;">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#800000] text-white mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-[#800000] mb-4">Objectif 1 : Gain de Temps</h3>
                        <p class="text-lg text-gray-700 max-w-3xl mx-auto">
                            Réduire l'attente : Notre plateforme permet de soumettre et de suivre vos demandes de documents en quelques clics, 24h/24, 7j/7, éliminant les déplacements inutiles et les longues files d'attente à l'administration.
                        </p>
                    </div>
                </div>
                
                <!-- Slide 2: Transparence et Suivi -->
                <div id="mission-slide-2" class="mission-slide absolute inset-0 p-8 flex flex-col justify-center opacity-0 bg-[#800000]/10 border-2 border-[#800000]/30 rounded-xl" style="z-index: 0;">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#800000] text-white mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-[#800000] mb-4">Objectif 2 : Transparence et Suivi</h3>
                        <p class="text-lg text-gray-700 max-w-3xl mx-auto">
                            Suivi en temps réel : Consultez l'état d'avancement de chaque demande (En attente, Acceptée, Refusée) et recevez des notifications claires.
                        </p>
                    </div>
                </div>
                
                <!-- Slide 3: Sécurité des Données -->
                <div id="mission-slide-3" class="mission-slide absolute inset-0 p-8 flex flex-col justify-center opacity-0 bg-[#800000]/10 border-2 border-[#800000]/30 rounded-xl" style="z-index: 0;">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#800000] text-white mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-[#800000] mb-4">Objectif 3 : Sécurité des Données</h3>
                        <p class="text-lg text-gray-700 max-w-3xl mx-auto">
                            Confidentialité assurée : Nous garantissons la protection de vos informations personnelles (CIN, N° Apogée, Email) conformément aux standards universitaires de sécurité.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Contrôles du slideshow -->
            <div class="flex justify-center mt-6 space-x-4">
                <button onclick="showMissionSlide(0)" id="mission-slide-btn-0" class="w-3 h-3 rounded-full bg-[#800000] hover:scale-125 transition-transform duration-300"></button>
                <button onclick="showMissionSlide(1)" id="mission-slide-btn-1" class="w-3 h-3 rounded-full bg-gray-300 hover:scale-125 transition-transform duration-300"></button>
                <button onclick="showMissionSlide(2)" id="mission-slide-btn-2" class="w-3 h-3 rounded-full bg-gray-300 hover:scale-125 transition-transform duration-300"></button>
            </div>
        </div>
    </section>

    <!-- Section 4: L'Équipe -->
    <section class="mb-16">
        <div class="bg-white rounded-xl shadow-xl p-8 border-2 border-[#800000]">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/3 mb-8 md:mb-0">
                    <div class="w-48 h-48 mx-auto rounded-full bg-gradient-to-r from-[#800000] to-[#CCB800] flex items-center justify-center icon-hover">
                        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-24 h-24 text-white">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>
                <div class="md:w-2/3 md:pl-10">
                    <h2 class="text-3xl font-bold text-[#800000] mb-4">L'Équipe UniversityTech</h2>
                    <h3 class="text-xl text-[#CCB800] font-semibold mb-4">Un projet étudiant, pour les étudiants.</h3>
                    <p class="text-lg text-gray-700 mb-4">
                        UniversityTech est une initiative développée par des étudiants passionnés d'informatique et de gestion de l'Université. Notre objectif est d'appliquer nos compétences pour créer des outils concrets qui améliorent l'expérience de la communauté étudiante et optimisent le travail de l'administration.
                    </p>
                    <p class="text-lg text-gray-700">
                        Nous comprenons vos besoins et travaillons constamment à l'amélioration de nos services.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: Contact -->
    <section class="mb-16">
        <div class="bg-[#800000] text-white rounded-xl shadow-xl p-8 border-2 border-[#CCB800]">
            <h2 class="text-3xl font-bold mb-8 text-center">Contact & Signalement</h2>
            <p class="text-lg mb-8 text-center">
                Si vous rencontrez un problème, constatez un bug ou souhaitez signaler un contenu, veuillez utiliser les informations de contact ci-dessous.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center document-card bg-white/10 rounded-lg p-6 hover:bg-white/20 transition-all duration-300">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-[#CCB800] text-white mb-4 icon-hover">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Email</h3>
                    <p>support@universitytech.univ</p>
                </div>
                
                <div class="text-center document-card bg-white/10 rounded-lg p-6 hover:bg-white/20 transition-all duration-300">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-[#CCB800] text-white mb-4 icon-hover">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Adresse</h3>
                    <p>Campus Principal, Bâtiment A, Bureau 101, Ville Universitaire</p>
                </div>
                
                <div class="text-center document-card bg-white/10 rounded-lg p-6 hover:bg-white/20 transition-all duration-300">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-[#CCB800] text-white mb-4 icon-hover">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Téléphone</h3>
                    <p>+212 5 XX XX XX XX</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Gestion du slideshow pour Notre Mission
let currentMissionSlide = 0;
const missionSlides = document.querySelectorAll('#mission-slideshow .mission-slide');
const missionSlideButtons = document.querySelectorAll('[id^="mission-slide-btn-"]');
let missionSlideshowInterval;

function showMissionSlide(slideIndex) {
    // Masquer toutes les diapositives
    missionSlides.forEach(slide => {
        slide.style.opacity = '0';
        slide.style.zIndex = '0';
    });
    
    // Désactiver tous les boutons
    missionSlideButtons.forEach(button => {
        button.classList.remove('bg-[#800000]');
        button.classList.add('bg-gray-300');
    });
    
    // Afficher la diapositive sélectionnée
    missionSlides[slideIndex].style.opacity = '1';
    missionSlides[slideIndex].style.zIndex = '10';
    
    // Activer le bouton correspondant
    missionSlideButtons[slideIndex].classList.remove('bg-gray-300');
    missionSlideButtons[slideIndex].classList.add('bg-[#800000]');
    
    currentMissionSlide = slideIndex;
}

function nextMissionSlide() {
    let nextSlideIndex = (currentMissionSlide + 1) % missionSlides.length;
    showMissionSlide(nextSlideIndex);
}

function startMissionSlideshow() {
    missionSlideshowInterval = setInterval(nextMissionSlide, 5000); // Change toutes les 5 secondes
}

// Initialiser le slideshow
document.addEventListener('DOMContentLoaded', function() {
    if (missionSlides.length > 0) {
        showMissionSlide(0);
        startMissionSlideshow();
    }
    
    // Initialiser les icônes Lucide
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>