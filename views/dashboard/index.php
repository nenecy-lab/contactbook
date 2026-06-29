<?php
// views/dashboard/index.php

$pageTitle = "Tableau de bord";

// Récupération des données passées par le contrôleur
$stats = $stats ?? ['total_contacts' => 0, 'total_favoris' => 0, 'mois_contacts' => 0, 'augmentation' => 0];
$recents = $recents ?? [];
$favoris_recents = $favoris_recents ?? [];
$dates = $dates ?? ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$counts = $counts ?? [0, 0, 0, 0, 0, 0, 0];
$settings = $settings ?? ['theme' => 'light'];
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
            <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
            Tableau de bord
        </h1>
        <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
            Bienvenue <?= htmlspecialchars($_SESSION['user_prenom'] ?? $_SESSION['user_nom'] ?? 'Utilisateur') ?>, voici un aperçu de votre activité
        </p>
    </div>

    <!-- Cartes de statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="dashboard-card bg-white rounded-2xl shadow-sm p-6 hover:shadow-lg transition-all <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <div class="flex justify-between items-start">
                <div>
                    <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?> text-sm">Total contacts</p>
                    <p class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>"><?= number_format($stats['total_contacts']) ?></p>
                    <p class="text-sm text-green-500 mt-2"><i class="fas fa-arrow-up mr-1"></i>+<?= $stats['augmentation'] ?>%</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-address-book text-2xl text-indigo-600"></i>
                </div>
            </div>
        </div>

        <div class="dashboard-card bg-white rounded-2xl shadow-sm p-6 hover:shadow-lg transition-all <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <div class="flex justify-between items-start">
                <div>
                    <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?> text-sm">Favoris</p>
                    <p class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>"><?= $stats['total_favoris'] ?></p>
                    <p class="text-sm text-yellow-500 mt-2">
                        <?= $stats['total_contacts'] > 0 ? round(($stats['total_favoris'] / $stats['total_contacts']) * 100) : 0 ?>% du total
                    </p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-star text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="dashboard-card bg-white rounded-2xl shadow-sm p-6 hover:shadow-lg transition-all <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <div class="flex justify-between items-start">
                <div>
                    <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?> text-sm">Ajoutés ce mois</p>
                    <p class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>"><?= $stats['mois_contacts'] ?></p>
                    <p class="text-sm text-blue-500 mt-2"><i class="fas fa-calendar mr-1"></i>Nouveaux</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-plus text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="dashboard-card bg-white rounded-2xl shadow-sm p-6 hover:shadow-lg transition-all <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <div class="flex justify-between items-start">
                <div>
                    <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?> text-sm">Taux de favoris</p>
                    <p class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                        <?= $stats['total_contacts'] > 0 ? round(($stats['total_favoris'] / $stats['total_contacts']) * 100) : 0 ?>%
                    </p>
                    <p class="text-sm text-purple-500 mt-2"><i class="fas fa-chart-line mr-1"></i>Popularité</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-pie text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique et favoris -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 dashboard-card bg-white rounded-2xl shadow-sm p-6 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <h2 class="text-lg font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-4">
                <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
                Activité des 7 derniers jours
            </h2>
            <canvas id="activityChart" height="250"></canvas>
        </div>

        <div class="dashboard-card bg-white rounded-2xl shadow-sm p-6 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <h2 class="text-lg font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-4">
                <i class="fas fa-star text-yellow-500 mr-2"></i>
                Favoris récents
            </h2>
            <?php if (empty($favoris_recents)): ?>
                <div class="text-center py-8">
                    <i class="fas fa-star text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Aucun favori pour le moment</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($favoris_recents as $favori): ?>
                    <div class="flex items-center justify-between p-3 rounded-xl border <?= $settings['theme'] === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-100 hover:bg-gray-50' ?> transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                                <span class="text-yellow-600 font-semibold text-sm">
                                    <?= htmlspecialchars(getInitials($favori['prenom'], $favori['nom'])) ?>
                                </span>
                            </div>
                            <div>
                                <p class="text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                                    <?= htmlspecialchars($favori['prenom'] . ' ' . $favori['nom']) ?>
                                </p>
                                <p class="text-xs text-gray-500">
                                    <?= htmlspecialchars($favori['phone_portable'] ?? $favori['telephone_domicile'] ?? 'Pas de téléphone') ?>
                                </p>
                            </div>
                        </div>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <?php endforeach; ?>
                    <div class="mt-4 text-center">
                        <a href="index.php?page=contacts" class="text-sm text-indigo-600 hover:text-indigo-800">Voir tous les favoris →</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Derniers contacts -->
    <div class="dashboard-card bg-white rounded-2xl shadow-sm overflow-hidden <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="p-6 border-b <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-200' ?> flex justify-between items-center">
            <h2 class="text-lg font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                <i class="fas fa-clock text-indigo-600 mr-2"></i>
                Derniers contacts ajoutés
            </h2>
            <a href="index.php?page=contacts" class="text-indigo-600 hover:text-indigo-700 text-sm">Voir tous →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="<?= $settings['theme'] === 'dark' ? 'bg-gray-700' : 'bg-gray-50' ?>">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-500' ?> uppercase">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-500' ?> uppercase">Téléphone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-500' ?> uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y <?= $settings['theme'] === 'dark' ? 'divide-gray-700' : 'divide-gray-200' ?>">
                    <?php if (empty($recents)): ?>
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Aucun contact</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($recents as $contact): ?>
                        <tr class="hover:bg-gray-50 <?= $settings['theme'] === 'dark' ? 'hover:bg-gray-700' : 'hover:bg-gray-50' ?> transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 <?= $contact['favori'] ? 'bg-yellow-100' : 'bg-indigo-100' ?> rounded-full flex items-center justify-center mr-3">
                                        <span class="<?= $contact['favori'] ? 'text-yellow-600' : 'text-indigo-600' ?> font-semibold text-sm">
                                            <?= htmlspecialchars(getInitials($contact['prenom'], $contact['nom'])) ?>
                                        </span>
                                    </div>
                                    <span class="text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-900' ?>">
                                        <?= htmlspecialchars($contact['prenom'] . ' ' . $contact['nom']) ?>
                                    </span>
                                    <?php if ($contact['favori']): ?>
                                        <i class="fas fa-star text-yellow-400 text-xs ml-2"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?= htmlspecialchars($contact['phone_portable'] ?? $contact['telephone_domicile'] ?? '-') ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?= date('d/m/Y', strtotime($contact['created_at'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique d'activité
    const ctx = document.getElementById('activityChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($dates) ?>,
            datasets: [{
                label: 'Contacts ajoutés',
                data: <?= json_encode($counts) ?>,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<style>
.dashboard-card {
    transition: all 0.3s ease;
    animation: fadeInUp 0.5s ease forwards;
    opacity: 0;
}
.dashboard-card:nth-child(1) { animation-delay: 0.1s; }
.dashboard-card:nth-child(2) { animation-delay: 0.2s; }
.dashboard-card:nth-child(3) { animation-delay: 0.3s; }
.dashboard-card:nth-child(4) { animation-delay: 0.4s; }

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>