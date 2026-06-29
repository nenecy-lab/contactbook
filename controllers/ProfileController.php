<?php
// controllers/ProfileController.php

require_once 'BaseController.php';

class ProfileController extends BaseController {
    
    public function index() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $settings = $this->getUserSettings();
        
        // Récupérer l'utilisateur avec les dernières données
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        // Mettre à jour la session avec les données fraîches
        if ($user) {
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_nom_famille'] = $user['nom'];
            $_SESSION['user_nom'] = $user['prenom'] . ' ' . $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['profile_photo'] = $user['profile_photo'];
        }
        
        // Compter les contacts
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM contacts WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $total_contacts = $stmt->fetchColumn();
        
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM contacts WHERE user_id = ? AND favori = 1");
        $stmt->execute([$user_id]);
        $total_favoris = $stmt->fetchColumn();
        
        $pending_count = getPendingShares($this->pdo, $_SESSION['user_email']);
        
        $this->render('profile/index.php', [
            'user' => $user,
            'total_contacts' => $total_contacts,
            'total_favoris' => $total_favoris,
            'settings' => $settings,
            'pending_count' => $pending_count
        ]);
    }
    
    public function update() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        
        if (empty($prenom) || empty($nom) || empty($email)) {
            setFlashMessage('error', 'Tous les champs sont requis');
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET prenom = ?, nom = ?, email = ? WHERE id = ?");
            if ($stmt->execute([$prenom, $nom, $email, $user_id])) {
                $_SESSION['user_prenom'] = $prenom;
                $_SESSION['user_nom_famille'] = $nom;
                $_SESSION['user_nom'] = $prenom . ' ' . $nom;
                $_SESSION['user_email'] = $email;
                setFlashMessage('success', 'Profil mis à jour avec succès');
            } else {
                setFlashMessage('error', 'Erreur lors de la mise à jour');
            }
        }
        
        redirect('index.php?page=profile');
    }
    
    public function updatePassword() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            setFlashMessage('password_error', 'Tous les champs sont requis');
        } elseif ($new_password !== $confirm_password) {
            setFlashMessage('password_error', 'Les nouveaux mots de passe ne correspondent pas');
        } elseif (strlen($new_password) < 6) {
            setFlashMessage('password_error', 'Le mot de passe doit contenir au moins 6 caractères');
        } else {
            $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user_data = $stmt->fetch();
            
            if (password_verify($current_password, $user_data['password'])) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($stmt->execute([$hashed_password, $user_id])) {
                    setFlashMessage('password_success', 'Mot de passe mis à jour avec succès');
                } else {
                    setFlashMessage('password_error', 'Erreur lors de la mise à jour');
                }
            } else {
                setFlashMessage('password_error', 'Mot de passe actuel incorrect');
            }
        }
        
        redirect('index.php?page=profile');
    }
    
    public function updateSettings() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $theme = $_POST['theme'] ?? 'light';
        $items_par_page = (int)($_POST['items_par_page'] ?? 20);
        
        $stmt = $this->pdo->prepare("SELECT id FROM user_settings WHERE user_id = ?");
        $stmt->execute([$user_id]);
        
        if ($stmt->fetch()) {
            $stmt = $this->pdo->prepare("UPDATE user_settings SET theme = ?, items_par_page = ? WHERE user_id = ?");
            $stmt->execute([$theme, $items_par_page, $user_id]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO user_settings (user_id, theme, items_par_page) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $theme, $items_par_page]);
        }
        
        setFlashMessage('settings_success', 'Paramètres mis à jour avec succès');
        redirect('index.php?page=profile');
    }
    
    public function deleteAccount() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $confirm_text = $_POST['confirm_delete'] ?? '';
        $password = $_POST['password_confirm'] ?? '';
        
        if ($confirm_text !== 'SUPPRIMER') {
            setFlashMessage('delete_error', 'Veuillez taper SUPPRIMER pour confirmer la suppression');
            redirect('index.php?page=profile');
        }
        
        $stmt = $this->pdo->prepare("SELECT password, profile_photo FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_data = $stmt->fetch();
        
        if (!password_verify($password, $user_data['password'])) {
            setFlashMessage('delete_error', 'Mot de passe incorrect');
            redirect('index.php?page=profile');
        }
        
        // Supprimer la photo de profil
        if ($user_data['profile_photo'] && file_exists('uploads/profile_photos/' . $user_data['profile_photo'])) {
            unlink('uploads/profile_photos/' . $user_data['profile_photo']);
        }
        
        // Supprimer les photos des contacts
        $stmt = $this->pdo->prepare("SELECT photo FROM contacts WHERE user_id = ? AND photo IS NOT NULL");
        $stmt->execute([$user_id]);
        $contact_photos = $stmt->fetchAll();
        foreach ($contact_photos as $contact_photo) {
            if ($contact_photo['photo'] && file_exists('uploads/contact_photos/' . $contact_photo['photo'])) {
                unlink('uploads/contact_photos/' . $contact_photo['photo']);
            }
        }
        
        // Supprimer l'utilisateur
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        
        session_destroy();
        redirect('index.php');
    }
}
?>