<!-- On inclut Tailwind via CDN pour être sûr d'avoir le style tout de suite -->
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8 font-sans">
    
    <!-- En-tête Admin -->
    <div class="max-w-7xl mx-auto mb-10 text-center animate-fade-in">
        <h1 class="text-4xl font-bold text-[#800000] mb-3">Gestion des Réclamations</h1>
        <div class="w-24 h-1 bg-[#CCB800] mx-auto rounded-full"></div>
        <p class="text-gray-600 mt-4">Suivi et traitement des signalements étudiants</p>
    </div>

    <!-- Container Principal -->
    <div class="max-w-7xl mx-auto">
        
        <!-- Messages Flash -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm flex items-center animate-slide-up">
                <i class="fas fa-check-circle mr-3 text-xl"></i>
                <span class="font-semibold"><?= $_SESSION['success']; unset($_SESSION['success']); ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm flex items-center animate-slide-up">
                <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                <span class="font-semibold"><?= $_SESSION['error']; unset($_SESSION['error']); ?></span>
            </div>
        <?php endif; ?>

        <!-- Carte du Tableau -->
        <div class="bg-white rounded-xl shadow-xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#800000] text-white uppercase text-sm leading-normal">
                            <th class="py-4 px-6 font-semibold">ID</th>
                            <th class="py-4 px-6 font-semibold">Étudiant</th>
                            <th class="py-4 px-6 font-semibold text-center">Type</th>
                            <th class="py-4 px-6 font-semibold text-center">Date</th>
                            <th class="py-4 px-6 font-semibold text-center">Statut</th>
                            <th class="py-4 px-6 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm font-light">
                        <?php if (empty($reclamations)): ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500 text-lg">
                                    <i class="far fa-folder-open mb-2 block text-3xl text-gray-300"></i>
                                    Aucune réclamation en attente.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reclamations as $rec): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition duration-200">
                                    <!-- ID -->
                                    <td class="py-4 px-6 font-bold text-[#800000]">
                                        #<?= $rec['id_reclamation'] ?>
                                    </td>
                                    
                                    <!-- Étudiant -->
                                    <td class="py-4 px-6">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-[#800000] font-bold mr-3">
                                                <?= strtoupper(substr($rec['nom_etudiant'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-800"><?= htmlspecialchars($rec['nom_etudiant']) ?></div>
                                                <div class="text-xs text-gray-500">Apogée: <?= $rec['num_apogee'] ?></div>
                                                <div class="text-xs text-gray-400">Demande #<?= $rec['id_demande'] ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Type (Retard/Refus) -->
                                    <td class="py-4 px-6 text-center">
                                        <?php if($rec['type_reclamation'] == 'Retard'): ?>
                                            <span class="bg-yellow-100 text-yellow-700 py-1 px-3 rounded-full text-xs font-bold inline-flex items-center">
                                                <i class="far fa-clock mr-1"></i> Retard
                                            </span>
                                        <?php else: ?>
                                            <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold inline-flex items-center">
                                                <i class="fas fa-ban mr-1"></i> Refus
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Date -->
                                    <td class="py-4 px-6 text-center">
                                        <?= date('d/m/Y', strtotime($rec['date'])) ?>
                                    </td>

                                    <!-- Statut -->
                                    <td class="py-4 px-6 text-center">
                                        <?php if($rec['statut'] == 'en_attente'): ?>
                                            <span class="relative inline-block px-3 py-1 font-semibold text-orange-900 leading-tight">
                                                <span aria-hidden class="absolute inset-0 bg-orange-200 opacity-50 rounded-full"></span>
                                                <span class="relative text-xs">En attente</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                                <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                                <span class="relative text-xs">Traitée</span>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Action -->
                                    <td class="py-4 px-6 text-right">
                                        <?php if($rec['statut'] == 'en_attente'): ?>
                                            <button onclick="openModal('<?= $rec['id_reclamation'] ?>', '<?= addslashes($rec['nom_etudiant']) ?>', `<?= addslashes($rec['text_reclamation']) ?>`)"
                                                    class="transform hover:scale-105 transition duration-300 bg-[#800000] text-white py-2 px-4 rounded-lg shadow-md hover:bg-[#600000] text-xs font-bold flex items-center justify-end ml-auto">
                                                <i class="fas fa-paper-plane mr-2"></i> Répondre
                                            </button>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs italic"><i class="fas fa-check"></i> Clôturée</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE RÉPONSE (Design Custom Tailwind) -->
<div id="reponseModal" class="fixed inset-0 bg-black bg-opacity-50 hidden overflow-y-auto h-full w-full z-50 transition-opacity duration-300 backdrop-blur-sm">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-2xl rounded-xl bg-white animate-scale-in">
        
        <!-- Header Modal -->
        <div class="flex justify-between items-center border-b pb-4 mb-4">
            <h3 class="text-xl font-bold text-[#800000] flex items-center">
                <i class="fas fa-envelope-open-text mr-3"></i>
                Répondre à <span id="modalStudentName" class="ml-2 text-black"></span>
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-red-600 transition duration-150">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form action="index.php?action=traiter_reclamation_admin" method="POST">
            <input type="hidden" name="id_reclamation" id="modalIdReclamation">
            
            <!-- Message Étudiant -->
            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <label class="block text-gray-500 text-xs font-bold mb-2 uppercase tracking-wide">Message de l'étudiant</label>
                <p id="modalMessageEtudiant" class="text-gray-800 italic text-sm leading-relaxed"></p>
            </div>

            <!-- Champ Réponse -->
            <div class="mb-6">
                <label class="block text-[#800000] text-sm font-bold mb-2" for="reponse_admin">
                    Votre Réponse Officielle
                </label>
                <textarea class="shadow appearance-none border rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-[#800000] focus:border-transparent transition duration-300" 
                          id="reponse_admin" name="reponse_admin" rows="6" required
                          placeholder="Bonjour, après vérification de votre dossier..."></textarea>
            </div>

            <!-- Footer Modal -->
            <div class="flex justify-end pt-4 border-t">
                <button type="button" onclick="closeModal()" 
                        class="bg-white border border-gray-300 text-gray-700 font-bold py-2 px-6 rounded-lg mr-3 hover:bg-gray-100 transition duration-300">
                    Annuler
                </button>
                <button type="submit" 
                        class="bg-[#CCB800] hover:bg-[#b3a100] text-white font-bold py-2 px-8 rounded-lg shadow-lg transform hover:-translate-y-1 transition duration-300 flex items-center">
                    <i class="fas fa-paper-plane mr-2"></i> Envoyer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Animation et Logique Modal
    function openModal(id, name, message) {
        const modal = document.getElementById('reponseModal');
        document.getElementById('modalIdReclamation').value = id;
        document.getElementById('modalStudentName').textContent = name;
        document.getElementById('modalMessageEtudiant').textContent = message;
        
        modal.classList.remove('hidden');
        // Animation d'entrée
        modal.firstElementChild.classList.remove('opacity-0', 'scale-95');
        modal.firstElementChild.classList.add('opacity-100', 'scale-100');
    }

    function closeModal() {
        const modal = document.getElementById('reponseModal');
        modal.classList.add('hidden');
    }

    // Fermer si on clique en dehors
    window.onclick = function(event) {
        const modal = document.getElementById('reponseModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

<style>
    /* Animations CSS perso pour compléter Tailwind */
    .animate-fade-in { animation: fadeIn 0.8s ease-out; }
    .animate-slide-up { animation: slideUp 0.5s ease-out; }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-scale-in {
        animation: scaleIn 0.3s ease-out;
    }

    @keyframes scaleIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>