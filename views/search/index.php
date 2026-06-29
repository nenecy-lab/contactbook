<?php
// views/search/index.php

$pageTitle = "Recherche avancée";

$search = $search ?? '';
$search_type = $search_type ?? 'tout';
$date_filter = $date_filter ?? '';
$favori_filter = $favori_filter ?? '';
$results = $results ?? [];
$total_results = $total_results ?? 0;
$settings = $settings ?? ['theme' => 'light'];

// Fonction pour obtenir les initiales
function getInitialsFromNames($prenom, $nom) {
    $initials = '';
    if (!empty($prenom)) {
        $initials .= mb_strtoupper(mb_substr(trim($prenom), 0, 1, 'UTF-8'));
    }
    if (!empty($nom)) {
        $initials .= mb_strtoupper(mb_substr(trim($nom), 0, 1, 'UTF-8'));
    }
    return $initials ?: '??';
}
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
            <i class="fas fa-search text-indigo-600 mr-2"></i>
            Recherche avancée
        </h1>
        <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
            Trouvez rapidement vos contacts
        </p>
    </div>

    <!-- Formulaire de recherche -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-8 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <form method="GET" action="index.php" class="space-y-4">
            <input type="hidden" name="page" value="search">
            
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" 
                           placeholder="Rechercher un contact..." 
                           class="w-full px-4 py-3 rounded-xl border focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'bg-gray-700 text-white border-gray-600 placeholder-gray-400' : 'border-gray-200 bg-white' ?>" 
                           autofocus>
                </div>
                <button type="submit" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition">
                    <i class="fas fa-search mr-2"></i> Rechercher
                </button>
            </div>

            <!-- Filtres avancés -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-4">
                <select name="type" class="px-4 py-2 rounded-lg border <?= $settings['theme'] === 'dark' ? 'bg-gray-700 text-white border-gray-600' : 'border-gray-200 bg-white' ?>">
                    <option value="tout" <?= $search_type === 'tout' ? 'selected' : '' ?>>Tous les champs</option>
                    <option value="prenom" <?= $search_type === 'prenom' ? 'selected' : '' ?>>Prénom seulement</option>
                    <option value="nom" <?= $search_type === 'nom' ? 'selected' : '' ?>>Nom seulement</option>
                    <option value="email" <?= $search_type === 'email' ? 'selected' : '' ?>>Email seulement</option>
                    <option value="telephone" <?= $search_type === 'telephone' ? 'selected' : '' ?>>Téléphone seulement</option>
                </select>

                <select name="date" class="px-4 py-2 rounded-lg border <?= $settings['theme'] === 'dark' ? 'bg-gray-700 text-white border-gray-600' : 'border-gray-200 bg-white' ?>">
                    <option value="">Toutes les dates</option>
                    <option value="today" <?= $date_filter === 'today' ? 'selected' : '' ?>>Aujourd'hui</option>
                    <option value="week" <?= $date_filter === 'week' ? 'selected' : '' ?>>Cette semaine</option>
                    <option value="month" <?= $date_filter === 'month' ? 'selected' : '' ?>>Ce mois</option>
                </select>

                <select name="favori" class="px-4 py-2 rounded-lg border <?= $settings['theme'] === 'dark' ? 'bg-gray-700 text-white border-gray-600' : 'border-gray-200 bg-white' ?>">
                    <option value="">Tous</option>
                    <option value="oui" <?= $favori_filter === 'oui' ? 'selected' : '' ?>>Favoris uniquement</option>
                    <option value="non" <?= $favori_filter === 'non' ? 'selected' : '' ?>>Non favoris</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">Filtrer</button>
                    <a href="index.php?page=search" class="px-4 py-2 <?= $settings['theme'] === 'dark' ? 'bg-gray-700 text-white hover:bg-gray-600' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?> rounded-lg transition">Réinitialiser</a>
                </div>
            </div>
        </form>

        <!-- Filtres actifs -->
        <?php if (!empty($search) || !empty($date_filter) || !empty($favori_filter) || $search_type !== 'tout'): ?>
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="text-sm text-gray-500">Filtres actifs :</span>
            
            <?php if (!empty($search)): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-indigo-100 text-indigo-700">
                <i class="fas fa-search mr-1"></i> "<?= htmlspecialchars($search) ?>"
                <a href="?page=search&<?= http_build_query(array_merge($_GET, ['q' => ''])) ?>" class="ml-2 hover:text-red-500"><i class="fas fa-times"></i></a>
            </span>
            <?php endif; ?>
            
            <?php if (!empty($date_filter)): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                <i class="fas fa-calendar mr-1"></i> <?= $date_filter === 'today' ? 'Aujourd\'hui' : ($date_filter === 'week' ? 'Cette semaine' : 'Ce mois') ?>
                <a href="?page=search&<?= http_build_query(array_merge($_GET, ['date' => ''])) ?>" class="ml-2 hover:text-red-500"><i class="fas fa-times"></i></a>
            </span>
            <?php endif; ?>
            
            <?php if (!empty($favori_filter)): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700">
                <i class="fas fa-star mr-1"></i> <?= $favori_filter === 'oui' ? 'Favoris' : 'Non favoris' ?>
                <a href="?page=search&<?= http_build_query(array_merge($_GET, ['favori' => ''])) ?>" class="ml-2 hover:text-red-500"><i class="fas fa-times"></i></a>
            </span>
            <?php endif; ?>
            
            <?php if ($search_type !== 'tout'): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-purple-100 text-purple-700">
                <i class="fas fa-filter mr-1"></i> <?= $search_type === 'prenom' ? 'Prénom' : ($search_type === 'nom' ? 'Nom' : ($search_type === 'email' ? 'Email' : 'Téléphone')) ?>
                <a href="?page=search&<?= http_build_query(array_merge($_GET, ['type' => 'tout'])) ?>" class="ml-2 hover:text-red-500"><i class="fas fa-times"></i></a>
            </span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Résultats -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="p-6 border-b <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-200' ?> flex justify-between items-center">
            <h2 class="text-lg font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                <i class="fas fa-list text-indigo-600 mr-2"></i>
                Résultats de recherche
            </h2>
            <span class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-full text-sm">
                <?= $total_results ?> résultat<?= $total_results > 1 ? 's' : '' ?>
            </span>
        </div>

        <?php if (empty($results)): ?>
            <div class="text-center py-12">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-2">
                    Aucun résultat trouvé
                </h3>
                <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
                    Essayez avec d'autres termes de recherche
                </p>
            </div>
        <?php else: ?>
            <div class="divide-y <?= $settings['theme'] === 'dark' ? 'divide-gray-700' : 'divide-gray-200' ?>">
                <?php foreach ($results as $contact): ?>
                <div class="result-item p-4 hover:bg-gray-50 <?= $settings['theme'] === 'dark' ? 'hover:bg-gray-700' : 'hover:bg-gray-50' ?> transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <!-- Photo du contact -->
                            <div class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden bg-gray-100">
                                <?php if (!empty($contact['photo']) && file_exists('uploads/contact_photos/' . $contact['photo'])): ?>
                                    <img src="uploads/contact_photos/<?= htmlspecialchars($contact['photo']) ?>" 
                                         alt="<?= htmlspecialchars($contact['prenom'] . ' ' . $contact['nom']) ?>"
                                         class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full <?= $contact['favori'] ? 'bg-yellow-100' : 'bg-indigo-100' ?> rounded-full flex items-center justify-center">
                                        <span class="<?= $contact['favori'] ? 'text-yellow-600' : 'text-indigo-600' ?> font-semibold text-sm">
                                            <?= htmlspecialchars(getInitialsFromNames($contact['prenom'] ?? '', $contact['nom'])) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h3 class="font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                                    <?= htmlspecialchars(($contact['prenom'] ?? '') . ' ' . $contact['nom']) ?>
                                    <?php if ($contact['favori']): ?>
                                        <i class="fas fa-star text-yellow-400 ml-2 text-sm"></i>
                                    <?php endif; ?>
                                </h3>
                                <div class="flex flex-wrap gap-3 mt-1">
                                    <?php if (!empty($contact['phone_portable'])): ?>
                                    <span class="text-sm <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
                                        <i class="fas fa-mobile-alt mr-1 text-purple-500"></i>
                                        <?= htmlspecialchars($contact['phone_portable']) ?>
                                    </span>
                                    <?php endif; ?>
                                    <?php if (!empty($contact['email'])): ?>
                                    <span class="text-sm <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
                                        <i class="fas fa-envelope mr-1 text-red-500"></i>
                                        <?= htmlspecialchars($contact['email']) ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="index.php?page=contacts&edit=<?= $contact['id'] ?>" class="p-2 text-gray-400 hover:text-indigo-600 transition" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="index.php?page=contacts&delete=<?= $contact['id'] ?>&from=search" 
                               onclick="return confirm('Supprimer ce contact ?')" 
                               class="p-2 text-gray-400 hover:text-red-600 transition" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    
</div>

<style>
.result-item {
    transition: all 0.2s ease;
}
.result-item:hover {
    transform: translateX(5px);
}
</style>