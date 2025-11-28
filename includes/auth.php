<?php
require_once 'config.php';

class Auth {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function register($email, $password, $firstName, $lastName, $phone) {
        $hashedPassword = md5($password);
        $sql = "INSERT INTO users (email, password, first_name, last_name, phone, user_type) 
                VALUES (?, ?, ?, ?, ?, 'client')";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$email, $hashedPassword, $firstName, $lastName, $phone]);
    }
    
    public function login($email, $password) {
        $hashedPassword = md5($password);
        $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email, $hashedPassword]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'] ?? ''; // AJOUT ICI
            $_SESSION['balance'] = $user['balance'];
            return true;
        }
        return false;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin';
    }
    
    public function isProprietaire() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'proprietaire';
    }
    
    public function isClient() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'client';
    }
    
    public function logout() {
        session_destroy();
        header("Location: ../index.php");
        exit;
    }
    
    public function getUserBalance($userId) {
        $sql = "SELECT balance FROM users WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['balance'] : 0;
    }
    
    public function updateBalance($userId, $amount) {
        $sql = "UPDATE users SET balance = balance + ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$amount, $userId]);
    }
}

$auth = new Auth($pdo);
?>