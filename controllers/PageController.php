<?php
// controllers/PageController.php

require_once 'BaseController.php';

class PageController extends BaseController {
    
    public function home() {
        $isLoggedIn = isLoggedIn();
        $settings = null;
        $user_data = null;
        
        if ($isLoggedIn) {
            $user = $this->getCurrentUser();
            if ($user) {
                $user_data = $user;
                $settings = $this->getUserSettings();
                $_SESSION['user_prenom'] = $user['prenom'];
                $_SESSION['user_nom_famille'] = $user['nom'];
                $_SESSION['user_nom'] = $user['prenom'] . ' ' . $user['nom'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['profile_photo'] = $user['profile_photo'];
            } else {
                session_destroy();
                $isLoggedIn = false;
            }
        }
        
        $this->render('pages/home.php', [
            'isLoggedIn' => $isLoggedIn,
            'user_data' => $user_data,
            'settings' => $settings
        ]);
    }
    
    public function cgu() {
        $isLoggedIn = isLoggedIn();
        $settings = $isLoggedIn ? $this->getUserSettings() : null;
        $this->render('pages/cgu.php', [
            'isLoggedIn' => $isLoggedIn,
            'settings' => $settings
        ]);
    }
    
    public function confidentialite() {
        $isLoggedIn = isLoggedIn();
        $settings = $isLoggedIn ? $this->getUserSettings() : null;
        $this->render('pages/confidentialite.php', [
            'isLoggedIn' => $isLoggedIn,
            'settings' => $settings
        ]);
    }
}
?>