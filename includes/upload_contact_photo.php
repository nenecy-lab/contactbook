<?php
// includes/upload_contact_photo.php

session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['contact_photo'])) {
    $file = $_FILES['contact_photo'];
    $contact_id = $_POST['contact_id'] ?? 0;
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
    $max_size = 2 * 1024 * 1024;
    
    if ($contact_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de contact invalide']);
        exit();
    }
    
    $stmt = $pdo->prepare("SELECT id, photo FROM contacts WHERE id = ? AND user_id = ?");
    $stmt->execute([$contact_id, $user_id]);
    $contact = $stmt->fetch();
    
    if (!$contact) {
        echo json_encode(['success' => false, 'message' => 'Contact non trouvé']);
        exit();
    }
    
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
    
    $upload_dir = dirname(__DIR__) . '/uploads/contact_photos/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'contact_' . $contact_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        if ($contact['photo'] && file_exists($upload_dir . $contact['photo'])) {
            unlink($upload_dir . $contact['photo']);
        }
        
        $stmt = $pdo->prepare("UPDATE contacts SET photo = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$filename, $contact_id, $user_id]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Photo mise à jour avec succès',
            'photo_url' => 'uploads/contact_photos/' . $filename
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_photo'])) {
    $contact_id = $_POST['contact_id'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT photo FROM contacts WHERE id = ? AND user_id = ?");
    $stmt->execute([$contact_id, $user_id]);
    $photo = $stmt->fetchColumn();
    
    if ($photo) {
        $upload_dir = dirname(__DIR__) . '/uploads/contact_photos/';
        $filepath = $upload_dir . $photo;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        $stmt = $pdo->prepare("UPDATE contacts SET photo = NULL WHERE id = ? AND user_id = ?");
        $stmt->execute([$contact_id, $user_id]);
        
        echo json_encode(['success' => true, 'message' => 'Photo supprimée']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune photo à supprimer']);
    }
    exit();
}
?>