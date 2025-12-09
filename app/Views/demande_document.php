<div class="slide">
    <!-- Section Titre -->
    <section class="mb-12">
        <div class="text-center mb-10 animate-fade-in">
            <h1 class="text-4xl font-bold text-[#800000] mb-4">Demande de Document</h1>
            <div class="w-24 h-1 bg-[#CCB800] mx-auto"></div>
            <p class="text-lg text-gray-700 mt-6">Remplissez le formulaire ci-dessous pour demander un document officiel</p>
        </div>
    </section>

    <!-- Messages de succès/erreur -->
    <div id="message-container" class="mb-6"></div>

    <!-- Formulaire de Demande -->
    <section class="mb-12">
        <div class="bg-white rounded-xl shadow-xl p-8 max-w-4xl mx-auto">
            <form id="demandeForm" method="POST" class="space-y-6">
                
                <!-- Section 1: Informations Personnelles -->
                <div class="border-b border-gray-200 pb-6">
                    <h2 class="text-2xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-3">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Informations Personnelles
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

                        <!-- Numéro Apogée -->
                        <div>
                            <label for="num_apogee" class="block text-gray-700 font-semibold mb-2">
                                Numéro Apogée <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="num_apogee" name="num_apogee" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent transition-all duration-300"
                                   placeholder="20252026">
                        </div>

                        <!-- CIN -->
                        <div class="md:col-span-2">
                            <label for="cin" class="block text-gray-700 font-semibold mb-2">
                                CIN (Carte d'Identité Nationale) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="cin" name="cin" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent transition-all duration-300"
                                   placeholder="A123456">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Type de Document -->
                <div class="border-b border-gray-200 pb-6">
                    <h2 class="text-2xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-3">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                        Type de Document
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Attestation de Scolarité -->
                        <label class="document-type-card cursor-pointer">
                            <input type="radio" name="type_demande" value="attestation_scolarite" class="hidden document-radio" required>
                            <div class="border-2 border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#800000] hover:shadow-lg">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-lg font-bold text-[#800000]">Attestation de Scolarité</h3>
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center radio-indicator">
                                        <div class="w-3 h-3 rounded-full bg-[#800000] hidden radio-dot"></div>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm">Preuve de votre inscription pour l'année universitaire en cours</p>
                            </div>
                        </label>

                        <!-- Attestation de Réussite -->
                        <label class="document-type-card cursor-pointer">
                            <input type="radio" name="type_demande" value="attestation_reussite" class="hidden document-radio" required>
                            <div class="border-2 border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#800000] hover:shadow-lg">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-lg font-bold text-[#800000]">Attestation de Réussite</h3>
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center radio-indicator">
                                        <div class="w-3 h-3 rounded-full bg-[#800000] hidden radio-dot"></div>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm">Certificat confirmant la validation d'une année universitaire</p>
                            </div>
                        </label>

                        <!-- Relevé de Notes -->
                        <label class="document-type-card cursor-pointer">
                            <input type="radio" name="type_demande" value="releve_notes" class="hidden document-radio" required>
                            <div class="border-2 border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#800000] hover:shadow-lg">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-lg font-bold text-[#800000]">Relevé de Notes</h3>
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center radio-indicator">
                                        <div class="w-3 h-3 rounded-full bg-[#800000] hidden radio-dot"></div>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm">Document listant vos résultats détaillés</p>
                            </div>
                        </label>

                        <!-- Convention de Stage -->
                        <label class="document-type-card cursor-pointer">
                            <input type="radio" name="type_demande" value="convention_stage" class="hidden document-radio" required>
                            <div class="border-2 border-gray-300 rounded-lg p-6 transition-all duration-300 hover:border-[#800000] hover:shadow-lg">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-lg font-bold text-[#800000]">Convention de Stage</h3>
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center radio-indicator">
                                        <div class="w-3 h-3 rounded-full bg-[#800000] hidden radio-dot"></div>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm">Document légal pour encadrer votre stage</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Section 3: Informations sur l'Année (Relevé de Notes / Attestation de Réussite) -->
                <div id="annee-fields" class="hidden border-b border-gray-200 pb-6 animate-slide-up">
                    <h2 class="text-2xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-3">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        Informations sur l'Année Universitaire
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Année universitaire -->
                        <div class="md:col-span-2">
                            <label for="annee_universitaire" class="block text-gray-700 font-semibold mb-2">
                                Année Universitaire <span class="text-red-500">*</span>
                            </label>
                            <select id="annee_universitaire" name="annee_universitaire"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent">
                                <option value="">Sélectionnez l'année</option>
                                <option value="1">1ère année</option>
                                <option value="2">2ème année</option>
                                <option value="3">3ème année</option>
                                <option value="4">4ème année</option>
                                <option value="5">5ème année</option>
                            </select>
                        </div>

                        <!-- Semestre (optionnel pour relevé de notes) -->
                        <div id="semestre-field" class="md:col-span-2 hidden">
                            <label for="semestre" class="block text-gray-700 font-semibold mb-2">
                                Semestre
                            </label>
                            <select id="semestre" name="semestre"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent">
                                <option value="">Tous les semestres</option>
                                <option value="1">Semestre 1</option>
                                <option value="2">Semestre 2</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Informations sur l'Entreprise (Convention de Stage) -->
                <div id="convention-fields" class="hidden border-b border-gray-200 pb-6 animate-slide-up">
                    <h2 class="text-2xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-3">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        Informations sur l'Entreprise
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nom entreprise -->
                        <div class="md:col-span-2">
                            <label for="nom_entreprise" class="block text-gray-700 font-semibold mb-2">
                                Nom de l'Entreprise <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="nom_entreprise" name="nom_entreprise"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="Nom de l'entreprise">
                        </div>

                        <!-- Email entreprise -->
                        <div>
                            <label for="email_entreprise" class="block text-gray-700 font-semibold mb-2">
                                Email de l'Entreprise <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email_entreprise" name="email_entreprise"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="contact@entreprise.com">
                        </div>

                        <!-- Téléphone entreprise -->
                        <div>
                            <label for="telephone_entreprise" class="block text-gray-700 font-semibold mb-2">
                                Téléphone de l'Entreprise <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" id="telephone_entreprise" name="telephone_entreprise"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="+212 5XX XXX XXX">
                        </div>

                        <!-- Représentant -->
                        <div>
                            <label for="representant_entreprise" class="block text-gray-700 font-semibold mb-2">
                                Représentant de l'Entreprise <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="representant_entreprise" name="representant_entreprise"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="Nom du représentant">
                        </div>

                        <!-- Ville -->
                        <div>
                            <label for="ville_entreprise" class="block text-gray-700 font-semibold mb-2">
                                Ville <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="ville_entreprise" name="ville_entreprise"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="Ville">
                        </div>

                        <!-- Adresse -->
                        <div class="md:col-span-2">
                            <label for="adresse_entreprise" class="block text-gray-700 font-semibold mb-2">
                                Adresse Complète <span class="text-red-500">*</span>
                            </label>
                            <textarea id="adresse_entreprise" name="adresse_entreprise" rows="2"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                      placeholder="Adresse complète de l'entreprise"></textarea>
                        </div>

                        <!-- Secteur -->
                        <div>
                            <label for="secteur" class="block text-gray-700 font-semibold mb-2">
                                Secteur d'Activité <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="secteur" name="secteur"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="Ex: Informatique, Finance...">
                        </div>

                        <!-- Date de stage -->
                        <div>
                            <label for="date_stage" class="block text-gray-700 font-semibold mb-2">
                                Date de Début du Stage <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="date_stage" name="date_stage"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent">
                        </div>

                        <!-- Email encadrant -->
                        <div>
                            <label for="email_encadrant" class="block text-gray-700 font-semibold mb-2">
                                Email de l'Encadrant
                            </label>
                            <input type="email" id="email_encadrant" name="email_encadrant"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="encadrant@entreprise.com">
                        </div>

                        <!-- Téléphone encadrant -->
                        <div>
                            <label for="tel_encadrant" class="block text-gray-700 font-semibold mb-2">
                                Téléphone de l'Encadrant
                            </label>
                            <input type="tel" id="tel_encadrant" name="tel_encadrant"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#800000] focus:border-transparent"
                                   placeholder="+212 6XX XXX XXX">
                        </div>
                    </div>
                </div>

                <!-- Bouton de Soumission -->
                <div class="text-center pt-6">
                    <button type="submit" id="submitBtn"
                            class="bg-[#800000] text-white px-10 py-4 rounded-lg font-bold text-lg hover:bg-[#600000] transition-all duration-300 shadow-lg transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 inline-block mr-2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        Soumettre la Demande
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('demandeForm');
    const conventionFields = document.getElementById('convention-fields');
    const anneeFields = document.getElementById('annee-fields');
    const semestreField = document.getElementById('semestre-field');
    const documentRadios = document.querySelectorAll('.document-radio');
    const submitBtn = document.getElementById('submitBtn');
    const anneeSelect = document.getElementById('annee_universitaire');
    const semestreSelect = document.getElementById('semestre');

    // Gestion de la sélection du type de document
    documentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Retirer la classe active de toutes les cartes
            document.querySelectorAll('.document-type-card').forEach(card => {
                const container = card.querySelector('div');
                const indicator = card.querySelector('.radio-dot');
                container.classList.remove('border-[#800000]', 'bg-[#800000]/5');
                indicator.classList.add('hidden');
            });

            // Ajouter la classe active à la carte sélectionnée
            const selectedCard = this.closest('.document-type-card');
            const container = selectedCard.querySelector('div');
            const indicator = selectedCard.querySelector('.radio-dot');
            container.classList.add('border-[#800000]', 'bg-[#800000]/5');
            indicator.classList.remove('hidden');

            // Masquer tous les champs conditionnels d'abord
            conventionFields.classList.add('hidden');
            anneeFields.classList.add('hidden');
            semestreField.classList.add('hidden');

            // Retirer les attributs required
            conventionFields.querySelectorAll('input, select, textarea').forEach(input => {
                input.removeAttribute('required');
            });
            anneeSelect.removeAttribute('required');
            semestreSelect.removeAttribute('required');

            // Afficher les champs appropriés selon le type de demande
            if (this.value === 'convention_stage') {
                conventionFields.classList.remove('hidden');
                // Rendre les champs obligatoires
                document.getElementById('nom_entreprise').setAttribute('required', 'required');
                document.getElementById('email_entreprise').setAttribute('required', 'required');
                document.getElementById('telephone_entreprise').setAttribute('required', 'required');
                document.getElementById('representant_entreprise').setAttribute('required', 'required');
                document.getElementById('ville_entreprise').setAttribute('required', 'required');
                document.getElementById('adresse_entreprise').setAttribute('required', 'required');
                document.getElementById('secteur').setAttribute('required', 'required');
                document.getElementById('date_stage').setAttribute('required', 'required');
            } else if (this.value === 'releve_notes') {
                anneeFields.classList.remove('hidden');
                semestreField.classList.remove('hidden');
                anneeSelect.setAttribute('required', 'required');
            } else if (this.value === 'attestation_reussite') {
                anneeFields.classList.remove('hidden');
                anneeSelect.setAttribute('required', 'required');
            }
        });
    });

    // Soumission du formulaire
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Désactiver le bouton
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="animate-spin h-6 w-6 inline-block mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Traitement en cours...';

        const formData = new FormData(form);

        try {
            const response = await fetch('?page=traiter_demande', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showMessage('success', result.message);
                form.reset();
                conventionFields.classList.add('hidden');
                anneeFields.classList.add('hidden');
                semestreField.classList.add('hidden');
                // Retirer les sélections des cartes
                document.querySelectorAll('.document-type-card').forEach(card => {
                    const container = card.querySelector('div');
                    const indicator = card.querySelector('.radio-dot');
                    container.classList.remove('border-[#800000]', 'bg-[#800000]/5');
                    indicator.classList.add('hidden');
                });
            } else {
                showMessage('error', result.message);
            }
        } catch (error) {
            showMessage('error', 'Une erreur est survenue. Veuillez réessayer.');
        } finally {
            // Réactiver le bouton
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 inline-block mr-2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Soumettre la Demande';
        }
    });

    function showMessage(type, message) {
        const container = document.getElementById('message-container');
        const bgColor = type === 'success' ? 'bg-green-100 border-green-500 text-green-700' : 'bg-red-100 border-red-500 text-red-700';
        const icon = type === 'success' ? 
            '<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' :
            '<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';

        container.innerHTML = `
            <div class="${bgColor} border-l-4 p-4 rounded-lg shadow-lg animate-slide-up max-w-4xl mx-auto flex items-center">
                ${icon}
                <span class="font-semibold">${message}</span>
            </div>
        `;

        // Faire défiler vers le message
        container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        // Masquer le message après 5 secondes
        setTimeout(() => {
            container.innerHTML = '';
        }, 5000);
    }
});
</script>

<style>
.animate-fade-in {
    animation: fadeIn 0.8s ease-out;
}

.animate-slide-up {
    animation: slideUp 0.5s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.document-type-card:hover div {
    transform: translateY(-2px);
}
</style>