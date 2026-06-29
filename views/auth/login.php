<?php
// views/auth/login.php

$error = $error ?? '';
$pageTitle = "Connexion";
$email_value = htmlspecialchars($_POST['email'] ?? '');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - ContactBook</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        }
        
        .input-group {
            transition: all 0.3s ease;
        }
        
        .input-group:focus-within {
            transform: translateY(-2px);
        }
        
        .card-login {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .card-login:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.2);
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
        }
        
        .circle-bg {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            z-index: -1;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-3px);
        }
        
        .feature-list li {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 0.75rem;
        }
        
        .feature-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #fbbf24;
            font-weight: bold;
        }
        
        .pulse-ring {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            animation: pulse-ring 2s ease-out infinite;
        }
        
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 0.5; }
            100% { transform: scale(1.5); opacity: 0; }
        }
    </style>
</head>
<body class="relative min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 overflow-x-hidden">

<!-- Cercles décoratifs -->
<div class="circle-bg w-96 h-96 -top-48 -left-48"></div>
<div class="circle-bg w-80 h-80 -bottom-40 -right-40"></div>
<div class="circle-bg w-64 h-64 top-1/2 right-20"></div>

<!-- Barre de navigation simplifiée -->
<nav class="bg-white/80 backdrop-blur-md fixed w-full z-50 top-0 border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="index.php" class="flex items-center space-x-2 group">
                <div class="w-9 h-9 gradient-bg rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg transition">
                    <i class="fas fa-address-book text-white text-lg"></i>
                </div>
                <span class="text-xl font-bold text-gray-800">Contact<span class="gradient-text">Book</span></span>
            </a>
            
            <a href="index.php" class="flex items-center space-x-2 text-gray-500 hover:text-indigo-600 transition group">
                <i class="fas fa-arrow-left text-sm group-hover:-translate-x-1 transition"></i>
                <span class="text-sm font-medium">Retour à l'accueil</span>
            </a>
        </div>
    </div>
</nav>

<!-- Contenu principal -->
<div class="min-h-screen flex items-center justify-center pt-20 pb-12 px-4">
    <div class="max-w-6xl w-full mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            
            <!-- Colonne gauche - Formulaire -->
            <div class="card-login bg-white rounded-3xl shadow-2xl p-8 md:p-10 animate-fade-in">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 gradient-bg rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                        <i class="fas fa-lock text-white text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Connexion</h2>
                    <p class="text-gray-500">Accédez à votre carnet d'adresses</p>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span class="text-sm"><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse email</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="email" name="email" required value="<?= $email_value ?>"
                                   class="w-full pl-12 pr-4 py-3.5 border border-gray-200 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                                   placeholder="exemple@email.com">
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
                        <div class="relative">
                            <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="password" name="password" required id="password"
                                   class="w-full pl-12 pr-12 py-3.5 border border-gray-200 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                                   placeholder="••••••••">
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-indigo-600 transition">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-600">Se souvenir de moi</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-gradient w-full text-white py-3.5 rounded-xl font-semibold transition">
                        <i class="fas fa-arrow-right mr-2"></i>
                        Se connecter
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-gray-500 text-sm">
                        Pas encore de compte ? 
                        <a href="index.php?page=register" class="text-indigo-600 font-semibold hover:underline">Créer un compte</a>
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-400 flex items-center justify-center gap-2">
                        <i class="fas fa-shield-alt"></i>
                        <span>Connexion sécurisée</span>
                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                        <i class="fas fa-lock"></i>
                        <span>Données cryptées</span>
                    </p>
                </div>
            </div>

            <!-- Colonne droite - Hero Section DÉVELOPPÉE -->
            <div class="hero-gradient rounded-3xl shadow-2xl overflow-hidden animate-fadein-right relative">
                <!-- Effet de brillance -->
                <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent pointer-events-none"></div>
                
                <!-- Contenu principal -->
                <div class="p-8 md:p-10 h-full flex flex-col justify-between relative z-10">
                    
                    <!-- En-tête avec icône animée -->
                    <div class="text-center mb-8">
                        <div class="relative inline-block">
                            <div class="absolute inset-0 rounded-full bg-blue-500/30 blur-xl animate-pulse"></div>
                            <div class="w-24 h-24 gradient-bg rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-2xl relative">
                                <i class="fas fa-address-book text-white text-4xl"></i>
                                <div class="absolute -top-2 -right-2 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-[10px] font-bold animate-pulse">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-2">Bienvenue sur <span class="text-yellow-400">ContactBook</span></h2>
                        <p class="text-white/70 text-sm">La solution moderne pour gérer vos contacts</p>
                    </div>
                    
                    <!-- Liste des fonctionnalités -->
                    <div class="space-y-4 mb-8">
                        <h3 class="text-white font-semibold text-sm uppercase tracking-wider flex items-center gap-2">
                            <i class="fas fa-star text-yellow-400 text-xs"></i>
                            Ce qui vous attend
                        </h3>
                        <ul class="feature-list text-white/80 text-sm space-y-3">
                            <li class="flex items-start gap-3">
                                <i class="fas fa-shield-alt text-green-400 text-sm mt-0.5"></i>
                                <span>Sécurité maximale avec chiffrement de bout en bout</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-sync-alt text-blue-400 text-sm mt-0.5"></i>
                                <span>Synchronisation automatique sur tous vos appareils</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-cloud-upload-alt text-purple-400 text-sm mt-0.5"></i>
                                <span>Sauvegarde cloud pour ne plus perdre vos données</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-search text-cyan-400 text-sm mt-0.5"></i>
                                <span>Recherche avancée pour trouver vos contacts en un clin d'œil</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-file-export text-orange-400 text-sm mt-0.5"></i>
                                <span>Export CSV pour utiliser vos contacts où vous voulez</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- SECTION ATTENTION -->
                    <div class="mt-4 space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="w-1 h-6 bg-red-500 rounded-full"></div>
                            <p class="text-xs font-semibold text-red-400 uppercase tracking-wider">⚠️ Attention importante</p>
                        </div>
                        
                        <div class="bg-red-500/10 rounded-xl p-4 border border-red-500/30">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-red-500/20 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-exclamation-triangle text-red-400 text-sm"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-red-300 mb-1">Aucune récupération possible</p>
                                    <p class="text-xs text-red-200/80 leading-relaxed">
                                        ContactBook ne propose <strong class="text-red-300">aucun système de réinitialisation de mot de passe</strong>. 
                                        Conservez précieusement vos identifiants.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 bg-white/5 rounded-xl">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-lock text-green-400 text-xs"></i>
                                <span class="text-[11px] text-white/60">Sécurité renforcée</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-key text-blue-400 text-xs"></i>
                                <span class="text-[11px] text-white/60">Authentification forte</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-shield-alt text-purple-400 text-xs"></i>
                                <span class="text-[11px] text-white/60">Protection avancée</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

<style>
    .animate-fadein-right {
        animation: fadeInRight 0.6s ease-out;
    }
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>

</body>
</html>