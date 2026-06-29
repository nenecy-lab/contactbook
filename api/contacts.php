<?php
// api/contacts.php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['action']) && $_GET['action'] === 'get_notifications') {
                // Récupérer les demandes de partage en attente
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
                $stmt->execute([$user_email]);
                $notifications = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'notifications' => $notifications,
                    'count' => count($notifications)
                ]);
                exit();
            }
            break;
            
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $action = $_GET['action'] ?? '';
            
            if ($action === 'accept_share') {
                $share_id = $data['share_id'] ?? 0;
                
                // Récupérer la demande
                $stmt = $pdo->prepare("
                    SELECT cs.*, c.* 
                    FROM contact_shares cs
                    JOIN contacts c ON cs.contact_id = c.id
                    WHERE cs.id = ? AND cs.recipient_email = ? AND cs.status = 'pending'
                ");
                $stmt->execute([$share_id, $user_email]);
                $share = $stmt->fetch();
                
                if (!$share) {
                    echo json_encode(['success' => false, 'message' => 'Demande non trouvée']);
                    exit();
                }
                
                // Copier le contact dans le carnet du destinataire
                $stmt = $pdo->prepare("
                    INSERT INTO contacts (user_id, prenom, nom, email, telephone_domicile, telephone_bureau, phone_portable, adresse_domicile, adresse_bureau, photo, favori) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
                ");
                $stmt->execute([
                    $user_id,
                    $share['prenom'],
                    $share['nom'],
                    $share['email'],
                    $share['telephone_domicile'],
                    $share['telephone_bureau'],
                    $share['phone_portable'],
                    $share['adresse_domicile'],
                    $share['adresse_bureau'],
                    $share['photo']
                ]);
                
                // Mettre à jour le statut
                $stmt = $pdo->prepare("UPDATE contact_shares SET status = 'accepted', responded_at = NOW() WHERE id = ?");
                $stmt->execute([$share_id]);
                
                echo json_encode(['success' => true, 'message' => 'Contact ajouté à votre carnet']);
                exit();
            }
            
            if ($action === 'reject_share') {
                $share_id = $data['share_id'] ?? 0;
                
                $stmt = $pdo->prepare("UPDATE contact_shares SET status = 'rejected', responded_at = NOW() WHERE id = ? AND recipient_email = ?");
                $stmt->execute([$share_id, $user_email]);
                
                echo json_encode(['success' => true, 'message' => 'Partage refusé']);
                exit();
            }
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}
?>