<?php
// views/auth/register.php

$error = $error ?? '';
$pageTitle = "Inscription";

$prenom_value = htmlspecialchars($_POST['prenom'] ?? '');
$nom_value = htmlspecialchars($_POST['nom'] ?? '');
$email_value = htmlspecialchars($_POST['email'] ?? '');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - ContactBook</title>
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
        
        .card-register {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .card-register:hover {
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
        
        .password-strength {
            height: 4px;
            transition: all 0.3s ease;
        }
        
        .strength-bar {
            transition: width 0.3s ease;
        }
        
        .benefit-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .benefit-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }
        
        .plan-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .plan-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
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
            <div class="card-register bg-white rounded-3xl shadow-2xl p-8 md:p-10 animate-fade-in">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 gradient-bg rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                        <i class="fas fa-user-plus text-white text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Inscription</h2>
                    <p class="text-gray-500">Créez votre compte gratuitement</p>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span class="text-sm"><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="input-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Prénom</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="prenom" required value="<?= $prenom_value ?>"
                                       class="w-full pl-12 pr-4 py-3.5 border border-gray-200 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                                       placeholder="Jean">
                            </div>
                        </div>
                        <div class="input-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nom</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="nom" required value="<?= $nom_value ?>"
                                       class="w-full pl-12 pr-4 py-3.5 border border-gray-200 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                                       placeholder="Dupont">
                            </div>
                        </div>
                    </div>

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
                                   placeholder="••••••••" onkeyup="checkPasswordStrength()">
                            <button type="button" onclick="togglePassword('password', 'togglePasswordIcon')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-indigo-600 transition">
                                <i class="fas fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <div class="password-strength w-full bg-gray-200 rounded-full overflow-hidden">
                                <div class="strength-bar h-full transition-all" id="strengthBar" style="width: 0%;"></div>
                            </div>
                            <p class="text-xs mt-1" id="strengthText"></p>
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmer le mot de passe</label>
                        <div class="relative">
                            <i class="fas fa-check-circle absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="password" name="confirm_password" required id="confirm_password"
                                   class="w-full pl-12 pr-12 py-3.5 border border-gray-200 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                                   placeholder="••••••••" onkeyup="checkPasswordMatch()">
                            <button type="button" onclick="togglePassword('confirm_password', 'toggleConfirmIcon')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-indigo-600 transition">
                                <i class="fas fa-eye" id="toggleConfirmIcon"></i>
                            </button>
                        </div>
                        <p class="text-xs mt-1 text-red-500 hidden" id="matchError">Les mots de passe ne correspondent pas</p>
                    </div>

                    <!-- Avertissement -->
                    <div class="bg-amber-50 rounded-xl p-4 border border-amber-100">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="warning_confirmed" required class="mt-1 w-4 h-4 rounded border-amber-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-sm text-amber-800">
                                <strong>⚠️ Information importante</strong><br>
                                <span class="text-xs">Aucun système de récupération de mot de passe n'existe. Conservez-le précieusement !</span>
                            </span>
                        </label>
                    </div>

                    <!-- Conditions -->
                    <div class="flex items-center">
                        <input type="checkbox" name="terms" required class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <label class="ml-2 text-sm text-gray-600">
                            J'accepte les <a href="index.php?page=cgu" class="text-indigo-600 hover:underline">conditions d'utilisation</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-gradient w-full text-white py-3.5 rounded-xl font-semibold transition">
                        <i class="fas fa-arrow-right mr-2"></i>
                        Créer mon compte
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-gray-500 text-sm">
                        Déjà un compte ? 
                        <a href="index.php?page=login" class="text-indigo-600 font-semibold hover:underline">Se connecter</a>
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
                            <div class="absolute inset-0 rounded-full bg-purple-500/30 blur-xl animate-pulse"></div>
                            <div class="w-24 h-24 gradient-bg rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-2xl relative">
                                <i class="fas fa-rocket text-white text-4xl"></i>
                                <div class="absolute -top-2 -right-2 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-[10px] font-bold animate-pulse">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-2">Rejoignez <span class="text-yellow-400">l'aventure</span></h2>
                        <p class="text-white/70 text-sm">Commencez à gérer vos contacts dès maintenant</p>
                    </div>
                    
                    <!-- Forfaits / Plans -->
                    <div class="grid grid-cols-2 gap-3 mb-8">
                        <div class="plan-card rounded-xl p-3 text-center">
                            <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-infinity text-green-400 text-lg"></i>
                            </div>
                            <div class="text-lg font-bold text-white">Gratuit</div>
                            <p class="text-white/50 text-xs">À vie</p>
                        </div>
                        <div class="plan-card rounded-xl p-3 text-center">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-cloud-upload-alt text-blue-400 text-lg"></i>
                            </div>
                            <div class="text-lg font-bold text-white">Illimité</div>
                            <p class="text-white/50 text-xs">Contacts</p>
                        </div>
                    </div>
                    
                    <!-- Liste des bénéfices -->
                    <div class="space-y-3 mb-8">
                        <h3 class="text-white font-semibold text-sm uppercase tracking-wider flex items-center gap-2">
                            <i class="fas fa-gift text-yellow-400 text-xs"></i>
                            Ce que vous gagnez
                        </h3>
                        <div class="benefit-card rounded-xl p-3 flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-infinity text-green-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold text-sm">Gratuit à vie</p>
                                <p class="text-white/50 text-xs">Sans aucun frais, sans abonnement</p>
                            </div>
                        </div>
                        <div class="benefit-card rounded-xl p-3 flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-shield-alt text-blue-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold text-sm">Sécurité maximale</p>
                                <p class="text-white/50 text-xs">Données cryptées de bout en bout</p>
                            </div>
                        </div>
                        <div class="benefit-card rounded-xl p-3 flex items-center gap-3">
                            <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-sync-alt text-purple-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold text-sm">Synchronisation</p>
                                <p class="text-white/50 text-xs">Multi-appareils en temps réel</p>
                            </div>
                        </div>
                        <div class="benefit-card rounded-xl p-3 flex items-center gap-3">
                            <div class="w-8 h-8 bg-orange-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-headset text-orange-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold text-sm">Support réactif</p>
                                <p class="text-white/50 text-xs">Assistance disponible 7j/7</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- SECTION ATTENTION -->
                    <div class="mt-4 space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="w-1 h-6 bg-yellow-500 rounded-full"></div>
                            <p class="text-xs font-semibold text-yellow-400 uppercase tracking-wider">📌 À retenir</p>
                        </div>
                        
                        <div class="bg-yellow-500/10 rounded-xl p-4 border border-yellow-500/30">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-yellow-500/20 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-save text-yellow-400 text-sm"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-yellow-300 mb-1">Conservez votre mot de passe</p>
                                    <p class="text-xs text-yellow-200/80 leading-relaxed">
                                        Aucun système de récupération n'est disponible. 
                                        <strong class="text-yellow-300">Notez-le dans un endroit sûr !</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 bg-white/5 rounded-xl">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-database text-cyan-400 text-xs"></i>
                                <span class="text-[11px] text-white/60">Sauvegarde cloud</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-mobile-alt text-purple-400 text-xs"></i>
                                <span class="text-[11px] text-white/60">Accès mobile</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-chart-line text-green-400 text-xs"></i>
                                <span class="text-[11px] text-white/60">Statistiques</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        
        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]+/)) strength++;
        if (password.match(/[A-Z]+/)) strength++;
        if (password.match(/[0-9]+/)) strength++;
        if (password.match(/[$@#&!]+/)) strength++;
        
        const colors = ['#ef4444', '#f59e0b', '#eab308', '#3b82f6', '#10b981'];
        const texts = ['Très faible', 'Faible', 'Moyen', 'Bon', 'Fort'];
        
        let index = Math.min(Math.floor(strength / 2), 4);
        let percentage = (index + 1) * 20;
        
        strengthBar.style.width = percentage + '%';
        strengthBar.style.backgroundColor = colors[index];
        strengthText.textContent = texts[index];
        strengthText.className = `text-xs mt-1 text-${['red', 'orange', 'yellow', 'blue', 'green'][index]}-600`;
    }

    function checkPasswordMatch() {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        const matchError = document.getElementById('matchError');
        
        if (confirm.length > 0 && password !== confirm) {
            matchError.classList.remove('hidden');
        } else {
            matchError.classList.add('hidden');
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
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>

</body>
</html>