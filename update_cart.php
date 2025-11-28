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
    $productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    if ($productId > 0 && $quantity >= 0) {
        if ($quantity == 0) {
            // Supprimer l'article
            $success = $functions->removeFromCart($_SESSION['user_id'], $productId);
        } else {
            // Mettre à jour la quantité
            $sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([$quantity, $_SESSION['user_id'], $productId]);
        }
        
        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Panier mis à jour']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Données invalides']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>