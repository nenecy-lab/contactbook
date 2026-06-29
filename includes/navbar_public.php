<?php
// includes/navbar_public.php - Navbar pour les pages publiques (accueil, cgu, confidentialite)

$current_page = $_GET['page'] ?? 'home';
$settings = $settings ?? ['theme' => 'light'];
$isLoggedIn = isset($_SESSION['user_id']);

// Variables pour utilisateur connecté (si jamais)
$user_prenom = $_SESSION['user_prenom'] ?? '';
$user_nom = $_SESSION['user_nom_famille'] ?? '';
$user_nom_complet = !empty($user_prenom) || !empty($user_nom) 
    ? trim($user_prenom . ' ' . $user_nom) 
    : ($_SESSION['user_nom'] ?? 'Utilisateur');

$profile_photo = $_SESSION['profile_photo'] ?? null;
$profile_photo_url = $profile_photo ? 'uploads/profile_photos/' . $profile_photo : null;
$photo_exists = $profile_photo_url && file_exists($profile_photo_url);
$clean_name = preg_replace('/[^\p{L}\s]/u', '', $user_nom_complet);
$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($clean_name) . "&background=6366f1&color=fff&size=36";
$avatar_url_mobile = "https://ui-avatars.com/api/?name=" . urlencode($clean_name) . "&background=6366f1&color=fff&size=40";
$total_contacts = $total_contacts ?? 0;
?>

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

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php?page=home" 
                   class="<?= $current_page == 'home' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    Accueil
                </a>
                <a href="index.php?page=cgu" 
                   class="<?= $current_page == 'cgu' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    CGU
                </a>
                <a href="index.php?page=confidentialite" 
                   class="<?= $current_page == 'confidentialite' ? (($settings['theme'] === 'dark') ? 'text-indigo-400 border-b-2 border-indigo-400' : 'text-indigo-600 border-b-2 border-indigo-600') : (($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600') ?> transition font-medium pb-1">
                    Confidentialité
                </a>
            </div>

            <!-- Bouton hamburger mobile -->
            <div class="flex items-center md:hidden">
                <button id="menuBtn" class="<?= ($settings['theme'] === 'dark') ? 'text-white' : 'text-gray-600' ?> focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Zone droite (boutons ou avatar) -->
            <div class="hidden md:flex items-center space-x-4">
                <?php if (!$isLoggedIn): ?>
                    <div class="flex items-center space-x-4">
                        <a href="index.php?page=login" 
                           class="<?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-600 hover:text-indigo-600' ?> transition font-medium">
                            Connexion
                        </a>
                        <a href="index.php?page=register" 
                           class="gradient-bg text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                            <i class="fas fa-user-plus mr-2"></i>Inscription
                        </a>
                    </div>
                <?php else: ?>
                    <div class="relative">
                        <button onclick="toggleDropdown()" class="flex items-center space-x-2 focus:outline-none group">
                            <?php if ($photo_exists && $profile_photo_url): ?>
                                <img src="/contactbook/<?= $profile_photo_url ?>" class="w-9 h-9 rounded-full border-2 border-indigo-200 object-cover">
                            <?php else: ?>
                                <img src="<?= $avatar_url ?>" class="w-9 h-9 rounded-full border-2 border-indigo-200 group-hover:border-indigo-400 transition">
                            <?php endif; ?>
                            <span class="<?= ($settings['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700' ?> hidden sm:block">
                                <?= htmlspecialchars($user_prenom ?: $user_nom_complet) ?>
                            </span>
                            <i class="fas fa-chevron-down text-sm transition-transform <?= ($settings['theme'] === 'dark') ? 'text-gray-400' : 'text-gray-500' ?>" id="dropdownIcon"></i>
                        </button>
                        
                        <div id="dropdownMenuDesktop" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 hidden z-50 border border-gray-100">
                            <a href="index.php?page=profile" class="block px-4 py-2 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition">
                                <i class="fas fa-user mr-2"></i>Mon profil
                            </a>
                            <hr class="my-2 border-gray-100">
                            <a href="index.php?page=logout" class="block px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Menu mobile déroulant -->
        <div id="mobileMenu" class="md:hidden hidden <?= ($settings['theme'] === 'dark') ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-100' ?> rounded-xl shadow-lg mt-2 py-4 px-4 border">
            <div class="flex flex-col space-y-3">
                
                <?php if ($isLoggedIn): ?>
                    <div class="flex items-center space-x-3 pb-3 border-b <?= ($settings['theme'] === 'dark') ? 'border-gray-700' : 'border-gray-100' ?> mb-2">
                        <?php if ($photo_exists && $profile_photo_url): ?>
                            <img src="/contactbook/<?= $profile_photo_url ?>" class="w-10 h-10 rounded-full border-2 border-indigo-200 object-cover">
                        <?php else: ?>
                            <img src="<?= $avatar_url_mobile ?>" class="w-10 h-10 rounded-full border-2 border-indigo-200">
                        <?php endif; ?>
                        <div>
                            <p class="font-semibold <?= ($settings['theme'] === 'dark') ? 'text-white' : 'text-gray-800' ?>">
                                <?= htmlspecialchars($user_nom_complet) ?>
                            </p>
                            <p class="text-xs <?= ($settings['theme'] === 'dark') ? 'text-gray-400' : 'text-gray-500' ?>">
                                <?= $total_contacts ?> contacts
                            </p>
                        </div>
                    </div>
                    
                    <a href="index.php?page=dashboard" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-700 hover:text-indigo-600' ?> py-2 transition">
                        <i class="fas fa-chart-pie w-5"></i><span>Dashboard</span>
                    </a>
                    <a href="index.php?page=contacts" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-700 hover:text-indigo-600' ?> py-2 transition">
                        <i class="fas fa-address-book w-5"></i><span>Contacts</span>
                    </a>
                    <a href="index.php?page=search" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-700 hover:text-indigo-600' ?> py-2 transition">
                        <i class="fas fa-search w-5"></i><span>Recherche</span>
                    </a>
                    <hr class="<?= ($settings['theme'] === 'dark') ? 'border-gray-700' : 'border-gray-100' ?>">
                    <a href="index.php?page=profile" class="flex items-center space-x-2 text-indigo-600 font-medium py-2 transition">
                        <i class="fas fa-user w-5"></i><span>Mon profil</span>
                    </a>
                    <a href="index.php?page=logout" class="flex items-center space-x-2 text-red-600 hover:text-red-800 py-2 transition">
                        <i class="fas fa-sign-out-alt w-5"></i><span>Déconnexion</span>
                    </a>
                    
                <?php else: ?>
                    <a href="index.php?page=home" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-700 hover:text-indigo-600' ?> py-2 transition">
                        <i class="fas fa-home w-5"></i><span>Accueil</span>
                    </a>
                    <a href="index.php?page=cgu" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-700 hover:text-indigo-600' ?> py-2 transition">
                        <i class="fas fa-file-contract w-5"></i><span>CGU</span>
                    </a>
                    <a href="index.php?page=confidentialite" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-700 hover:text-indigo-600' ?> py-2 transition">
                        <i class="fas fa-lock w-5"></i><span>Confidentialité</span>
                    </a>
                    <hr class="<?= ($settings['theme'] === 'dark') ? 'border-gray-700' : 'border-gray-100' ?>">
                    <a href="index.php?page=login" class="flex items-center space-x-2 <?= ($settings['theme'] === 'dark') ? 'text-gray-300 hover:text-indigo-400' : 'text-gray-700 hover:text-indigo-600' ?> py-2 transition">
                        <i class="fas fa-sign-in-alt w-5"></i><span>Connexion</span>
                    </a>
                    <a href="index.php?page=register" class="flex items-center space-x-2 gradient-bg text-white py-3 rounded-xl justify-center transition">
                        <i class="fas fa-user-plus mr-2"></i><span>Inscription</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<script>
    function toggleDropdown() {
        const menu = document.getElementById('dropdownMenuDesktop');
        const icon = document.getElementById('dropdownIcon');
        if (menu) menu.classList.toggle('hidden');
        if (icon) icon.classList.toggle('rotate-180');
    }
    
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
        });
    }
    
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownMenuDesktop');
        const btn = event.target.closest('button');
        if (dropdown && !dropdown.classList.contains('hidden')) {
            const isToggleButton = btn && btn.getAttribute('onclick') && btn.getAttribute('onclick').includes('toggleDropdown');
            if (!isToggleButton) {
                dropdown.classList.add('hidden');
                const icon = document.getElementById('dropdownIcon');
                if (icon) icon.classList.remove('rotate-180');
            }
        }
        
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
    
    body.bg-gray-900 #dropdownMenuDesktop {
        background-color: #1f2937;
        border-color: #374151;
    }
    body.bg-gray-900 #dropdownMenuDesktop a {
        color: #e5e7eb;
    }
    body.bg-gray-900 #dropdownMenuDesktop a:hover {
        background-color: #374151;
    }
    body.bg-gray-900 #dropdownMenuDesktop hr {
        border-color: #374151;
    }
    body.bg-gray-900 #dropdownMenuDesktop .text-indigo-600 {
        color: #818cf8 !important;
    }
    body.bg-gray-900 #dropdownMenuDesktop .bg-indigo-50 {
        background-color: #374151 !important;
    }
</style>