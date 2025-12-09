
<div class="slide">
    <!-- Section Titre -->
    <section class="mb-12 pt-8">
        <div class="text-center mb-10 animate-fade-in">
            <h1 class="text-4xl font-bold text-[#800000] mb-4">Espace de Réclamation</h1>
            <div class="w-24 h-1 bg-[#CCB800] mx-auto"></div>
            <p class="text-lg text-gray-700 mt-6">Remplissez le formulaire ci-dessous pour signaler un problème avec une demande</p>
        </div>
    </section>

    <!-- Messages de succès/erreur PHP -->
    <div class="max-w-4xl mx-auto mb-6">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-lg flex items-center animate-slide-up">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-semibold"><?= $_SESSION['error']; unset($_SESSION['error']); ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-lg flex items-center animate-slide-up">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-semibold"><?= $_SESSION['success']; unset($_SESSION['success']); ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Formulaire de Réclamation -->
    <section class="mb-12">
        <div class="bg-white rounded-xl shadow-xl p-8 max-w-4xl mx-auto">
            <form action="index.php?action=soumettre_reclamation" method="POST" class="space-y-6">
                
                <!-- Section 1: Identification -->
                <div class="border-b border-gray-200 pb-6">
                    <h2 class="text-2xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-3">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Identification de la demande
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-gray-700 font-semibold mb-2">
                                Adresse Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent transition-all duration-300"
                                   placeholder="exemple@etu.uae.ac.ma">
                        </div>

                        <!-- Numéro de Demande -->
                        <div>
                            <label for="id_demande" class="block text-gray-700 font-semibold mb-2">
                                Numéro de la demande <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500 font-bold">#</span>
                                <input type="number" id="id_demande" name="id_demande" required
                                       class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent transition-all duration-300"
                                       placeholder="6">
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Reçu dans l'email de confirmation.</p>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Type de Réclamation -->
                <div class="border-b border-gray-200 pb-6">
                    <h2 class="text-2xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-3">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        Motif de la réclamation
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Retard -->
                        <label class="reclamation-type-card cursor-pointer">
                            <input type="radio" name="type_reclamation" value="Retard" class="hidden reclamation-radio" required>
                            <div class="border-2 border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#800000] hover:shadow-lg h-full">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-[#CCB800] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <h3 class="text-lg font-bold text-[#800000]">Retard de traitement</h3>
                                    </div>
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center radio-indicator">
                                        <div class="w-3 h-3 rounded-full bg-[#800000] hidden radio-dot"></div>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm">Le délai de traitement est dépassé et ma demande est toujours en attente.</p>
                            </div>
                        </label>

                        <!-- Refus -->
                        <label class="reclamation-type-card cursor-pointer">
                            <input type="radio" name="type_reclamation" value="Refus" class="hidden reclamation-radio" required>
                            <div class="border-2 border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#800000] hover:shadow-lg h-full">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-[#800000] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                        <h3 class="text-lg font-bold text-[#800000]">Contestation de Refus</h3>
                                    </div>
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center radio-indicator">
                                        <div class="w-3 h-3 rounded-full bg-[#800000] hidden radio-dot"></div>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm">Ma demande a été refusée et je souhaite apporter des précisions.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Section 3: Explication -->
                <div>
                    <h2 class="text-2xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-3">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Votre Explication
                    </h2>
                    <div>
                        <label for="message" class="block text-gray-700 font-semibold mb-2">
                            Description détaillée <span class="text-red-500">*</span>
                        </label>
                        <textarea id="message" name="message" rows="5" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent transition-all duration-300"
                                  placeholder="Veuillez expliquer clairement la situation..."></textarea>
                    </div>
                </div>

                <!-- Bouton de Soumission -->
                <div class="text-center pt-6">
                    <button type="submit" 
                            class="bg-[#800000] text-white px-10 py-4 rounded-lg font-bold text-lg hover:bg-[#600000] transition-all duration-300 shadow-lg transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 inline-block mr-2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        Envoyer la Réclamation
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- Script pour gérer l'effet visuel de sélection des cartes (comme sur ta page demande) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('.reclamation-radio');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            // 1. On retire le style "actif" de toutes les cartes
            document.querySelectorAll('.reclamation-type-card').forEach(card => {
                const container = card.querySelector('div');
                const indicator = card.querySelector('.radio-dot');
                
                // On remet le style par défaut
                container.classList.remove('border-[#800000]', 'bg-[#800000]/5', 'ring-2', 'ring-[#800000]');
                container.classList.add('border-gray-300');
                indicator.classList.add('hidden');
            });

            // 2. On ajoute le style "actif" à la carte sélectionnée
            const selectedCard = this.closest('.reclamation-type-card');
            const container = selectedCard.querySelector('div');
            const indicator = selectedCard.querySelector('.radio-dot');
            
            container.classList.remove('border-gray-300');
            container.classList.add('border-[#800000]', 'bg-[#800000]/5', 'ring-2', 'ring-[#800000]');
            indicator.classList.remove('hidden');
        });
    });
});
</script>

<style>
/* Animations identiques à ta page de demande */
.animate-fade-in {
    animation: fadeIn 0.8s ease-out;
}

.animate-slide-up {
    animation: slideUp 0.5s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>