<?php
// includes/navbar.php - Version avec notifications fonctionnelles

// === INITIALISATION DE LA CONNEXION BDD ===
// Vérifier si $pdo existe, sinon le créer
if (!isset($pdo) || $pdo === null) {
    require_once __DIR__ . '/../config/database.php';
    if (function_exists('getConnection')) {
        $pdo = getConnection();
    } else {
        die("Erreur: La fonction getConnection() n'existe pas dans database.php");
    }
}

// Initialisation des variables
$current_page = $_GET['page'] ?? 'home';
$settings = $settings ?? ['theme' => 'light'];
$isLoggedIn = isset($_SESSION['user_id']);

// Variables pour utilisateur connecté
$user_prenom = $_SESSION['user_prenom'] ?? '';
$user_nom = $_SESSION['user_nom_famille'] ?? '';
$user_nom_complet = !empty($user_prenom) || !empty($user_nom) 
    ? trim($user_prenom . ' ' . $user_nom) 
    : ($_SESSION['user_nom'] ?? 'Utilisateur');

// Récupération de la photo de profil
$profile_photo = $_SESSION['profile_photo'] ?? null;
$profile_photo_url = '';
$photo_exists = false;

if ($profile_photo) {
    $full_server_path = __DIR__ . '/../uploads/profile_photos/' . $profile_photo;
    if (file_exists($full_server_path)) {
        $photo_exists = true;
        $profile_photo_url = '/contactbookCopie/uploads/profile_photos/' . $profile_photo;
    } else {
        unset($_SESSION['profile_photo']);
        $profile_photo = null;
    }
}

// Avatar par défaut
$clean_name = urlencode($user_nom_complet);
$avatar_url = "https://ui-avatars.com/api/?name=" . $clean_name . "&background=6366f1&color=fff&size=36&bold=true&length=2";
$avatar_url_mobile = "https://ui-avatars.com/api/?name=" . $clean_name . "&background=6366f1&color=fff&size=40&bold=true&length=2";

$total_contacts = $total_contacts ?? 0;

// ============ NOTIFICATIONS PRÉCHARGÉES ============
$pending_count = 0;
$notifications_html = '';

if ($isLoggedIn && isset($_SESSION['user_email'])) {
    try {
        // Compter les notifications
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM contact_shares WHERE recipient_email = ? AND status = 'pending'");
        $stmt->execute([$_SESSION['user_email']]);
        $pending_count = (int)$stmt->fetchColumn();
        
        // Récupérer toutes les notifications
        $stmt = $pdo->prepare("
            SELECT cs.*, 
                   c.prenom, c.nom, c.email as contact_email, c.phone_portable,
                   s.nom as sender_nom, s.prenom as sender_prenom, s.email as sender_email
            FROM contact_shares cs
            JOIN contacts c ON cs.contact_id = c.id
            JOIN users s ON cs.sender_id = s.id
            WHERE cs.recipient_email = ? AND cs.status = 'pending'
            ORDER BY cs.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_email']]);
        $notifications = $stmt->fetchAll();
        
        if (count($notifications) > 0) {
            foreach ($notifications as $notif) {
                $date = new DateTime($notif['created_at']);
                $formattedDate = $date->format('d/m/Y à H:i');
                $nomComplet = htmlspecialchars(($notif['prenom'] ?? '') . ' ' . ($notif['nom'] ?? ''));
                $senderNom = htmlspecialchars(($notif['sender_prenom'] ?? '') . ' ' . ($notif['sender_nom'] ?? ''));
                $message = htmlspecialchars($notif['message'] ?? '');
                $phone = htmlspecialchars($notif['phone_portable'] ?? '');
                
                $notifications_html .= '
                <div class="notification-item p-4 hover:bg-gray-50 transition border-b border-gray-100 last:border-b-0" data-share-id="' . $notif['id'] . '">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-plus text-green-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start flex-wrap gap-1">
                                <h4 class="font-semibold text-gray-800 text-sm truncate">' . $nomComplet . '</h4>
                                <span class="text-xs text-gray-400 flex-shrink-0">' . $formattedDate . '</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-share-alt mr-1 text-gray-400"></i>
                                Partagé par <span class="font-medium text-gray-700">' . $senderNom . '</span>
                            </p>
                            ' . ($phone ? '<p class="text-xs text-gray-500 mt-0.5"><i class="fas fa-mobile-alt mr-1 text-purple-400"></i>' . $phone . '</p>' : '') . '
                            ' . ($message ? '<p class="text-xs text-gray-500 mt-1 italic bg-gray-50 p-1.5 rounded">"' . $message . '"</p>' : '') . '
                            <div class="flex gap-2 mt-3">
                                <button onclick="acceptShare(' . $notif['id'] . ', this)" class="accept-btn text-xs bg-green-600 text-white px-3 py-1.5 rounded-lg hover:bg-green-700 transition"><i class="fas fa-check mr-1"></i> Accepter</button>
                                <button onclick="rejectShare(' . $notif['id'] . ', this)" class="reject-btn text-xs bg-red-600 text-white px-3 py-1.5 rounded-lg hover:bg-red-700 transition"><i class="fas fa-times mr-1"></i> Refuser</button>
                            </div>
                        </div>
                    </div>
                </div>';
            }
        } else {
            $notifications_html = '<div class="p-8 text-center text-gray-500"><i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i><p class="text-sm">Aucune demande de partage</p></div>';
        }
    } catch (PDOException $e) {
        // En cas d'erreur SQL, afficher un message propre
        $notifications_html = '<div class="p-8 text-center text-gray-500"><i class="fas fa-database text-3xl mb-2 text-gray-300"></i><p class="text-sm">Erreur de chargement des notifications</p></div>';
        error_log("Erreur notifications: " . $e->getMessage());
    }
} else {
    $notifications_html = '<div class="p-8 text-center text-gray-500"><i class="fas fa-lock text-3xl mb-2 text-gray-300"></i><p class="text-sm">Connectez-vous pour voir vos demandes</p></div>';
}
?>

<!-- NAVIGATION -->
<nav class="<?= $settings['theme'] === 'dark' ? 'bg-gray-800 border-b border-gray-700' : 'bg-white shadow-lg' ?> fixed w-full z-50 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="index.php" class="flex items-center space-x-3 hover:opacity-80 transition">
                <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center">
                    <i class="fas fa-address-book text-white text-xl"></i>
                </div>
                <span class="text-xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                    Contact<span class="text-indigo-600">Book</span>
                </span>
            </a>

            <!-- Menu Desktop - Version DÉCONNECTÉ -->
            <?php if (!$isLoggedIn && $current_page == 'home'): ?>
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php?page=home" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600' ?> transition font-medium pb-1">
                    <i class="fas fa-home text-sm"></i><span>Accueil</span>
                </a>
                <a href="index.php?page=home#fonctionnalites" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium pb-1">
                    <i class="fas fa-star text-sm"></i><span>Fonctionnalités</span>
                </a>
                <a href="index.php?page=home#comment-ca-marche" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium pb-1">
                    <i class="fas fa-question-circle text-sm"></i><span>Comment ça marche</span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Menu Desktop - Version CONNECTÉ (Accueil) -->
            <?php if ($isLoggedIn && $current_page == 'home'): ?>
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php?page=home" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600' ?> transition font-medium pb-1">
                    <i class="fas fa-home text-sm"></i><span>Accueil</span>
                </a>
                <a href="index.php?page=home#fonctionnalites" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium pb-1">
                    <i class="fas fa-star text-sm"></i><span>Fonctionnalités</span>
                </a>
                <a href="index.php?page=home#comment-ca-marche" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium pb-1">
                    <i class="fas fa-question-circle text-sm"></i><span>Comment ça marche</span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Menu Desktop - Pages internes -->
            <?php if ($isLoggedIn && $current_page != 'home'): ?>
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php?page=dashboard" class="flex items-center space-x-2 <?= $current_page == 'dashboard' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    <i class="fas fa-chart-pie text-sm"></i><span>Dashboard</span>
                </a>
                <a href="index.php?page=contacts" class="flex items-center space-x-2 <?= $current_page == 'contacts' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    <i class="fas fa-address-book text-sm"></i><span>Contacts</span>
                </a>
                <a href="index.php?page=search" class="flex items-center space-x-2 <?= $current_page == 'search' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    <i class="fas fa-search text-sm"></i><span>Recherche</span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Menu Desktop - Pages publiques -->
            <?php if (!$isLoggedIn && $current_page != 'home'): ?>
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php?page=home" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium pb-1">
                    <i class="fas fa-home text-sm"></i><span>Accueil</span>
                </a>
                <a href="index.php?page=cgu" class="flex items-center space-x-2 <?= $current_page == 'cgu' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    <i class="fas fa-file-contract text-sm"></i><span>CGU</span>
                </a>
                <a href="index.php?page=confidentialite" class="flex items-center space-x-2 <?= $current_page == 'confidentialite' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    <i class="fas fa-lock text-sm"></i><span>Confidentialité</span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Bouton hamburger mobile -->
            <div class="flex items-center md:hidden">
                <button id="menuBtn" class="focus:outline-none">
                    <i class="fas fa-bars text-2xl <?= ($settings['theme'] === 'dark') ? 'text-white' : 'text-gray-600' ?>"></i>
                </button>
            </div>

            <!-- Zone droite -->
            <div class="hidden md:flex items-center space-x-4">
                <?php if (!$isLoggedIn): ?>
                    <a href="index.php?page=login" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium">
                        <i class="fas fa-sign-in-alt text-sm"></i><span>Connexion</span>
                    </a>
                    <a href="index.php?page=register" class="flex items-center space-x-2 gradient-bg text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                        <i class="fas fa-user-plus text-sm"></i><span>Inscription</span>
                    </a>
                <?php else: ?>
                    <!-- BOUTON NOTIFICATION -->
                    <div class="relative">
                        <button id="notificationBellBtn" onclick="toggleNotifications()" class="relative focus:outline-none group">
                            <i class="fas fa-bell text-xl <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition"></i>
                            <span id="notificationBadge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full min-w-[1.25rem] h-5 flex items-center justify-center px-1 <?= $pending_count > 0 ? '' : 'hidden' ?>">
                                <?= $pending_count > 0 ? ($pending_count > 99 ? '99+' : $pending_count) : '' ?>
                            </span>
                        </button>
                        
                        <!-- DROPDOWN NOTIFICATIONS -->
                        <div id="notificationsDropdown" class="absolute right-0 mt-2 w-96 bg-white rounded-xl shadow-lg hidden z-50 border border-gray-100 overflow-hidden">
                            <div class="p-3 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                                <h3 class="font-semibold text-gray-800">
                                    <i class="fas fa-share-alt text-green-600 mr-2"></i>Demandes de partage
                                </h3>
                                <span id="notificationCount" class="text-xs bg-gray-200 text-gray-600 px-2 py-0.5 rounded-full <?= $pending_count > 0 ? '' : 'hidden' ?>">
                                    <?= $pending_count ?>
                                </span>
                            </div>
                            <div id="notificationsList" class="max-h-96 overflow-y-auto">
                                <?= $notifications_html ?>
                            </div>
                        </div>
                    </div>

                    <!-- "Mes contacts" sur la page d'accueil -->
                    <?php if ($current_page == 'home'): ?>
                        <a href="index.php?page=contacts" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium">
                            <i class="fas fa-address-book text-blue-500"></i><span>Mes contacts</span>
                        </a>
                    <?php endif; ?>
                    
                    <!-- Avatar utilisateur -->
                    <div class="relative">
                        <button onclick="toggleDropdown()" class="flex items-center space-x-2 focus:outline-none group">
                            <?php if ($photo_exists && $profile_photo_url): ?>
                                <img src="<?= $profile_photo_url ?>" class="w-9 h-9 rounded-full border-2 border-indigo-200 object-cover" alt="Photo de profil" onerror="this.onerror=null; this.src='<?= $avatar_url ?>';">
                            <?php else: ?>
                                <img src="<?= $avatar_url ?>" class="w-9 h-9 rounded-full border-2 border-indigo-200 group-hover:border-indigo-400 transition" alt="Avatar">
                            <?php endif; ?>
                            <span class="font-medium <?= ($settings['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700' ?>">
                                <?= htmlspecialchars($user_prenom ?: $user_nom_complet) ?>
                            </span>
                            <i class="fas fa-chevron-down text-sm transition-transform" id="dropdownIcon"></i>
                        </button>
                        
                        <div id="dropdownMenuDesktop" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 hidden z-50 border">
                            <a href="index.php?page=profile" class="flex items-center space-x-2 px-4 py-2 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition">
                                <i class="fas fa-user"></i><span>Mon profil</span>
                            </a>
                            <hr class="my-2">
                            <a href="index.php?page=logout" class="flex items-center space-x-2 px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                <i class="fas fa-sign-out-alt"></i><span>Déconnexion</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Menu mobile -->
        <div id="mobileMenu" class="md:hidden hidden bg-white rounded-xl shadow-lg mt-2 py-4 px-4 border <?= ($settings['theme'] === 'dark') ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-100' ?>">
            <div class="flex flex-col space-y-3">
                <?php if ($isLoggedIn): ?>
                    <div class="flex items-center space-x-3 pb-3 border-b mb-2 <?= ($settings['theme'] === 'dark') ? 'border-gray-700' : 'border-gray-100' ?>">
                        <?php if ($photo_exists && $profile_photo_url): ?>
                            <img src="<?= $profile_photo_url ?>" class="w-10 h-10 rounded-full border-2 border-indigo-200 object-cover">
                        <?php else: ?>
                            <img src="<?= $avatar_url_mobile ?>" class="w-10 h-10 rounded-full border-2 border-indigo-200">
                        <?php endif; ?>
                        <div>
                            <p class="font-semibold <?= ($settings['theme'] === 'dark') ? 'text-white' : 'text-gray-800' ?>">
                                <?= htmlspecialchars($user_nom_complet) ?>
                            </p>
                            <p class="text-xs text-gray-500"><?= $total_contacts ?> contacts</p>
                        </div>
                    </div>
                    
                    <a href="index.php?page=home" class="flex items-center space-x-3 py-2"><i class="fas fa-home w-5 text-blue-500"></i><span>Accueil</span></a>
                    <a href="index.php?page=dashboard" class="flex items-center space-x-3 py-2"><i class="fas fa-chart-pie w-5 text-blue-500"></i><span>Dashboard</span></a>
                    <a href="index.php?page=contacts" class="flex items-center space-x-3 py-2"><i class="fas fa-address-book w-5 text-blue-500"></i><span>Contacts</span></a>
                    <a href="index.php?page=search" class="flex items-center space-x-3 py-2"><i class="fas fa-search w-5 text-blue-500"></i><span>Recherche</span></a>
                    <hr class="<?= ($settings['theme'] === 'dark') ? 'border-gray-700' : 'border-gray-100' ?>">
                    <a href="index.php?page=profile" class="flex items-center space-x-3 py-2 text-indigo-600"><i class="fas fa-user w-5"></i><span>Mon profil</span></a>
                    <a href="index.php?page=logout" class="flex items-center space-x-3 py-2 text-red-600"><i class="fas fa-sign-out-alt w-5"></i><span>Déconnexion</span></a>
                <?php else: ?>
                    <a href="index.php?page=home" class="flex items-center space-x-3 py-2"><i class="fas fa-home w-5 text-blue-500"></i><span>Accueil</span></a>
                    <a href="index.php?page=home#fonctionnalites" class="flex items-center space-x-3 py-2"><i class="fas fa-star w-5 text-blue-500"></i><span>Fonctionnalités</span></a>
                    <a href="index.php?page=home#comment-ca-marche" class="flex items-center space-x-3 py-2"><i class="fas fa-question-circle w-5 text-blue-500"></i><span>Comment ça marche</span></a>
                    <hr class="<?= ($settings['theme'] === 'dark') ? 'border-gray-700' : 'border-gray-100' ?>">
                    <a href="index.php?page=cgu" class="flex items-center space-x-3 py-2"><i class="fas fa-file-contract w-5 text-blue-500"></i><span>CGU</span></a>
                    <a href="index.php?page=confidentialite" class="flex items-center space-x-3 py-2"><i class="fas fa-lock w-5 text-blue-500"></i><span>Confidentialité</span></a>
                    <hr class="<?= ($settings['theme'] === 'dark') ? 'border-gray-700' : 'border-gray-100' ?>">
                    <a href="index.php?page=login" class="flex items-center space-x-3 py-2"><i class="fas fa-sign-in-alt w-5 text-blue-500"></i><span>Connexion</span></a>
                    <a href="index.php?page=register" class="gradient-bg text-white py-3 rounded-xl text-center">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<script>
    // Fonction pour afficher/masquer le dropdown des notifications
    function toggleNotifications() {
        const dropdown = document.getElementById('notificationsDropdown');
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
    }

    // Fonction pour le dropdown utilisateur
    function toggleDropdown() {
        const menu = document.getElementById('dropdownMenuDesktop');
        const icon = document.getElementById('dropdownIcon');
        if (menu) menu.classList.toggle('hidden');
        if (icon) icon.classList.toggle('rotate-180');
    }

    // Accepter un partage
    async function acceptShare(shareId, button) {
        const notificationItem = button.closest('.notification-item');
        const acceptBtn = button;
        const rejectBtn = button.parentElement.querySelector('.reject-btn');
        
        // Désactiver les boutons
        if (acceptBtn) {
            acceptBtn.disabled = true;
            acceptBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
        if (rejectBtn) rejectBtn.disabled = true;
        
        try {
            const response = await fetch('api/contacts.php?action=accept_share', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ share_id: shareId })
            });
            const result = await response.json();
            
            if (result.success) {
                // Supprimer l'élément de la liste
                if (notificationItem) notificationItem.remove();
                showNotificationStatic(result.message, 'success');
                // Mettre à jour le compteur
                updateNotificationCounters();
            } else {
                showNotificationStatic(result.message, 'error');
                if (acceptBtn) {
                    acceptBtn.disabled = false;
                    acceptBtn.innerHTML = '<i class="fas fa-check mr-1"></i> Accepter';
                }
                if (rejectBtn) rejectBtn.disabled = false;
            }
        } catch (error) {
            showNotificationStatic('Erreur de connexion', 'error');
            if (acceptBtn) {
                acceptBtn.disabled = false;
                acceptBtn.innerHTML = '<i class="fas fa-check mr-1"></i> Accepter';
            }
            if (rejectBtn) rejectBtn.disabled = false;
        }
    }

    // Refuser un partage
    async function rejectShare(shareId, button) {
        if (!confirm('Refuser ce partage ?')) return;
        
        const notificationItem = button.closest('.notification-item');
        const rejectBtn = button;
        const acceptBtn = button.parentElement.querySelector('.accept-btn');
        
        // Désactiver les boutons
        if (rejectBtn) {
            rejectBtn.disabled = true;
            rejectBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
        if (acceptBtn) acceptBtn.disabled = true;
        
        try {
            const response = await fetch('api/contacts.php?action=reject_share', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ share_id: shareId })
            });
            const result = await response.json();
            
            if (result.success) {
                // Supprimer l'élément de la liste
                if (notificationItem) notificationItem.remove();
                showNotificationStatic(result.message, 'success');
                // Mettre à jour le compteur
                updateNotificationCounters();
            } else {
                showNotificationStatic(result.message, 'error');
                if (rejectBtn) {
                    rejectBtn.disabled = false;
                    rejectBtn.innerHTML = '<i class="fas fa-times mr-1"></i> Refuser';
                }
                if (acceptBtn) acceptBtn.disabled = false;
            }
        } catch (error) {
            showNotificationStatic('Erreur de connexion', 'error');
            if (rejectBtn) {
                rejectBtn.disabled = false;
                rejectBtn.innerHTML = '<i class="fas fa-times mr-1"></i> Refuser';
            }
            if (acceptBtn) acceptBtn.disabled = false;
        }
    }

    // Mettre à jour tous les compteurs de notifications
    function updateNotificationCounters() {
        const remainingItems = document.querySelectorAll('.notification-item').length;
        const badge = document.getElementById('notificationBadge');
        const countSpan = document.getElementById('notificationCount');
        const container = document.getElementById('notificationsList');
        
        if (remainingItems > 0) {
            // Mettre à jour le badge de la cloche
            if (badge) {
                badge.textContent = remainingItems > 99 ? '99+' : remainingItems;
                badge.classList.remove('hidden');
            }
            // Mettre à jour le compteur dans l'en-tête du dropdown
            if (countSpan) {
                countSpan.textContent = remainingItems;
                countSpan.classList.remove('hidden');
            }
        } else {
            // Cacher le badge de la cloche
            if (badge) badge.classList.add('hidden');
            // Cacher le compteur dans l'en-tête
            if (countSpan) countSpan.classList.add('hidden');
            // Afficher le message "Aucune demande"
            if (container && document.querySelectorAll('.notification-item').length === 0) {
                container.innerHTML = '<div class="p-8 text-center text-gray-500"><i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i><p class="text-sm">Aucune demande de partage</p></div>';
            }
        }
    }

    // Afficher une notification toast
    function showNotificationStatic(message, type) {
        const notification = document.createElement('div');
        notification.className = `fixed top-20 right-4 px-6 py-3 rounded-xl shadow-lg z-50 animate-fade-in ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
        notification.innerHTML = `<div class="flex items-center"><i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i><span>${message}</span></div>`;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }

    // Menu hamburger mobile
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
        });
    }

    // Fermer les menus en cliquant ailleurs
    document.addEventListener('click', function(event) {
        // Dropdown utilisateur
        const dropdown = document.getElementById('dropdownMenuDesktop');
        const btn = event.target.closest('button');
        if (dropdown && !dropdown.classList.contains('hidden')) {
            const isToggleButton = btn && (btn.getAttribute('onclick')?.includes('toggleDropdown') || btn.id === 'menuBtn');
            if (!isToggleButton) {
                dropdown.classList.add('hidden');
                const icon = document.getElementById('dropdownIcon');
                if (icon) icon.classList.remove('rotate-180');
            }
        }
        
        // Dropdown notifications
        const notificationsDropdown = document.getElementById('notificationsDropdown');
        const bell = event.target.closest('#notificationBellBtn') || event.target.closest('.fa-bell');
        if (notificationsDropdown && !notificationsDropdown.classList.contains('hidden') && !bell) {
            notificationsDropdown.classList.add('hidden');
        }
        
        // Menu mobile
        const mobileMenuEl = document.getElementById('mobileMenu');
        const menuBtnEl = document.getElementById('menuBtn');
        if (mobileMenuEl && !mobileMenuEl.classList.contains('hidden')) {
            if (menuBtnEl && !menuBtnEl.contains(event.target) && !mobileMenuEl.contains(event.target)) {
                mobileMenuEl.classList.add('hidden');
            }
        }
    });
</script>

<style>
    .rotate-180 { transform: rotate(180deg); transition: transform 0.3s ease; }
    .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .animate-fade-in { animation: fade-in 0.3s ease-out; }
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .notification-item { transition: all 0.2s ease; }
    .notification-item:hover { background-color: #f9fafb; }
    
    .accept-btn, .reject-btn {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .accept-btn:disabled, .reject-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Mode sombre */
    body.bg-gray-900 .notification-item { border-bottom-color: #374151; }
    body.bg-gray-900 .notification-item:hover { background-color: #374151; }
    body.bg-gray-900 .notification-item .text-gray-800 { color: #f3f4f6; }
    body.bg-gray-900 #notificationsDropdown { background-color: #1f2937; border-color: #374151; }
    body.bg-gray-900 #notificationsDropdown .bg-gray-50 { background-color: #374151; }
    body.bg-gray-900 #dropdownMenuDesktop { background-color: #1f2937; border-color: #374151; }
    body.bg-gray-900 #dropdownMenuDesktop a { color: #e5e7eb; }
    body.bg-gray-900 #dropdownMenuDesktop a:hover { background-color: #374151; }
</style>