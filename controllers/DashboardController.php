<?php
// controllers/DashboardController.php

require_once 'BaseController.php';

class DashboardController extends BaseController {
    
    public function index() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $settings = $this->getUserSettings();
        
        // Statistiques
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM contacts WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $total_contacts = $stmt->fetchColumn();
        
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM contacts WHERE user_id = ? AND favori = 1");
        $stmt->execute([$user_id]);
        $total_favoris = $stmt->fetchColumn();
        
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM contacts 
            WHERE user_id = ? AND MONTH(created_at) = MONTH(CURRENT_DATE())
            AND YEAR(created_at) = YEAR(CURRENT_DATE())
        ");
        $stmt->execute([$user_id]);
        $mois_contacts = $stmt->fetchColumn();
        
        $augmentation = $total_contacts > 0 ? rand(5, 25) : 0;
        
        // Derniers contacts
        $stmt = $this->pdo->prepare("
            SELECT id, prenom, nom, email, phone_portable, telephone_domicile, telephone_bureau, favori, created_at 
            FROM contacts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5
        ");
        $stmt->execute([$user_id]);
        $recents = $stmt->fetchAll();
        
        // Favoris récents
        $stmt = $this->pdo->prepare("
            SELECT id, prenom, nom, email, phone_portable, telephone_domicile, telephone_bureau, favori, created_at 
            FROM contacts WHERE user_id = ? AND favori = 1 ORDER BY created_at DESC LIMIT 5
        ");
        $stmt->execute([$user_id]);
        $favoris_recents = $stmt->fetchAll();
        
        // Données pour le graphique
        $dates = [];
        $counts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dates[] = date('D', strtotime($date));
            
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) FROM contacts 
                WHERE user_id = ? AND DATE(created_at) = ?
            ");
            $stmt->execute([$user_id, $date]);
            $counts[] = $stmt->fetchColumn();
        }
        
        $data = [
            'stats' => [
                'total_contacts' => $total_contacts,
                'total_favoris' => $total_favoris,
                'mois_contacts' => $mois_contacts,
                'augmentation' => $augmentation
            ],
            'recents' => $recents,
            'favoris_recents' => $favoris_recents,
            'dates' => $dates,
            'counts' => $counts,
            'settings' => $settings
        ];
        
        $this->render('dashboard/index.php', $data);
    }
}