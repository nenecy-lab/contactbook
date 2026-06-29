<?php
// includes/upload_profile_photo.php
session_start();
require_once __DIR__ . '/../config/database.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Upload de photo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_photo'])) {
    $file = $_FILES['profile_photo'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
    $max_size = 2 * 1024 * 1024;
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors du téléchargement']);
        exit();
    }
    
    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Format non autorisé. Utilisez JPG, PNG, GIF ou WEBP']);
        exit();
    }
    
    if ($file['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => 'Le fichier ne doit pas dépasser 2MB']);
        exit();
    }
    
    // Créer le dossier
    $upload_dir = dirname(__DIR__) . '/uploads/profile_photos/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Générer un nom unique
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'user_' . $user_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Supprimer l'ancienne photo
        $stmt = $pdo->prepare("SELECT profile_photo FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $old_photo = $stmt->fetchColumn();
        
        if ($old_photo && file_exists($upload_dir . $old_photo)) {
            unlink($upload_dir . $old_photo);
        }
        
        // Mettre à jour la BDD
        $stmt = $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
        $stmt->execute([$filename, $user_id]);
        
        // Mettre à jour la session
        $_SESSION['profile_photo'] = $filename;
        
        echo json_encode([
            'success' => true, 
            'message' => 'Photo mise à jour avec succès',
            'photo_url' => 'uploads/profile_photos/' . $filename
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
    }
    exit();
}

// Suppression de photo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_photo'])) {
    $upload_dir = dirname(__DIR__) . '/uploads/profile_photos/';
    
    $stmt = $pdo->prepare("SELECT profile_photo FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $photo = $stmt->fetchColumn();
    
    if ($photo) {
        $filepath = $upload_dir . $photo;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        $stmt = $pdo->prepare("UPDATE users SET profile_photo = NULL WHERE id = ?");
        $stmt->execute([$user_id]);
        unset($_SESSION['profile_photo']);
        
        echo json_encode(['success' => true, 'message' => 'Photo supprimée']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune photo à supprimer']);
    }
    exit();
}
?>