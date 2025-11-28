<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn() || !$auth->isClient()) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($functions->clearCart($_SESSION['user_id'])) {
        echo json_encode(['success' => true, 'message' => 'Panier vidé avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors du vidage du panier']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>