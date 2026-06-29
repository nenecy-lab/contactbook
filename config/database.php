<?php
// config/database.php

$db_host = 'localhost';
$db_name = 'contactbook';
$db_user = 'root';
$db_password = '';

try {
    /** @var PDO $pdo */
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
function getConnection() {
    $host = 'localhost';
    $dbname = 'contactbook'; // ou 'contactbookcopie' - à vérifier
    $username = 'root'; // Votre utilisateur MySQL (généralement 'root' sur WAMP)
    $password = ''; // Votre mot de passe MySQL (généralement vide sur WAMP)
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
}
function getUserSettings($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $settings = $stmt->fetch();
    
    if (!$settings) {
        $stmt = $pdo->prepare("INSERT INTO user_settings (user_id, theme, langue, items_par_page) VALUES (?, 'light', 'fr', 10)");
        $stmt->execute([$user_id]);
        
        $stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $settings = $stmt->fetch();
    }
    
    return $settings;
}

function applyTheme($settings) {
    if ($settings && $settings['theme'] === 'dark') {
        echo '<style>
            body { background-color: #111827; }
            .bg-white { background-color: #1f2937 !important; }
            .text-gray-800 { color: #f3f4f6 !important; }
            .text-gray-600 { color: #d1d5db !important; }
            .text-gray-500 { color: #9ca3af !important; }
            .border-gray-200 { border-color: #374151 !important; }
            .bg-gray-50 { background-color: #111827 !important; }
            .bg-gray-100 { background-color: #1f2937 !important; }
            .hover\\:bg-gray-50:hover { background-color: #374151 !important; }
            input, select, textarea {
                background-color: #374151 !important;
                color: white !important;
                border-color: #4b5563 !important;
            }
        </style>';
    }
}

function getInitials($prenom, $nom) {
    $initials = '';
    if (!empty($prenom)) {
        $initials .= mb_strtoupper(mb_substr(trim($prenom), 0, 1, 'UTF-8'));
    }
    if (!empty($nom)) {
        $initials .= mb_strtoupper(mb_substr(trim($nom), 0, 1, 'UTF-8'));
    }
    return $initials ?: '??';
}

function getPendingShares($pdo, $user_email) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM contact_shares WHERE recipient_email = ? AND status = 'pending'");
    $stmt->execute([$user_email]);
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

function getFlashMessage() {
    $message = $_SESSION['flash_message'] ?? null;
    unset($_SESSION['flash_message']);
    return $message;
}

function setFlashMessage($type, $text) {
    $_SESSION['flash_message'] = ['type' => $type, 'text' => $text];
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('index.php?page=login');
    }
}
?>