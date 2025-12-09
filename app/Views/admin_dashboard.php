<?php
// Vérifier si l'administrateur est connecté
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ?page=admin_login');
    exit;
}

// Récupérer les statistiques
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/app/Models/Administrateur.php';

$database = new Database();
$db = $database->getConnection();
$admin = new Administrateur($db);

$stats = $admin->getStatistiques();
$demandes_recentes = $admin->getDemandesRecentes(5);

// Fonction pour formater le type de demande
function formatTypeDocument($type) {
    $types = [
        'attestation_scolarite' => 'Attestation de Scolarité',
        'attestation_reussite' => 'Attestation de Réussite',
        'releve_notes' => 'Relevé de Notes',
        'convention_stage' => 'Convention de Stage'
    ];
    return $types[$type] ?? $type;
}

// Fonction pour formater le statut
function formatStatut($statut) {
    $statuts = [
        'en_attente' => ['label' => 'En Attente', 'class' => 'bg-yellow-100 text-yellow-800 border-yellow-300'],
        'validee' => ['label' => 'Validée', 'class' => 'bg-green-100 text-green-800 border-green-300'],
        'refusee' => ['label' => 'Refusée', 'class' => 'bg-red-100 text-red-800 border-red-300']
    ];
    return $statuts[$statut] ?? ['label' => $statut, 'class' => 'bg-gray-100 text-gray-800'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - <?php echo APP_NAME ?? 'UniversityTech'; ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #F5F5DC;
        }
        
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
        
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(128, 0, 0, 0.15);
        }

        /* Sidebar styles */
        .sidebar {
            transition: transform 0.3s ease-in-out;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-[#F5F5DC]">
    
    <!-- Header Admin -->
    <header class="bg-gradient-to-r from-[#800000] to-[#600000] text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <!-- Menu burger pour mobile -->
                <button id="sidebarToggle" class="md:hidden text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <div class="flex-1 md:flex-none">
                    <h1 class="text-xl md:text-2xl font-bold">Dashboard Administrateur</h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-right">
                        <div class="font-semibold"><?php echo htmlspecialchars($_SESSION['admin_nom']); ?></div>
                        <div class="text-xs opacity-90">Administrateur</div>
                    </div>
                    <a href="?page=logout" class="bg-white/20 hover:bg-white hover:text-[#800000] px-4 py-2 rounded-lg font-medium transition-all duration-300 border-2 border-white text-sm">
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar fixed md:static inset-y-0 left-0 z-40 w-64 bg-white shadow-lg md:shadow-none border-r-2 border-[#800000] h-screen md:h-auto">
            <div class="p-6">
                <div class="mb-8 text-center md:text-left">
                    <h2 class="text-2xl font-bold text-[#800000]">Menu</h2>
                    <div class="w-16 h-1 bg-[#CCB800] mt-2 mx-auto md:mx-0"></div>
                </div>
                
                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="?page=admin_dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-[#800000] text-white font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Tableau de Bord</span>
                    </a>
                    
                    <!-- Gérer les demandes -->
                    <a href="?page=admin_demandes" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-[#800000] hover:text-white transition-all duration-300 text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Gérer les Demandes</span>
                        <?php if ($stats['en_attente'] > 0): ?>
                            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                <?php echo $stats['en_attente']; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- Réclamations -->
                    <a href="?page=admin_reclamations" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-[#800000] hover:text-white transition-all duration-300 text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                        </svg>
                        <span>Réclamations</span>
                        <?php if (isset($stats['reclamations_attente']) && $stats['reclamations_attente'] > 0): ?>
                            <span class="ml-auto bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                <?php echo $stats['reclamations_attente']; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- Historique -->
                    <a href="?page=admin_historique" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-[#800000] hover:text-white transition-all duration-300 text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Historique</span>
                    </a>
                    
                    <div class="border-t border-gray-200 my-4"></div>
                    
                    <!-- Paramètres (optionnel) -->
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-[#800000] hover:text-white transition-all duration-300 text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Paramètres</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Overlay pour mobile -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"></div>

        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-8">
            
            <!-- Statistiques principales -->
            <section class="mb-12 animate-fade-in">
                <h2 class="text-2xl font-bold text-[#800000] mb-6">Vue d'ensemble</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <!-- Total Demandes -->
                    <div class="stat-card bg-white rounded-xl shadow-lg p-6 border-t-4 border-[#800000]">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#800000] to-[#600000] flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-4xl font-bold text-[#800000] mb-2"><?php echo $stats['total_demandes']; ?></div>
                        <div class="text-gray-600 font-semibold uppercase text-sm tracking-wide">Total Demandes</div>
                    </div>

                    <!-- En Attente -->
                    <div class="stat-card bg-white rounded-xl shadow-lg p-6 border-t-4 border-yellow-500">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-4xl font-bold text-yellow-600 mb-2"><?php echo $stats['en_attente']; ?></div>
                        <div class="text-gray-600 font-semibold uppercase text-sm tracking-wide">En Attente</div>
                    </div>

                    <!-- Validées -->
                    <div class="stat-card bg-white rounded-xl shadow-lg p-6 border-t-4 border-green-500">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-4xl font-bold text-green-600 mb-2"><?php echo $stats['validees']; ?></div>
                        <div class="text-gray-600 font-semibold uppercase text-sm tracking-wide">Validées</div>
                    </div>

                    <!-- Refusées -->
                    <div class="stat-card bg-white rounded-xl shadow-lg p-6 border-t-4 border-red-500">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-4xl font-bold text-red-600 mb-2"><?php echo $stats['refusees']; ?></div>
                        <div class="text-gray-600 font-semibold uppercase text-sm tracking-wide">Refusées</div>
                    </div>
                </div>
            </section>

            <!-- Statistiques détaillées -->
            <section class="mb-12 animate-slide-up">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    
                    <!-- Demandes par Type -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-2 border-[#800000]">
                        <h2 class="text-xl font-bold text-[#800000] mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Demandes par Type
                        </h2>
                        <?php if (!empty($stats['par_type'])): ?>
                            <div class="space-y-4">
                                <?php foreach ($stats['par_type'] as $type): ?>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                        <span class="text-gray-700 font-medium"><?php echo formatTypeDocument($type['type_demande']); ?></span>
                                        <span class="text-2xl font-bold text-[#800000]"><?php echo $type['total']; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-center text-gray-500 py-8">Aucune donnée disponible</p>
                        <?php endif; ?>
                    </div>

                    <!-- Activité Récente -->
                    <div class="bg-white rounded-xl shadow-lg p-6 border-2 border-[#800000]">
                        <h2 class="text-xl font-bold text-[#800000] mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            Activité Récente
                        </h2>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <span class="text-gray-700 font-medium">Demandes cette semaine</span>
                                <span class="text-2xl font-bold text-[#800000]"><?php echo $stats['recentes']; ?></span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <span class="text-gray-700 font-medium">Taux de validation</span>
                                <span class="text-2xl font-bold text-green-600">
                                    <?php 
                                    $total = $stats['total_demandes'];
                                    $taux = $total > 0 ? round(($stats['validees'] / $total) * 100) : 0;
                                    echo $taux . '%';
                                    ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <span class="text-gray-700 font-medium">Taux de refus</span>
                                <span class="text-2xl font-bold text-red-600">
                                    <?php 
                                    $taux_refus = $total > 0 ? round(($stats['refusees'] / $total) * 100) : 0;
                                    echo $taux_refus . '%';
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Demandes Récentes -->
            <section class="mb-12 animate-slide-up">
                <div class="bg-white rounded-xl shadow-lg p-6 border-2 border-[#800000]">
                    <h2 class="text-xl font-bold text-[#800000] mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Demandes Récentes
                    </h2>
                    
                    <?php if (!empty($demandes_recentes)): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 border-b-2 border-[#800000]">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">N° Demande</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Étudiant</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">N° Apogée</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Type</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Date</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Statut</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <?php foreach ($demandes_recentes as $demande): 
                                        $statut = formatStatut($demande['statut']);
                                    ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <span class="font-bold text-[#800000]">#<?php echo $demande['id_demande']; ?></span>
                                            </td>
                                            <td class="px-4 py-4"><?php echo htmlspecialchars($demande['nom_etudiant']); ?></td>
                                            <td class="px-4 py-4"><?php echo htmlspecialchars($demande['num_apogee']); ?></td>
                                            <td class="px-4 py-4 text-sm"><?php echo formatTypeDocument($demande['type_demande']); ?></td>
                                            <td class="px-4 py-4 text-sm"><?php echo date('d/m/Y', strtotime($demande['date'])); ?></td>
                                            <td class="px-4 py-4">
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold border <?php echo $statut['class']; ?>">
                                                    <?php echo $statut['label']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-gray-500 py-8">Aucune demande récente</p>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Gestion du menu mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        sidebarToggle?.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('hidden');
        });

        sidebarOverlay?.addEventListener('click', () => {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.add('hidden');
        });
    </script>
</body>
</html>