<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn() || !$auth->isClient()) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé', 'count' => 0]);
    exit;
}

try {
    $cartItems = $functions->getCartItems($_SESSION['user_id']);
    $itemCount = count($cartItems);
    
    echo json_encode([
        'success' => true,
        'count' => $itemCount,
        'message' => 'OK'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'count' => 0,
        'message' => $e->getMessage()
    ]);
}
?>