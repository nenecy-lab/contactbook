<?php
// views/contacts/index.php

// Déclaration des variables pour éviter les erreurs IDE
$contacts = $contacts ?? [];
$total_contacts = $total_contacts ?? 0;
$total_favoris = $total_favoris ?? 0;
$total_pages = $total_pages ?? 1;
$current_page = $current_page ?? 1;
$sort = $sort ?? 'nom';
$order = $order ?? 'ASC';
$next_order = $next_order ?? 'DESC';
$is_filtered_view = $is_filtered_view ?? false;
$from_page = $from_page ?? '';
$open_edit_modal = $open_edit_modal ?? false;
$edit_contact_data = $edit_contact_data ?? null;
$pending_count = $pending_count ?? 0;
$flash_message = $flash_message ?? null;
$settings = $settings ?? ['theme' => 'light'];

$pageTitle = "Mes contacts";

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

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <?php if ($flash_message): ?>
    <div class="mb-4 p-4 rounded-lg <?= $flash_message['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
        <i class="fas fa-<?= $flash_message['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> mr-2"></i>
        <?= htmlspecialchars($flash_message['text']) ?>
    </div>
    <?php endif; ?>

    <?php if ($is_filtered_view && $from_page === 'search'): ?>
    <div class="filter-banner mb-6 p-4 bg-indigo-50 rounded-xl flex justify-between items-center">
        <div>
            <i class="fas fa-search text-indigo-600 mr-2"></i>
            <strong>Affichage d'un contact spécifique :</strong>
            <?php if (!empty($contacts)): ?>
                <?= htmlspecialchars($contacts[0]['prenom'] . ' ' . $contacts[0]['nom']) ?>
            <?php endif; ?>
        </div>
        <a href="index.php?page=contacts" class="text-indigo-700 hover:text-indigo-900 text-sm font-medium">
            <i class="fas fa-times mr-1"></i> Voir tous les contacts
        </a>
    </div>
    <?php endif; ?>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Colonne de gauche - Liste des contacts -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                        <i class="fas fa-address-book text-indigo-600 mr-2"></i>
                        Mes contacts
                    </h1>
                    <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?> mt-1">
                        <?= $total_contacts ?> contact<?= $total_contacts > 1 ? 's' : '' ?> au total
                    </p>
                </div>
                <div class="flex gap-2">
                    <button onclick="openAddModal()" class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition flex items-center space-x-2">
                        <i class="fas fa-plus-circle"></i>
                        <span class="hidden sm:inline">Ajouter</span>
                    </button>
                    <?php if (!$is_filtered_view): ?>
                    <a href="index.php?page=contacts&action=export" 
                       class="bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition flex items-center space-x-2">
                        <i class="fas fa-file-csv"></i>
                        <span class="hidden md:inline">Exporter CSV</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (empty($contacts)): ?>
                <div class="bg-white rounded-2xl shadow-sm p-12 text-center <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
                    <i class="fas fa-address-book text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-2">
                        <?= $is_filtered_view ? 'Contact non trouvé' : 'Aucun contact pour le moment' ?>
                    </h3>
                    <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?> mb-6">
                        <?= $is_filtered_view ? 'Le contact que vous recherchez n\'existe pas ou a été supprimé.' : 'Commencez par ajouter votre premier contact' ?>
                    </p>
                    <?php if ($is_filtered_view): ?>
                        <a href="index.php?page=contacts" class="gradient-bg text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                            <i class="fas fa-arrow-left mr-2"></i> Voir tous mes contacts
                        </a>
                    <?php else: ?>
                        <button onclick="openAddModal()" class="gradient-bg text-white px-6 py-2 rounded-lg hover:shadow-lg transition">Ajouter un contact</button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="<?= $settings['theme'] === 'dark' ? 'bg-gray-700' : 'bg-gray-50' ?>">
                                <tr>
                                    <th class="px-6 py-4 text-left">
                                        <?php if (!$is_filtered_view): ?>
                                        <a href="index.php?page=contacts&sort=nom&order=<?= $sort === 'nom' ? $next_order : 'ASC' ?>&page=<?= $current_page ?>" class="flex items-center space-x-1 text-xs font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-500' ?> uppercase tracking-wider hover:text-indigo-600">
                                            <span>Contact</span>
                                            <?php if ($sort === 'nom'): ?><i class="fas fa-chevron-<?= $order === 'ASC' ? 'up' : 'down' ?> text-indigo-600 text-xs"></i><?php endif; ?>
                                        </a>
                                        <?php else: ?>
                                        <span class="flex items-center space-x-1 text-xs font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-500' ?> uppercase tracking-wider">Contact</span>
                                        <?php endif; ?>
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-500' ?> uppercase tracking-wider">Favori</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y <?= $settings['theme'] === 'dark' ? 'divide-gray-700' : 'divide-gray-200' ?>">
                                <?php foreach ($contacts as $contact): ?>
                                <tr class="contact-row cursor-pointer transition-all duration-200 hover:bg-gray-50 <?= $settings['theme'] === 'dark' ? 'hover:bg-gray-700' : 'hover:bg-gray-50' ?>" data-contact-id="<?= $contact['id'] ?>" onclick="loadContactDetails(<?= $contact['id'] ?>, this)">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center mr-3 overflow-hidden bg-gray-100">
                                                <?php if (!empty($contact['photo']) && file_exists('uploads/contact_photos/' . $contact['photo'])): ?>
                                                    <img src="uploads/contact_photos/<?= htmlspecialchars($contact['photo']) ?>" 
                                                         alt="<?= htmlspecialchars($contact['prenom'] . ' ' . $contact['nom']) ?>"
                                                         class="w-full h-full object-cover">
                                                <?php else: ?>
                                                    <div class="w-full h-full <?= $contact['favori'] ? 'bg-yellow-100' : 'bg-indigo-100' ?> rounded-full flex items-center justify-center">
                                                        <span class="<?= $contact['favori'] ? 'text-yellow-600' : 'text-indigo-600' ?> font-semibold text-sm">
                                                            <?= htmlspecialchars(getInitialsFromNames($contact['prenom'], $contact['nom'])) ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="font-medium <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-900' ?>">
                                                    <?= htmlspecialchars($contact['prenom'] . ' ' . $contact['nom']) ?>
                                                </div>
                                                <?php if (!empty($contact['phone_portable'])): ?>
                                                    <div class="text-xs <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
                                                        <i class="fas fa-mobile-alt text-purple-500 mr-1"></i>
                                                        <?= htmlspecialchars($contact['phone_portable']) ?>
                                                    </div>
                                                <?php elseif (!empty($contact['email'])): ?>
                                                    <div class="text-xs <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
                                                        <i class="fas fa-envelope text-red-400 mr-1"></i>
                                                        <?= htmlspecialchars(substr($contact['email'], 0, 25)) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button onclick="event.stopPropagation(); toggleFavori(<?= $contact['id'] ?>)" 
                                                class="favorite-star <?= $contact['favori'] ? 'text-yellow-400' : 'text-gray-300 hover:text-yellow-400' ?> transition text-xl">
                                            <i class="fas fa-star"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!$is_filtered_view && $total_pages > 1): ?>
                    <div class="p-4 border-t <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-200' ?>">
                        <div class="flex justify-center space-x-2">
                            <?php if ($current_page > 1): ?>
                            <a href="index.php?page=contacts&page=<?= $current_page - 1 ?>&sort=<?= $sort ?>&order=<?= $order ?>" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == $current_page): ?>
                                <span class="px-4 py-2 bg-indigo-600 text-white rounded-lg"><?= $i ?></span>
                                <?php elseif ($i <= 3 || $i > $total_pages - 2 || ($i >= $current_page - 1 && $i <= $current_page + 1)): ?>
                                <a href="index.php?page=contacts&page=<?= $i ?>&sort=<?= $sort ?>&order=<?= $order ?>" class="px-4 py-2 <?= $settings['theme'] === 'dark' ? 'bg-gray-700 text-gray-300 hover:bg-indigo-600' : 'bg-gray-200 text-gray-700 hover:bg-indigo-600 hover:text-white' ?> rounded-lg transition">
                                    <?= $i ?>
                                </a>
                                <?php elseif ($i == 4 && $current_page > 3): ?>
                                <span class="px-4 py-2 <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">...</span>
                                <?php elseif ($i == $total_pages - 1 && $current_page < $total_pages - 2): ?>
                                <span class="px-4 py-2 <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">...</span>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($current_page < $total_pages): ?>
                            <a href="index.php?page=contacts&page=<?= $current_page + 1 ?>&sort=<?= $sort ?>&order=<?= $order ?>" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Colonne de droite - Panneau latéral des détails -->
        <div class="lg:w-96 flex-shrink-0" id="sidePanelContainer">
            <div class="side-panel bg-white rounded-2xl shadow-sm p-6 sticky top-20 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>" id="sidePanel">
                <div id="panelContent">
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-address-book text-4xl text-gray-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-2">
                            Aucun contact sélectionné
                        </h3>
                        <p class="text-sm <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
                            Cliquez sur un contact pour voir ses informations détaillées
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Overlay pour mobile -->
<div id="sidePanelOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden" onclick="closeSidePanel()"></div>

<!-- Modal d'ajout/édition -->
<div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="p-6 border-b sticky top-0 bg-white <?= $settings['theme'] === 'dark' ? 'border-gray-700 bg-gray-800' : 'border-gray-100 bg-white' ?> flex justify-between items-center">
            <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>" id="modalTitle">
                <i class="fas fa-plus-circle text-indigo-600 mr-2"></i>Nouveau contact
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="contactForm" class="p-6 space-y-4">
            <input type="hidden" id="contactId" name="id">
            <input type="hidden" id="action" name="action" value="add">

            <!-- Photo de profil du contact -->
            <div class="bg-gray-50 p-4 rounded-lg <?= $settings['theme'] === 'dark' ? 'bg-gray-700' : 'bg-gray-50' ?>">
                <h4 class="font-semibold <?= $settings['theme'] === 'dark' ? 'text-gray-200' : 'text-gray-700' ?> mb-3 flex items-center">
                    <i class="fas fa-camera text-indigo-600 mr-2"></i>
                    Photo de profil
                </h4>
                <div class="flex items-center space-x-4">
                    <div id="contactPhotoPreview" class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden <?= $settings['theme'] === 'dark' ? 'bg-gray-600' : 'bg-gray-200' ?>">
                        <i class="fas fa-user text-3xl text-gray-400"></i>
                    </div>
                    <div class="flex-1">
                        <input type="file" id="contactPhotoInput" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" style="display: none;">
                        <button type="button" onclick="document.getElementById('contactPhotoInput').click()" 
                                class="w-full mb-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                            <i class="fas fa-upload mr-2"></i>Choisir une photo
                        </button>
                        <button type="button" id="deleteContactPhotoBtn" onclick="deleteContactPhoto()" 
                                class="w-full bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200 transition hidden">
                            <i class="fas fa-trash mr-2"></i>Supprimer la photo
                        </button>
                        <p class="text-xs text-gray-500 mt-2">
                            Formats acceptés : JPG, PNG, GIF, WEBP. Max 2MB.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg <?= $settings['theme'] === 'dark' ? 'bg-gray-700' : 'bg-gray-50' ?>">
                <h4 class="font-semibold <?= $settings['theme'] === 'dark' ? 'text-gray-200' : 'text-gray-700' ?> mb-3 flex items-center">
                    <i class="fas fa-user-circle text-indigo-600 mr-2"></i>
                    Informations personnelles
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                            Prénom <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="prenom" name="prenom" required 
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>"
                            placeholder="Jean">
                    </div>
                    <div>
                        <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                            Nom <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nom" name="nom" required 
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>"
                            placeholder="Dupont">
                    </div>
                </div>
                <div class="mt-3">
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                        <i class="fas fa-envelope mr-1"></i> Email
                    </label>
                    <input type="email" id="email" name="email" 
                        class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>"
                        placeholder="jean.dupont@email.com">
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg <?= $settings['theme'] === 'dark' ? 'bg-gray-700' : 'bg-gray-50' ?>">
                <h4 class="font-semibold <?= $settings['theme'] === 'dark' ? 'text-gray-200' : 'text-gray-700' ?> mb-3 flex items-center">
                    <i class="fas fa-phone text-indigo-600 mr-2"></i>
                    Numéros de téléphone
                </h4>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                            <i class="fas fa-home text-green-600 mr-1"></i> Domicile
                        </label>
                        <input type="tel" id="telephone_domicile" name="telephone_domicile" 
                            placeholder="01 23 45 67 89"
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                            <i class="fas fa-building text-blue-600 mr-1"></i> Bureau
                        </label>
                        <input type="tel" id="telephone_bureau" name="telephone_bureau" 
                            placeholder="01 98 76 54 32"
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                            <i class="fas fa-mobile-alt text-purple-600 mr-1"></i> Portable
                        </label>
                        <input type="tel" id="phone_portable" name="phone_portable" 
                            placeholder="06 12 34 56 78"
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>">
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg <?= $settings['theme'] === 'dark' ? 'bg-gray-700' : 'bg-gray-50' ?>">
                <h4 class="font-semibold <?= $settings['theme'] === 'dark' ? 'text-gray-200' : 'text-gray-700' ?> mb-3 flex items-center">
                    <i class="fas fa-map-marker-alt text-indigo-600 mr-2"></i>
                    Adresses
                </h4>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                            <i class="fas fa-home text-green-600 mr-1"></i> Adresse domicile
                        </label>
                        <textarea id="adresse_domicile" name="adresse_domicile" rows="3" 
                            placeholder="Numéro, rue, code postal, ville"
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition resize-none <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                            <i class="fas fa-building text-blue-600 mr-1"></i> Adresse bureau
                        </label>
                        <textarea id="adresse_bureau" name="adresse_bureau" rows="3" 
                            placeholder="Nom de l'entreprise, numéro, rue, code postal, ville"
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition resize-none <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="favori" name="favori" class="rounded border-gray-300 text-indigo-600 mr-2 w-5 h-5">
                <label for="favori" class="text-sm <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?>">Ajouter aux favoris</label>
            </div>
            
            <div class="flex space-x-3 pt-4">
                <button type="submit" class="flex-1 gradient-bg text-white py-3 rounded-xl font-semibold hover:shadow-lg transition">Enregistrer</button>
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal QR Code -->
<div id="qrModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="p-6 border-b <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-100' ?> flex justify-between items-center">
            <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                <i class="fas fa-qrcode text-indigo-600 mr-2"></i>Partager par QR code
            </h3>
            <button onclick="closeQRModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-6">
            <p class="text-center <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-600' ?> mb-4" id="qrContactName"></p>
            <div id="qrcode" class="flex justify-center mb-6"></div>
            <div class="bg-gray-50 rounded-xl p-4 mb-4 <?= $settings['theme'] === 'dark' ? 'bg-gray-700' : 'bg-gray-50' ?>">
                <h4 class="text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Informations du contact</h4>
                <div id="qrContactDetails" class="text-sm <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-600' ?> space-y-1"></div>
            </div>
            <div class="flex space-x-3">
                <button onclick="downloadQRCode()" class="flex-1 bg-indigo-600 text-white py-2 rounded-xl font-semibold hover:bg-indigo-700 transition">
                    <i class="fas fa-download mr-2"></i>Télécharger
                </button>
                <button onclick="printQRCode()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl font-semibold hover:bg-gray-300 transition">
                    <i class="fas fa-print mr-2"></i>Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation suppression -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 p-6 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-3xl text-red-600"></i>
            </div>
            <h3 class="text-xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-2">Confirmer la suppression</h3>
            <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-600' ?> mb-6">Êtes-vous sûr de vouloir supprimer ce contact ?</p>
            <div class="flex space-x-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">Annuler</button>
                <button id="confirmDeleteBtn" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Supprimer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de partage -->
<div id="shareModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="p-6 border-b <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-100' ?> flex justify-between items-center">
            <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                <i class="fas fa-share-alt text-green-600 mr-2"></i>Partager un contact
            </h3>
            <button onclick="closeShareModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="shareForm" class="p-6 space-y-4">
            <input type="hidden" id="shareContactId" name="contact_id">
            <input type="hidden" id="shareContactName" name="contact_name">
            <div>
                <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                    Email du destinataire *
                </label>
                <input type="email" id="recipientEmail" name="recipient_email" required
                    placeholder="jean.dupont@email.com"
                    class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>">
                <p class="text-xs text-gray-500 mt-1">
                    L'utilisateur doit être inscrit sur ContactBook avec cet email
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">
                    Message (optionnel)
                </label>
                <textarea id="shareMessage" name="message" rows="3"
                    placeholder="Bonjour, je partage ce contact avec vous..."
                    class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 transition resize-none <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-200 bg-white' ?>"></textarea>
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                    <i class="fas fa-paper-plane"></i> Envoyer
                </button>
                <button type="button" onclick="closeShareModal()" class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.filter-banner {
    background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
    border-left: 4px solid #4f46e5;
    border-radius: 12px;
}
.dark .filter-banner {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
}

.side-panel {
    transition: all 0.3s ease;
    height: calc(100vh - 100px);
    overflow-y: auto;
}

@media (max-width: 768px) {
    .side-panel {
        position: fixed;
        top: 0;
        right: 0;
        height: 100vh;
        width: 100%;
        z-index: 1000;
        transform: translateX(100%);
        border-radius: 20px 0 0 20px;
    }
    .side-panel.open {
        transform: translateX(0);
    }
}

.contact-row.active {
    background-color: #e0e7ff;
    border-left: 3px solid #6366f1;
}
.dark .contact-row.active {
    background-color: #4c51bf;
}

.loading-spinner {
    display: inline-block;
    width: 40px;
    height: 40px;
    border: 3px solid #e2e8f0;
    border-radius: 50%;
    border-top-color: #667eea;
    animation: spin 1s ease-in-out infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<script>
// Variables globales
let deleteContactId = null;
let currentQRContact = null;
let currentSelectedRow = null;
let currentContactPhoto = null;

// ============ GESTION DES MODALS ============
function closeModal() {
    const modal = document.getElementById('contactModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.body.style.overflow = 'auto';
}

function closeQRModal() {
    const modal = document.getElementById('qrModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.body.style.overflow = 'auto';
    currentQRContact = null;
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.body.style.overflow = 'auto';
    deleteContactId = null;
}

function closeShareModal() {
    const modal = document.getElementById('shareModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.body.style.overflow = 'auto';
}

// ============ GESTION DU PANNEAU LATÉRAL ==========
function openSidePanel() {
    const panel = document.getElementById('sidePanel');
    const overlay = document.getElementById('sidePanelOverlay');
    if (panel) panel.classList.add('open');
    if (overlay) overlay.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeSidePanel() {
    const panel = document.getElementById('sidePanel');
    const overlay = document.getElementById('sidePanelOverlay');
    if (panel) panel.classList.remove('open');
    if (overlay) overlay.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// ============ GESTION DES PHOTOS ==========
function updateContactPhotoPreview(photoUrl) {
    const preview = document.getElementById('contactPhotoPreview');
    const deleteBtn = document.getElementById('deleteContactPhotoBtn');
    
    if (photoUrl && photoUrl !== '') {
        preview.innerHTML = `<img src="${photoUrl}" class="w-full h-full object-cover rounded-full">`;
        if (deleteBtn) deleteBtn.classList.remove('hidden');
        currentContactPhoto = photoUrl;
    } else {
        preview.innerHTML = `<i class="fas fa-user text-3xl text-gray-400"></i>`;
        if (deleteBtn) deleteBtn.classList.add('hidden');
        currentContactPhoto = null;
    }
}

document.getElementById('contactPhotoInput')?.addEventListener('change', async function(e) {
    const file = e.target.files[0];
    const contactId = document.getElementById('contactId').value;
    
    if (!file) return;
    if (!contactId || contactId === '') {
        showNotification('Veuillez d\'abord enregistrer le contact', 'error');
        this.value = '';
        return;
    }
    
    const formData = new FormData();
    formData.append('contact_photo', file);
    formData.append('contact_id', contactId);
    
    const btn = this.closest('.bg-gray-50')?.querySelector('.bg-indigo-600');
    const originalText = btn?.innerHTML;
    if (btn) btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Téléchargement...';
    
    try {
        const response = await fetch('includes/upload_contact_photo.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            updateContactPhotoPreview(result.photo_url + '?t=' + Date.now());
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Erreur de connexion', 'error');
    } finally {
        if (btn) btn.innerHTML = originalText;
        this.value = '';
    }
});

async function deleteContactPhoto() {
    const contactId = document.getElementById('contactId').value;
    if (!contactId) return;
    
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')) return;
    
    const formData = new FormData();
    formData.append('delete_photo', '1');
    formData.append('contact_id', contactId);
    
    try {
        const response = await fetch('includes/upload_contact_photo.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            updateContactPhotoPreview(null);
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Erreur de connexion', 'error');
    }
}

// ============ CHARGEMENT DES DÉTAILS D'UN CONTACT ==========
async function loadContactDetails(id, rowElement) {
    if (currentSelectedRow) {
        currentSelectedRow.classList.remove('active');
    }
    if (rowElement) {
        rowElement.classList.add('active');
        currentSelectedRow = rowElement;
    }
    
    document.getElementById('panelContent').innerHTML = `
        <div class="text-center py-12">
            <div class="loading-spinner mx-auto mb-4"></div>
            <p class="text-gray-500">Chargement des informations...</p>
        </div>
    `;
    
    try {
        const formData = new FormData();
        formData.append('action', 'get_details');
        formData.append('id', id);
        
        const response = await fetch('index.php?page=contacts&action=get_details', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success && result.contact) {
            displayContactDetails(result.contact);
            if (window.innerWidth < 1024) {
                openSidePanel();
            }
        } else {
            document.getElementById('panelContent').innerHTML = `
                <div class="text-center py-12">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                    <p class="text-gray-500">Erreur lors du chargement</p>
                </div>
            `;
            showNotification('Erreur lors du chargement des détails', 'error');
        }
    } catch (error) {
        document.getElementById('panelContent').innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                <p class="text-gray-500">Erreur de connexion</p>
            </div>
        `;
        showNotification('Erreur de connexion', 'error');
    }
}

// ========== FONCTION DISPLAY CONTACT DETAILS CORRIGÉE (AVEC ADRESSES) ==========
function displayContactDetails(contact) {
    const themeDark = <?= json_encode($settings['theme'] === 'dark') ?>;
    const textColor = themeDark ? 'text-white' : 'text-gray-800';
    const textSecondary = themeDark ? 'text-gray-300' : 'text-gray-600';
    const borderColor = themeDark ? 'border-gray-700' : 'border-gray-200';
    
    let telephonesHtml = '';
    if (contact.telephone_domicile || contact.telephone_bureau || contact.phone_portable) {
        telephonesHtml = `
            <div class="detail-section pb-4 mb-4 ${borderColor}">
                <h3 class="font-semibold ${textColor} mb-3 flex items-center">
                    <i class="fas fa-phone-alt text-indigo-500 mr-2"></i>
                    Téléphones
                </h3>
                <div class="space-y-2">
                    ${contact.telephone_domicile ? `
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-home text-green-500 w-6"></i>
                                <span class="${textSecondary}">Domicile</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="${textSecondary}">${escapeHtml(contact.telephone_domicile)}</span>
                                <i class="fas fa-copy copy-btn text-gray-400 hover:text-indigo-500 cursor-pointer" onclick="copyToClipboard('${escapeHtml(contact.telephone_domicile)}')"></i>
                            </div>
                        </div>
                    ` : ''}
                    ${contact.telephone_bureau ? `
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-building text-blue-500 w-6"></i>
                                <span class="${textSecondary}">Bureau</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="${textSecondary}">${escapeHtml(contact.telephone_bureau)}</span>
                                <i class="fas fa-copy copy-btn text-gray-400 hover:text-indigo-500 cursor-pointer" onclick="copyToClipboard('${escapeHtml(contact.telephone_bureau)}')"></i>
                            </div>
                        </div>
                    ` : ''}
                    ${contact.phone_portable ? `
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-mobile-alt text-purple-500 w-6"></i>
                                <span class="${textSecondary}">Portable</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="${textSecondary}">${escapeHtml(contact.phone_portable)}</span>
                                <i class="fas fa-copy copy-btn text-gray-400 hover:text-indigo-500 cursor-pointer" onclick="copyToClipboard('${escapeHtml(contact.phone_portable)}')"></i>
                            </div>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    }
    
    // Section Adresses (ajoutée)
    let adressesHtml = '';
    if (contact.adresse_domicile || contact.adresse_bureau) {
        adressesHtml = `
            <div class="detail-section pb-4 mb-4 ${borderColor}">
                <h3 class="font-semibold ${textColor} mb-3 flex items-center">
                    <i class="fas fa-map-marker-alt text-indigo-500 mr-2"></i>
                    Adresses
                </h3>
                <div class="space-y-3">
                    ${contact.adresse_domicile ? `
                        <div>
                            <div class="flex items-center mb-1">
                                <i class="fas fa-home text-green-500 w-6"></i>
                                <span class="font-medium ${textColor}">Domicile</span>
                            </div>
                            <p class="${textSecondary} text-sm pl-6 whitespace-pre-line">${escapeHtml(contact.adresse_domicile)}</p>
                        </div>
                    ` : ''}
                    ${contact.adresse_bureau ? `
                        <div>
                            <div class="flex items-center mb-1">
                                <i class="fas fa-building text-blue-500 w-6"></i>
                                <span class="font-medium ${textColor}">Bureau</span>
                            </div>
                            <p class="${textSecondary} text-sm pl-6 whitespace-pre-line">${escapeHtml(contact.adresse_bureau)}</p>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    }
    
    const nomComplet = `${escapeHtml(contact.prenom || '')} ${escapeHtml(contact.nom || '')}`;
    const initiales = getInitialsFromNamesJS(contact.prenom, contact.nom);
    
    let photoHtml = '';
    if (contact.photo && contact.photo !== '') {
        const photoPath = 'uploads/contact_photos/' + contact.photo;
        photoHtml = `<img src="${photoPath}" class="w-20 h-20 rounded-full object-cover mx-auto mb-3">`;
    } else {
        photoHtml = `
            <div class="w-20 h-20 ${contact.favori ? 'bg-yellow-100' : 'bg-indigo-100'} rounded-full flex items-center justify-center mx-auto mb-3">
                <span class="${contact.favori ? 'text-yellow-600' : 'text-indigo-600'} font-bold text-2xl">
                    ${escapeHtml(initiales)}
                </span>
            </div>
        `;
    }
    
    const html = `
        <div>
            <div class="flex justify-end lg:hidden mb-2">
                <button onclick="closeSidePanel()" class="text-gray-500 hover:text-gray-700 p-2 rounded-full">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            <div class="text-center mb-6">
                ${photoHtml}
                <h2 class="text-xl font-bold ${textColor}">${nomComplet}</h2>
                ${contact.favori ? '<span class="inline-block mt-1 text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full"><i class="fas fa-star mr-1"></i>Favori</span>' : ''}
            </div>
            
            ${contact.email ? `
                <div class="detail-section pb-4 mb-4 ${borderColor}">
                    <h3 class="font-semibold ${textColor} mb-3 flex items-center">
                        <i class="fas fa-envelope text-indigo-500 mr-2"></i>
                        Email
                    </h3>
                    <div class="flex items-center justify-between">
                        <a href="mailto:${escapeHtml(contact.email)}" class="${textSecondary} hover:text-indigo-500 transition">${escapeHtml(contact.email)}</a>
                        <i class="fas fa-copy copy-btn text-gray-400 hover:text-indigo-500 cursor-pointer" onclick="copyToClipboard('${escapeHtml(contact.email)}')"></i>
                    </div>
                </div>
            ` : ''}
            
            ${telephonesHtml}
            ${adressesHtml}
            
            <div class="space-y-2">
                <button onclick="editContactFromPanel(${contact.id})" 
                        class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-edit"></i> Modifier le contact
                </button>
                <button onclick="openShareModal(${contact.id}, '${escapeHtml(nomComplet)}')" 
                        class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-share-alt"></i> Partager ce contact
                </button>
                <button onclick="shareQRCodeFromPanel(${contact.id}, '${escapeHtml(nomComplet)}')" 
                        class="w-full bg-gray-200 text-gray-700 py-2 rounded-lg hover:bg-gray-300 transition flex items-center justify-center gap-2">
                    <i class="fas fa-qrcode"></i> QR Code
                </button>
                <button onclick="deleteContactFromPanel(${contact.id})" 
                        class="w-full bg-red-100 text-red-600 py-2 rounded-lg hover:bg-red-200 transition flex items-center justify-center gap-2">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
    document.getElementById('panelContent').innerHTML = html;
}

function getInitialsFromNamesJS(prenom, nom) {
    let initials = '';
    if (prenom && prenom.length > 0) {
        initials += prenom.charAt(0).toUpperCase();
    }
    if (nom && nom.length > 0) {
        initials += nom.charAt(0).toUpperCase();
    }
    return initials || '??';
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Copié dans le presse-papier !', 'success');
    }).catch(() => {
        showNotification('Erreur lors de la copie', 'error');
    });
}

function editContactFromPanel(id) {
    editContact(id);
}

function deleteContactFromPanel(id) {
    deleteContact(id);
}

function shareQRCodeFromPanel(id, nom) {
    shareQRCode(id, nom);
}

// ============ GESTION DES CONTACTS (CRUD) ==========
function openAddModal() {
    const modal = document.getElementById('contactModal');
    const modalTitle = document.getElementById('modalTitle');
    const contactId = document.getElementById('contactId');
    const action = document.getElementById('action');
    
    modalTitle.innerHTML = '<i class="fas fa-plus-circle text-indigo-600 mr-2"></i>Nouveau contact';
    contactId.value = '';
    action.value = 'add';
    document.getElementById('prenom').value = '';
    document.getElementById('nom').value = '';
    document.getElementById('email').value = '';
    document.getElementById('telephone_domicile').value = '';
    document.getElementById('telephone_bureau').value = '';
    document.getElementById('phone_portable').value = '';
    document.getElementById('adresse_domicile').value = '';
    document.getElementById('adresse_bureau').value = '';
    document.getElementById('favori').checked = false;
    updateContactPhotoPreview(null);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

async function editContact(id) {
    try {
        const formData = new FormData();
        formData.append('action', 'get_details');
        formData.append('id', id);
        
        const response = await fetch('index.php?page=contacts&action=get_details', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success && result.contact) {
            const contact = result.contact;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit text-indigo-600 mr-2"></i>Modifier le contact';
            document.getElementById('action').value = 'edit';
            document.getElementById('contactId').value = contact.id;
            document.getElementById('prenom').value = contact.prenom || '';
            document.getElementById('nom').value = contact.nom || '';
            document.getElementById('email').value = contact.email || '';
            document.getElementById('telephone_domicile').value = contact.telephone_domicile || '';
            document.getElementById('telephone_bureau').value = contact.telephone_bureau || '';
            document.getElementById('phone_portable').value = contact.phone_portable || '';
            document.getElementById('adresse_domicile').value = contact.adresse_domicile || '';
            document.getElementById('adresse_bureau').value = contact.adresse_bureau || '';
            document.getElementById('favori').checked = contact.favori == 1;
            
            if (contact.photo) {
                const photoUrl = 'uploads/contact_photos/' + contact.photo;
                updateContactPhotoPreview(photoUrl + '?t=' + Date.now());
            } else {
                updateContactPhotoPreview(null);
            }
            
            document.getElementById('contactModal').classList.remove('hidden');
            document.getElementById('contactModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        } else {
            showNotification('Erreur lors du chargement du contact', 'error');
        }
    } catch (error) {
        showNotification('Erreur de connexion', 'error');
    }
}

document.getElementById('contactForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData();
    formData.append('action', document.getElementById('action').value);
    formData.append('id', document.getElementById('contactId').value);
    formData.append('prenom', document.getElementById('prenom').value);
    formData.append('nom', document.getElementById('nom').value);
    formData.append('email', document.getElementById('email').value);
    formData.append('telephone_domicile', document.getElementById('telephone_domicile').value);
    formData.append('telephone_bureau', document.getElementById('telephone_bureau').value);
    formData.append('phone_portable', document.getElementById('phone_portable').value);
    formData.append('adresse_domicile', document.getElementById('adresse_domicile').value);
    formData.append('adresse_bureau', document.getElementById('adresse_bureau').value);
    formData.append('favori', document.getElementById('favori').checked ? '1' : '0');
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('index.php?page=contacts&action=' + document.getElementById('action').value, {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            closeModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification(data.message || 'Erreur', 'error');
        }
    } catch (error) {
        showNotification('Erreur de connexion', 'error');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

async function toggleFavori(id) {
    const formData = new FormData();
    formData.append('id', id);
    
    try {
        const response = await fetch('index.php?page=contacts&action=toggle_favori', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        if (data.success) {
            location.reload();
        }
    } catch (error) {
        showNotification('Erreur', 'error');
    }
}

function deleteContact(id) {
    deleteContactId = id;
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

document.getElementById('confirmDeleteBtn')?.addEventListener('click', async function() {
    if (deleteContactId) {
        try {
            const response = await fetch('index.php?page=contacts&action=delete&id=' + deleteContactId, {
                method: 'GET'
            });
            const data = await response.json();
            if (data.success) {
                showNotification('Contact supprimé', 'success');
                closeDeleteModal();
                setTimeout(() => location.reload(), 500);
            }
        } catch (error) {
            showNotification('Erreur', 'error');
        }
    }
});

// ============ QR CODE ==========
function shareQRCode(id, nom) {
    const formData = new FormData();
    formData.append('action', 'get_qr_data');
    formData.append('id', id);
    
    document.getElementById('qrContactName').textContent = `Génération du QR code pour : ${nom}...`;
    document.getElementById('qrContactDetails').innerHTML = `<div class="text-center py-4"><div class="loading-spinner mx-auto mb-2"></div><p class="text-gray-500">Génération en cours...</p></div>`;
    
    const qrContainer = document.getElementById('qrcode');
    qrContainer.innerHTML = '';
    
    document.getElementById('qrModal').classList.remove('hidden');
    document.getElementById('qrModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
    
    fetch('index.php?page=contacts&action=get_qr_data', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            currentQRContact = data.contact;
            document.getElementById('qrContactName').textContent = `Partager : ${nom}`;
            
            let detailsHtml = '';
            if (data.contact.phone_portable) detailsHtml += `<p><i class="fas fa-mobile-alt w-4 text-gray-400 mr-2"></i>Portable: ${escapeHtml(data.contact.phone_portable)}</p>`;
            if (data.contact.telephone_domicile) detailsHtml += `<p><i class="fas fa-home w-4 text-gray-400 mr-2"></i>Domicile: ${escapeHtml(data.contact.telephone_domicile)}</p>`;
            if (data.contact.telephone_bureau) detailsHtml += `<p><i class="fas fa-building w-4 text-gray-400 mr-2"></i>Bureau: ${escapeHtml(data.contact.telephone_bureau)}</p>`;
            if (data.contact.email) detailsHtml += `<p><i class="fas fa-envelope w-4 text-gray-400 mr-2"></i>${escapeHtml(data.contact.email)}</p>`;
            
            document.getElementById('qrContactDetails').innerHTML = detailsHtml;
            
            const vcardEncoded = encodeURIComponent(data.vcard);
            const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${vcardEncoded}`;
            const img = document.createElement('img');
            img.src = qrUrl;
            img.style.width = '250px';
            img.style.height = '250px';
            img.style.borderRadius = '12px';
            img.onload = function() { qrContainer.innerHTML = ''; qrContainer.appendChild(img); };
            img.onerror = function() { qrContainer.innerHTML = '<p class="text-red-500 text-center">Erreur de génération du QR code.</p>'; };
            qrContainer.appendChild(img);
        } else {
            showNotification('Erreur lors de la génération du QR code', 'error');
            closeQRModal();
        }
    })
    .catch(error => { showNotification('Erreur de connexion', 'error'); closeQRModal(); });
}

function downloadQRCode() {
    const qrContainer = document.getElementById('qrcode');
    const img = qrContainer.querySelector('img');
    
    if (img && img.src) {
        const link = document.createElement('a');
        let nomFichier = 'qrcode';
        if (currentQRContact && currentQRContact.prenom && currentQRContact.nom) {
            nomFichier = `${currentQRContact.prenom}_${currentQRContact.nom}`.toLowerCase();
        }
        link.download = `contact_${nomFichier}.png`;
        link.href = img.src;
        link.click();
        showNotification('QR code téléchargé', 'success');
    }
}

function printQRCode() {
    const qrContainer = document.getElementById('qrcode');
    const img = qrContainer.querySelector('img');
    
    if (img && img.src) {
        const printWindow = window.open('', '_blank', 'width=600,height=600');
        if (!printWindow) {
            showNotification('Veuillez autoriser les popups', 'error');
            return;
        }
        
        const contactNomComplet = currentQRContact ? `${currentQRContact.prenom || ''} ${currentQRContact.nom || ''}`.trim() : 'Contact';
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head><title>QR Code - ${escapeHtml(contactNomComplet)}</title>
            <style>
                body { font-family: Arial; text-align: center; padding: 40px; }
                img { max-width: 250px; margin: 20px auto; }
            </style>
            </head>
            <body>
                <h2>${escapeHtml(contactNomComplet)}</h2>
                <img src="${img.src}">
                <p>Scannez ce code QR pour ajouter ce contact</p>
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    }
}

// ============ PARTAGE ==========
function openShareModal(contactId, contactName) {
    document.getElementById('shareContactId').value = contactId;
    document.getElementById('shareContactName').value = contactName;
    document.getElementById('recipientEmail').value = '';
    document.getElementById('shareMessage').value = '';
    document.getElementById('shareModal').classList.remove('hidden');
    document.getElementById('shareModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

document.getElementById('shareForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const recipientEmail = document.getElementById('recipientEmail').value;
    const message = document.getElementById('shareMessage').value;
    const contactId = document.getElementById('shareContactId').value;
    
    if (!recipientEmail) {
        showNotification('Veuillez entrer un email', 'error');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';
    submitBtn.disabled = true;
    
    try {
        const formData = new FormData();
        formData.append('contact_id', contactId);
        formData.append('recipient_email', recipientEmail);
        formData.append('message', message);
        
        const response = await fetch('index.php?page=contacts&action=share', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            closeShareModal();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Erreur de connexion', 'error');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

// ============ UTILITAIRES ==========
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-20 right-4 px-6 py-3 rounded-xl shadow-lg z-50 animate-fade-in ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
    notification.innerHTML = `<div class="flex items-center"><i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i><span>${message}</span></div>`;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Fermer les modals en cliquant en dehors
document.getElementById('contactModal')?.addEventListener('click', function(e) { if (e.target === this) closeModal(); });
document.getElementById('qrModal')?.addEventListener('click', function(e) { if (e.target === this) closeQRModal(); });
document.getElementById('deleteModal')?.addEventListener('click', function(e) { if (e.target === this) closeDeleteModal(); });
document.getElementById('shareModal')?.addEventListener('click', function(e) { if (e.target === this) closeShareModal(); });

// Fermer avec Echap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
        closeQRModal();
        closeDeleteModal();
        closeSidePanel();
        closeShareModal();
    }
});

// Redimensionnement
window.addEventListener('resize', function() {
    if (window.innerWidth >= 1024) {
        closeSidePanel();
    }
});
</script>