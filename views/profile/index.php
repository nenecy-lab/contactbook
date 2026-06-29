<?php
// views/profile/index.php

$pageTitle = "Mon profil";

$user = $user ?? [];
$total_contacts = $total_contacts ?? 0;
$total_favoris = $total_favoris ?? 0;
$settings = $settings ?? ['theme' => 'light'];

// Récupération de la photo de profil
$profile_photo = $user['profile_photo'] ?? null;
$profile_photo_url = '';
$photo_exists = false;

if ($profile_photo) {
    // Vérifier si le fichier existe physiquement
    $full_path = __DIR__ . '/../../uploads/profile_photos/' . $profile_photo;
    if (file_exists($full_path)) {
        $photo_exists = true;
        $profile_photo_url = '/contactbookCopie/uploads/profile_photos/' . $profile_photo;
    }
}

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

// Récupérer les messages flash
$flash_message = getFlashMessage();
$success_message = '';
$error_message = '';
$password_success = '';
$password_error = '';
$settings_success = '';
$delete_error = '';

if ($flash_message) {
    switch ($flash_message['type']) {
        case 'success':
            $success_message = $flash_message['text'];
            break;
        case 'error':
            $error_message = $flash_message['text'];
            break;
        case 'password_success':
            $password_success = $flash_message['text'];
            break;
        case 'password_error':
            $password_error = $flash_message['text'];
            break;
        case 'settings_success':
            $settings_success = $flash_message['text'];
            break;
        case 'delete_error':
            $delete_error = $flash_message['text'];
            break;
    }
}
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
            <i class="fas fa-user-circle text-indigo-600 mr-2"></i>
            Mon profil
        </h1>
        <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
            Gérez vos informations personnelles et préférences
        </p>
    </div>

    <!-- Messages flash -->
    <?php if ($success_message): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl flex items-center">
            <i class="fas fa-check-circle mr-3 text-green-500"></i>
            <span><?= htmlspecialchars($success_message) ?></span>
        </div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl flex items-center">
            <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
            <span><?= htmlspecialchars($error_message) ?></span>
        </div>
    <?php endif; ?>

    <div class="space-y-6">
        <!-- Carte de profil avec photo -->
        <div class="bg-white rounded-2xl shadow-sm p-6 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <div class="flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6 mb-6">
                <!-- Photo de profil -->
                <div class="relative group">
                    <?php if ($photo_exists && $profile_photo_url): ?>
                        <img src="<?= $profile_photo_url ?>" 
                             alt="Photo de profil" 
                             class="w-28 h-28 rounded-full object-cover border-4 border-indigo-200"
                             id="profilePhotoPreview">
                    <?php else: ?>
                        <div class="w-28 h-28 gradient-bg rounded-full flex items-center justify-center">
                            <span class="text-white text-3xl font-bold">
                                <?= htmlspecialchars(getInitialsFromNames($user['prenom'] ?? '', $user['nom'] ?? '')) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Overlay pour modifier la photo -->
                    <div onclick="document.getElementById('profilePhotoInput').click()" 
                         class="absolute bottom-0 right-0 bg-indigo-600 rounded-full w-8 h-8 flex items-center justify-center cursor-pointer hover:bg-indigo-700 transition shadow-lg">
                        <i class="fas fa-camera text-white text-sm"></i>
                    </div>
                    
                    <!-- Input file caché -->
                    <input type="file" id="profilePhotoInput" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" style="display: none;">
                    
                    <!-- Bouton supprimer photo (visible seulement si une photo existe) -->
                    <?php if ($photo_exists): ?>
                    <button onclick="deleteProfilePhoto()" 
                            class="absolute -top-2 -right-2 bg-red-500 rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition shadow-lg">
                        <i class="fas fa-trash text-white text-xs"></i>
                    </button>
                    <?php endif; ?>
                </div>
                
                <div class="text-center md:text-left flex-1">
                    <h2 class="text-2xl font-bold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">
                        <?= htmlspecialchars($user['prenom'] ?? '') ?> <?= htmlspecialchars($user['nom'] ?? '') ?>
                    </h2>
                    <p class="<?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">
                        <i class="fas fa-envelope mr-2"></i><?= htmlspecialchars($user['email'] ?? '') ?>
                    </p>
                    <p class="text-sm text-indigo-600 mt-1">
                        <i class="fas fa-calendar-alt mr-1"></i>Membre depuis 
                        <?= date('F Y', strtotime($user['created_at'] ?? 'now')) ?>
                    </p>
                </div>
                
                <button onclick="openEditProfileModal()" class="gradient-bg text-white px-6 py-2 rounded-xl font-semibold hover:shadow-lg transition">
                    <i class="fas fa-edit mr-2"></i>Modifier le profil
                </button>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-200' ?>">
                <div class="text-center">
                    <p class="text-2xl font-bold text-indigo-600"><?= $total_contacts ?></p>
                    <p class="text-sm <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">Contacts</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-yellow-500"><?= $total_favoris ?></p>
                    <p class="text-sm <?= $settings['theme'] === 'dark' ? 'text-gray-400' : 'text-gray-500' ?>">Favoris</p>
                </div>
            </div>
        </div>

        <!-- Changement mot de passe -->
        <div class="bg-white rounded-2xl shadow-sm p-6 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-4">
                <i class="fas fa-lock text-indigo-600 mr-2"></i>Changer le mot de passe
            </h3>
            <?php if ($password_success): ?>
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?= htmlspecialchars($password_success) ?></div>
            <?php endif; ?>
            <?php if ($password_error): ?>
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg"><?= htmlspecialchars($password_error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?page=profile&action=update_password" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Mot de passe actuel</label>
                    <input type="password" name="current_password" required 
                           class="w-full px-4 py-3 rounded-xl border <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-200 bg-white' ?> focus:outline-none focus:border-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Nouveau mot de passe</label>
                    <input type="password" name="new_password" required 
                           class="w-full px-4 py-3 rounded-xl border <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-200 bg-white' ?> focus:outline-none focus:border-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Confirmer</label>
                    <input type="password" name="confirm_password" required 
                           class="w-full px-4 py-3 rounded-xl border <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-200 bg-white' ?> focus:outline-none focus:border-indigo-400">
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                    Changer le mot de passe
                </button>
            </form>
        </div>

        <!-- Préférences -->
        <div class="bg-white rounded-2xl shadow-sm p-6 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?> mb-4">
                <i class="fas fa-palette text-indigo-600 mr-2"></i>Préférences
            </h3>
            <?php if ($settings_success): ?>
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?= htmlspecialchars($settings_success) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?page=profile&action=update_settings" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Thème</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center p-3 rounded-xl border cursor-pointer <?= ($settings['theme'] ?? 'light') === 'light' ? 'bg-indigo-50 border-indigo-400' : ($settings['theme'] === 'dark' ? 'border-gray-600' : 'border-gray-200') ?>">
                            <input type="radio" name="theme" value="light" <?= ($settings['theme'] ?? 'light') === 'light' ? 'checked' : '' ?> class="mr-3">
                            <i class="fas fa-sun text-yellow-500 mr-2"></i>Clair
                        </label>
                        <label class="flex items-center p-3 rounded-xl border cursor-pointer <?= ($settings['theme'] ?? 'light') === 'dark' ? 'bg-indigo-50 border-indigo-400' : ($settings['theme'] === 'dark' ? 'border-gray-600' : 'border-gray-200') ?>">
                            <input type="radio" name="theme" value="dark" <?= ($settings['theme'] ?? 'light') === 'dark' ? 'checked' : '' ?> class="mr-3">
                            <i class="fas fa-moon text-indigo-500 mr-2"></i>Sombre
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Éléments par page</label>
                    <select name="items_par_page" class="w-full px-4 py-3 rounded-xl border <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-200 bg-white' ?> focus:outline-none focus:border-indigo-400">
                        <option value="5" <?= ($settings['items_par_page'] ?? 20) == 5 ? 'selected' : '' ?>>5 éléments</option>
                        <option value="10" <?= ($settings['items_par_page'] ?? 20) == 10 ? 'selected' : '' ?>>10 éléments</option>
                        <option value="20" <?= ($settings['items_par_page'] ?? 20) == 20 ? 'selected' : '' ?>>20 éléments</option>
                        <option value="50" <?= ($settings['items_par_page'] ?? 20) == 50 ? 'selected' : '' ?>>50 éléments</option>
                        <option value="100" <?= ($settings['items_par_page'] ?? 20) == 100 ? 'selected' : '' ?>>100 éléments</option>
                    </select>
                </div>
                <button type="submit" class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition">
                    Enregistrer
                </button>
            </form>
        </div>

        <!-- Suppression du compte -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border-2 border-red-300 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
            <h3 class="text-xl font-semibold text-red-600 mb-4">
                <i class="fas fa-exclamation-triangle mr-2"></i>Zone de danger
            </h3>
            <?php if ($delete_error): ?>
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg"><?= htmlspecialchars($delete_error) ?></div>
            <?php endif; ?>
            <div class="bg-red-50 rounded-xl p-4 <?= $settings['theme'] === 'dark' ? 'bg-red-900' : 'bg-red-50' ?>">
                <p class="text-sm text-red-600 mb-3"><strong>⚠️ Attention : Cette action est irréversible !</strong></p>
                <ul class="text-sm text-red-600 list-disc list-inside mb-4 space-y-1">
                    <li>Suppression définitive de tous vos contacts</li>
                    <li>Suppression de vos photos</li>
                    <li>Perte de vos préférences</li>
                </ul>
                <button onclick="openDeleteModal()" class="bg-red-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-red-700 transition w-full flex items-center justify-center gap-2">
                    <i class="fas fa-trash-alt"></i> Supprimer mon compte
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal modification profil -->
<div id="editProfileModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="p-6 border-b <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-100' ?> flex justify-between items-center">
            <h3 class="text-xl font-semibold <?= $settings['theme'] === 'dark' ? 'text-white' : 'text-gray-800' ?>">Modifier le profil</h3>
            <button onclick="closeEditProfileModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form method="POST" action="index.php?page=profile&action=update" class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Prénom</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom'] ?? '') ?>" required 
                           class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-200 bg-white' ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Nom</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>" required 
                           class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-200 bg-white' ?>">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium <?= $settings['theme'] === 'dark' ? 'text-gray-300' : 'text-gray-700' ?> mb-2">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required 
                       class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-indigo-400 <?= $settings['theme'] === 'dark' ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-200 bg-white' ?>">
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="submit" class="flex-1 gradient-bg text-white py-3 rounded-xl font-semibold">Enregistrer</button>
                <button type="button" onclick="closeEditProfileModal()" class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-semibold">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal suppression compte -->
<div id="deleteAccountModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 <?= $settings['theme'] === 'dark' ? 'bg-gray-800' : 'bg-white' ?>">
        <div class="p-6 border-b <?= $settings['theme'] === 'dark' ? 'border-gray-700' : 'border-gray-100' ?> flex justify-between items-center">
            <h3 class="text-xl font-semibold text-red-600">Supprimer le compte</h3>
            <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form method="POST" action="index.php?page=profile&action=delete_account" class="p-6 space-y-4">
            <div class="bg-red-50 rounded-xl p-4 text-center <?= $settings['theme'] === 'dark' ? 'bg-red-900' : 'bg-red-50' ?>">
                <i class="fas fa-trash-alt text-red-500 text-4xl mb-2"></i>
                <p class="text-gray-700 font-semibold">Cette action est irréversible !</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tapez <strong class="text-red-600">"SUPPRIMER"</strong></label>
                <input type="text" name="confirm_delete" required 
                       class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-red-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                <input type="password" name="password_confirm" required 
                       class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-red-400">
            </div>
            <div class="flex space-x-3 pt-4">
                <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-xl font-semibold hover:bg-red-700">Supprimer</button>
                <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-semibold">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
// Gestion de la photo de profil
document.getElementById('profilePhotoInput')?.addEventListener('change', async function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    // Vérifier le type de fichier
    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        showNotification('Format non autorisé. Utilisez JPG, PNG, GIF ou WEBP', 'error');
        this.value = '';
        return;
    }
    
    // Vérifier la taille (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        showNotification('Le fichier ne doit pas dépasser 2MB', 'error');
        this.value = '';
        return;
    }
    
    const formData = new FormData();
    formData.append('profile_photo', file);
    
    // Afficher un indicateur de chargement sur l'overlay
    const overlay = document.querySelector('.photo-overlay');
    const originalHtml = overlay?.innerHTML;
    if (overlay) overlay.innerHTML = '<i class="fas fa-spinner fa-spin text-white text-sm"></i>';
    
    try {
        const response = await fetch('includes/upload_profile_photo.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            // Recharger la page pour mettre à jour l'affichage
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification(result.message, 'error');
            if (overlay) overlay.innerHTML = originalHtml;
        }
    } catch (error) {
        showNotification('Erreur de connexion', 'error');
        if (overlay) overlay.innerHTML = originalHtml;
    } finally {
        this.value = '';
    }
});

// Supprimer la photo de profil
async function deleteProfilePhoto() {
    if (!confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')) return;
    
    const formData = new FormData();
    formData.append('delete_photo', '1');
    
    try {
        const response = await fetch('includes/upload_profile_photo.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Erreur de connexion', 'error');
    }
}

function openEditProfileModal() {
    document.getElementById('editProfileModal').classList.remove('hidden');
    document.getElementById('editProfileModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeEditProfileModal() {
    document.getElementById('editProfileModal').classList.add('hidden');
    document.getElementById('editProfileModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

function openDeleteModal() {
    document.getElementById('deleteAccountModal').classList.remove('hidden');
    document.getElementById('deleteAccountModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteAccountModal').classList.add('hidden');
    document.getElementById('deleteAccountModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-20 right-4 px-6 py-3 rounded-xl shadow-lg z-50 animate-fade-in ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
    notification.innerHTML = `<div class="flex items-center"><i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i><span>${message}</span></div>`;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

// Fermer les modals en cliquant en dehors
document.getElementById('editProfileModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeEditProfileModal();
});
document.getElementById('deleteAccountModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

// Fermer avec Echap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditProfileModal();
        closeDeleteModal();
    }
});
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
* { font-family: 'Inter', sans-serif; }

.gradient-bg {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.profile-card {
    background: <?= $settings['theme'] === 'dark' ? '#2d3748' : 'white' ?>;
    border: 1px solid <?= $settings['theme'] === 'dark' ? '#4a5568' : '#e2e8f0' ?>;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.photo-overlay {
    position: absolute;
    bottom: 5px;
    right: 5px;
    background: #6366f1;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 2px solid white;
}

.photo-overlay:hover {
    transform: scale(1.1);
    background: #4f46e5;
}

.profile-photo-container {
    position: relative;
    display: inline-block;
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}

@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>