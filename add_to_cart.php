<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Après la vérification de connexion
if (!$functions->hasValidCard($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'card_required']);
    exit;
}

if (!$auth->isLoggedIn() || !$auth->isClient()) {
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($productId > 0) {
        // Vérifier si le produit existe
        $product = $functions->getProductById($productId);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
            exit;
        }
        
        // Ajouter au panier
        if ($functions->addToCart($_SESSION['user_id'], $productId)) {
            echo json_encode(['success' => true, 'message' => 'Produit ajouté au panier']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout au panier']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Produit invalide']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>