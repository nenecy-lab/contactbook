<?php
// controllers/AuthController.php

require_once 'BaseController.php';

class AuthController extends BaseController {
    
    public function login() {
        if (isLoggedIn()) {
            redirect('index.php?page=contacts');
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_prenom'] = $user['prenom'];
                $_SESSION['user_nom_famille'] = $user['nom'];
                $_SESSION['user_nom'] = $user['prenom'] . ' ' . $user['nom'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['profile_photo'] = $user['profile_photo'];
                redirect('index.php?page=contacts');
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        }
        
        $this->render('auth/login.php', ['error' => $error]);
    }
    
    public function register() {
        if (isLoggedIn()) {
            redirect('index.php?page=contacts');
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $prenom = trim($_POST['prenom'] ?? '');
            $nom = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $warning_confirmed = isset($_POST['warning_confirmed']);
            
            if (empty($prenom) || empty($nom) || empty($email) || empty($password)) {
                $error = "Tous les champs sont requis";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Format d'email invalide";
            } elseif (strlen($password) < 6) {
                $error = "Le mot de passe doit contenir au moins 6 caractères";
            } elseif ($password !== $confirm_password) {
                $error = "Les mots de passe ne correspondent pas";
            } elseif (!$warning_confirmed) {
                $error = "Vous devez confirmer l'avertissement";
            } else {
                $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->fetch()) {
                    $error = "Cet email est déjà utilisé";
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $this->pdo->prepare("INSERT INTO users (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
                    
                    if ($stmt->execute([$prenom, $nom, $email, $hashed_password])) {
                        $user_id = $this->pdo->lastInsertId();
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['user_prenom'] = $prenom;
                        $_SESSION['user_nom_famille'] = $nom;
                        $_SESSION['user_nom'] = $prenom . ' ' . $nom;
                        $_SESSION['user_email'] = $email;
                        redirect('index.php?page=contacts');
                    } else {
                        $error = "Erreur lors de l'inscription";
                    }
                }
            }
        }
        
        $this->render('auth/register.php', ['error' => $error]);
    }
    
    public function logout() {
        session_destroy();
        redirect('index.php');
    }
}
?>