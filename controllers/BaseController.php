<?php
// controllers/BaseController.php

class BaseController {
    /** @var PDO */
    protected $pdo;
    
    /**
     * Constructeur
     * @param PDO $pdo
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Affiche une vue avec le layout
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function render($view, $data = []) {
        extract($data);
        
        // Démarrer la capture de sortie
        ob_start();
        // Le chemin complet vers le fichier vue
        $viewPath = __DIR__ . '/../views/' . $view;
        require_once $viewPath;
        $content = ob_get_clean();
        
        // Inclure le layout principal
        require_once __DIR__ . '/../views/layouts/main.php';
    }
    
    /**
     * Affiche une vue partielle sans layout
     * @param string $view
     * @param array $data
     * @return void
     */
    protected function renderPartial($view, $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $view;
        require_once $viewPath;
    }
    
    /**
     * Renvoie une réponse JSON
     * @param array $data
     * @param int $statusCode
     * @return void
     */
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
    
    /**
     * Récupère l'utilisateur courant
     * @return array|null
     */
    protected function getCurrentUser() {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    
    /**
     * Récupère les paramètres utilisateur
     * @return array
     */
    protected function getUserSettings() {
        if (!isset($_SESSION['user_id'])) {
            return ['theme' => 'light', 'items_par_page' => 10];
        }
        return getUserSettings($this->pdo, $_SESSION['user_id']);
    }
}