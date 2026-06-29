<?php
// views/pages/home.php

$pageTitle = "Accueil";
$isLoggedIn = $isLoggedIn ?? false;
$user_data = $user_data ?? null;
$settings = $settings ?? ['theme' => 'light'];

$user_prenom = isset($user_data) ? $user_data['prenom'] : '';
$user_nom = isset($user_data) ? $user_data['nom'] : '';
$user_nom_complet = trim($user_prenom . ' ' . $user_nom);
$profile_photo = isset($user_data) ? $user_data['profile_photo'] : null;
$profile_photo_url = $profile_photo ? 'uploads/profile_photos/' . $profile_photo : null;
$photo_exists = $profile_photo_url && file_exists($profile_photo_url);

$clean_name = preg_replace('/[^\p{L}\s]/u', '', $user_nom_complet ?: 'Utilisateur');
$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($clean_name) . "&background=6366f1&color=fff&size=36";
?>

<!-- Hero Section -->
<section id="accueil" class="pt-24 pb-16 md:pt-32 md:pb-24">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 fade-in">
                <h1 class="text-4xl md:text-6xl font-bold text-gray-800 leading-tight mb-6">
                    Gérez vos contacts <br>
                    <span class="text-blue-600">en toute simplicité</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    L'application moderne pour gérer votre carnet d'adresses. 
                    Accédez à vos contacts partout, synchronisez vos appareils 
                    et restez organisé.
                </p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <?php if ($isLoggedIn): ?>
                        <a href="index.php?page=contacts" class="gradient-bg text-white px-8 py-4 rounded-lg text-center font-semibold hover-scale shadow-lg">
                            <i class="fas fa-address-book mr-2"></i>
                            Voir mes contacts
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=register" class="gradient-bg text-white px-8 py-4 rounded-lg text-center font-semibold hover-scale shadow-lg">
                            <i class="fas fa-rocket mr-2"></i>
                            Commencer gratuitement
                        </a>
                    <?php endif; ?>
                </div>
                
            </div>
            
            <div class="md:w-1/2 mt-12 md:mt-0 animate-float">
                <img src="IMG/DashboardPreview.png" 
                     alt="Dashboard preview" 
                     class="rounded-lg shadow-2xl">
            </div>
        </div>
    </div>
</section>

<!-- Fonctionnalités -->
<section id="fonctionnalites" class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">
                Fonctionnalités <span class="text-blue-600">puissantes</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Tout ce dont vous avez besoin pour gérer vos contacts efficacement
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="p-6 bg-white rounded-xl shadow-lg hover-scale cursor-pointer">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-plus-circle text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Ajout rapide</h3>
                <p class="text-gray-600">Ajoutez des contacts en quelques secondes avec notre formulaire intuitif</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="p-6 bg-white rounded-xl shadow-lg hover-scale cursor-pointer">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-search text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Recherche avancée</h3>
                <p class="text-gray-600">Trouvez n'importe quel contact instantanément par nom ou email</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="p-6 bg-white rounded-xl shadow-lg hover-scale cursor-pointer">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-sync-alt text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Synchronisation</h3>
                <p class="text-gray-600">Accédez à vos contacts sur tous vos appareils</p>
            </div>
            
            <!-- Feature 4 -->
            <div class="p-6 bg-white rounded-xl shadow-lg hover-scale cursor-pointer">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-file-export text-3xl text-red-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Export CSV</h3>
                <p class="text-gray-600">Exportez vos contacts en CSV pour les utiliser ailleurs</p>
            </div>
        </div>
    </div>
</section>

<!-- Comment ça marche -->
<section id="comment-ca-marche" class="py-20 gradient-bg">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-4xl font-bold text-white mb-4">
                Comment ça <span class="text-yellow-300">marche</span>
            </h2>
            <p class="text-xl text-white opacity-90 max-w-2xl mx-auto">
                3 étapes simples pour gérer tous vos contacts
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Étape 1 -->
            <div class="text-center fade-in">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl">
                    <span class="text-4xl font-bold text-blue-600">1</span>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-3">Créez un compte</h3>
                <p class="text-white opacity-90">Inscrivez-vous gratuitement en quelques clics</p>
            </div>
            
            <!-- Étape 2 -->
            <div class="text-center fade-in" style="animation-delay: 0.2s;">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl">
                    <span class="text-4xl font-bold text-blue-600">2</span>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-3">Ajoutez vos contacts</h3>
                <p class="text-white opacity-90">Importez ou ajoutez vos contacts manuellement</p>
            </div>
            
            <!-- Étape 3 -->
            <div class="text-center fade-in" style="animation-delay: 0.4s;">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl">
                    <span class="text-4xl font-bold text-blue-600">3</span>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-3">Gérez et organisez</h3>
                <p class="text-white opacity-90">Modifiez, recherchez et exportez facilement</p>
            </div>
        </div>
    </div>
</section>

<footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i class="fas fa-address-book text-3xl text-blue-600"></i>
                    <span class="text-2xl font-bold">Contact<span class="text-blue-600">Book</span></span>
                </div>
                <p class="text-gray-400">Gérez vos contacts simplement et efficacement.</p>
            </div>
            
            <div>
                <h4 class="font-semibold mb-4">Liens rapides</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#accueil" class="hover:text-white transition">Accueil</a></li>
                    <li><a href="#fonctionnalites" class="hover:text-white transition">Fonctionnalités</a></li>
                    <li><a href="#comment-ca-marche" class="hover:text-white transition">Comment ça marche</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold mb-4">Légal</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="index.php?page=confidentialite" class="hover:text-white transition">Politique de confidentialité</a></li>
                    <li><a href="index.php?page=cgu" class="hover:text-white transition">CGU</a></li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; 2026 ContactBook. Tous droits réservés.</p>
        </div>
    </div>
</footer>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    * {
        font-family: 'Poppins', sans-serif;
    }
    
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .hover-scale {
        transition: transform 0.3s ease;
    }
    
    .hover-scale:hover {
        transform: scale(1.05);
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .fade-in {
        animation: fadeIn 1s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Style pour le mode sombre */
    body.bg-gray-900 .bg-white {
        background-color: #1f2937 !important;
    }
    
    body.bg-gray-900 .text-gray-800 {
        color: #f3f4f6 !important;
    }
    
    body.bg-gray-900 .text-gray-600 {
        color: #d1d5db !important;
    }
    
    body.bg-gray-900 .bg-blue-100,
    body.bg-gray-900 .bg-green-100,
    body.bg-gray-900 .bg-purple-100,
    body.bg-gray-900 .bg-red-100 {
        background-color: #374151 !important;
    }
    
    body.bg-gray-900 .text-blue-600,
    body.bg-gray-900 .text-green-600,
    body.bg-gray-900 .text-purple-600,
    body.bg-gray-900 .text-red-600 {
        color: #818cf8 !important;
    }
    
    body.bg-gray-900 .shadow-lg {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3) !important;
    }
</style>