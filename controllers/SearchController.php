<?php
// controllers/SearchController.php

require_once 'BaseController.php';

class SearchController extends BaseController {
    
    public function index() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $settings = $this->getUserSettings();
        
        $search = $_GET['q'] ?? '';
        $search_type = $_GET['type'] ?? 'tout';
        $date_filter = $_GET['date'] ?? '';
        $favori_filter = $_GET['favori'] ?? '';
        
        // Construire la requête - Inclure la colonne photo
        $sql = "SELECT id, prenom, nom, email, telephone_domicile, telephone_bureau, phone_portable, photo, favori, created_at 
                FROM contacts WHERE user_id = ?";
        $params = [$user_id];
        
        if (!empty($search)) {
            if ($search_type === 'prenom') {
                $sql .= " AND prenom LIKE ?";
                $params[] = "%$search%";
            } elseif ($search_type === 'nom') {
                $sql .= " AND nom LIKE ?";
                $params[] = "%$search%";
            } elseif ($search_type === 'email') {
                $sql .= " AND email LIKE ?";
                $params[] = "%$search%";
            } elseif ($search_type === 'telephone') {
                $sql .= " AND (telephone_domicile LIKE ? OR telephone_bureau LIKE ? OR phone_portable LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            } else {
                $sql .= " AND (prenom LIKE ? OR nom LIKE ? OR email LIKE ? OR telephone_domicile LIKE ? OR telephone_bureau LIKE ? OR phone_portable LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
        }
        
        if (!empty($date_filter)) {
            if ($date_filter === 'today') {
                $sql .= " AND DATE(created_at) = CURDATE()";
            } elseif ($date_filter === 'week') {
                $sql .= " AND YEARWEEK(created_at) = YEARWEEK(CURDATE())";
            } elseif ($date_filter === 'month') {
                $sql .= " AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
            }
        }
        
        if ($favori_filter === 'oui') {
            $sql .= " AND favori = 1";
        } elseif ($favori_filter === 'non') {
            $sql .= " AND favori = 0";
        }
        
        $sql .= " ORDER BY nom ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        
        $data = [
            'search' => $search,
            'search_type' => $search_type,
            'date_filter' => $date_filter,
            'favori_filter' => $favori_filter,
            'results' => $results,
            'total_results' => count($results),
            'settings' => $settings,
            'pending_count' => getPendingShares($this->pdo, $_SESSION['user_email'])
        ];
        
        $this->render('search/index.php', $data);
    }
}
?>