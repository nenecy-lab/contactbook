<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'ContactBook') ?> - ContactBook</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles personnalisés -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <?php if (isset($settings)) applyTheme($settings); ?>
    
    <style>
        /* Configuration Tailwind pour le mode sombre */
        .dark body {
            background-color: #111827;
        }
    </style>
</head>
<body class="<?= (isset($settings) && $settings['theme'] === 'dark') ? 'dark' : '' ?>">
    
    <?php
    // Inclure la navbar pour toutes les pages SAUF login et register
    $exclude_navbar_pages = ['login', 'register'];
    $current_page = $_GET['page'] ?? 'home';
    
    if (!in_array($current_page, $exclude_navbar_pages)) {
        $total_contacts = $total_contacts ?? 0;
        $pending_count = $pending_count ?? 0;
        $user_prenom = $user_prenom ?? ($_SESSION['user_prenom'] ?? '');
        $user_nom = $user_nom ?? ($_SESSION['user_nom_famille'] ?? '');
        $user_nom_complet = !empty($user_prenom) || !empty($user_nom) ? trim($user_prenom . ' ' . $user_nom) : ($_SESSION['user_nom'] ?? 'Utilisateur');
        $settings = $settings ?? ['theme' => 'light'];
        
        require_once __DIR__ . '/../../includes/navbar.php';
        echo '<div class="h-14"></div>';
    }
    ?>
    
    <?= $content ?? '' ?>
    
    <script>
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>${message}`;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.classList.add('hidden');
                    modal.classList.remove('show');
                });
                document.body.style.overflow = 'auto';
            }
        });
    </script>
</body>
</html>