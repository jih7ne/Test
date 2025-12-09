</main>

<!-- Footer -->
<footer class="bg-[#800000] text-white py-8">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <h2 class="text-2xl font-bold">UniversityTech</h2>
                <p class="mt-2 opacity-90">Services étudiants digitalisés</p>
            </div>
            
            <div class="flex space-x-6">
                <a href="#" class="hover:text-[#CCB800] transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </a>
                <a href="#" class="hover:text-[#CCB800] transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                    </svg>
                </a>
                <a href="#" class="hover:text-[#CCB800] transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                </a>
                <a href="#" class="hover:text-[#CCB800] transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>
            </div>
        </div>
        
        <div class="border-t border-white/20 mt-8 pt-8 text-center">
            <p>&copy; 2025 UniversityTech. Tous droits réservés.</p>
            <p class="mt-2 opacity-90">Développé avec passion par des étudiants pour les étudiants.</p>
        </div>
    </div>
</footer>

<script>
    // Gestion du slideshow pour la page d'accueil
    if (window.location.href.indexOf('accueil') !== -1 || window.location.href.indexOf('index.php') !== -1) {
        let currentSlide = 0;
        const slides = document.querySelectorAll('#slideshow .slide');
        const slideButtons = document.querySelectorAll('[id^="slide-btn-"]');
        let slideshowInterval;

        function showSlide(slideIndex) {
            // Masquer toutes les diapositives
            slides.forEach(slide => {
                slide.style.opacity = '0';
                slide.style.zIndex = '0';
            });
            
            // Désactiver tous les boutons
            slideButtons.forEach(button => {
                button.classList.remove('bg-[#800000]');
                button.classList.add('bg-gray-300');
            });
            
            // Afficher la diapositive sélectionnée
            slides[slideIndex].style.opacity = '1';
            slides[slideIndex].style.zIndex = '10';
            
            // Activer le bouton correspondant
            slideButtons[slideIndex].classList.remove('bg-gray-300');
            slideButtons[slideIndex].classList.add('bg-[#800000]');
            
            currentSlide = slideIndex;
        }

        function nextSlide() {
            let nextSlideIndex = (currentSlide + 1) % slides.length;
            showSlide(nextSlideIndex);
        }

        function startSlideshow() {
            slideshowInterval = setInterval(nextSlide, 5000);
        }

        // Initialiser le slideshow
        document.addEventListener('DOMContentLoaded', function() {
            if (slides.length > 0) {
                showSlide(0);
                startSlideshow();
            }
        });
    }
</script>
</body>
</html>