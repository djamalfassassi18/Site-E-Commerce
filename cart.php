<?php
// TOUT LE CODE PHP EN PREMIER
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Vérifier si l'utilisateur est connecté et est un client
if (!$auth->isLoggedIn() || !$auth->isClient()) {
    header("Location: login.php");
    exit;
}

// Récupérer les articles du panier
$cartItems = $functions->getCartItems($_SESSION['user_id']);
$cartTotal = $functions->getCartTotal($_SESSION['user_id']);

// Vérifier si l'utilisateur a une carte valide
$sql = "SELECT * FROM client_cards WHERE user_id = ? AND is_active = TRUE AND (expiry_date IS NULL OR expiry_date > NOW())";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$validCard = $stmt->fetch(PDO::FETCH_ASSOC);

// Mettre à jour la quantité
if (isset($_POST['update_quantity'])) {
    $productId = intval($_POST['product_id']);
    $newQuantity = intval($_POST['quantity']);
    
    if ($newQuantity > 0) {
        $functions->updateCartQuantity($_SESSION['user_id'], $productId, $newQuantity);
    } else {
        $functions->removeFromCart($_SESSION['user_id'], $productId);
    }
    
    header("Location: cart.php");
    exit;
}

// Supprimer un article du panier
if (isset($_POST['remove_item'])) {
    $productId = intval($_POST['product_id']);
    $functions->removeFromCart($_SESSION['user_id'], $productId);
    header("Location: cart.php");
    exit;
}

$base_url = '/ecommerce_shop';
// FIN DU CODE PHP - MAINTENANT LE HTML
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - MD BOUTIQUE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include_once 'includes/header.php'; ?>

    <main class="main-content" style="padding-top: 100px;">
        <div class="container">
            <h1 class="section-title-adidas mb-4">Mon Panier</h1>

            <?php if (!$validCard && !empty($cartItems)): ?>
                <div class="alert alert-warning fade-in">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Carte Client Requise</h5>
                    <p class="mb-3">Vous devez avoir une carte client valide pour effectuer des achats.</p>
                    <a href="purchase_card.php" class="btn btn-adidas btn-primary-adidas">
                        <i class="fas fa-credit-card me-2"></i>Obtenir une carte
                    </a>
                </div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <div class="text-center py-5 fade-in">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h3>Votre panier est vide</h3>
                    <p class="text-muted mb-4">Découvrez nos produits et ajoutez-les à votre panier.</p>
                    <a href="products.php" class="btn btn-adidas btn-primary-adidas">
                        <i class="fas fa-shopping-bag me-2"></i>Découvrir les produits
                    </a>
                </div>
            <?php else: ?>
                <div class="row fade-in">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i>Articles dans le panier</h5>
                                <span class="badge bg-accent"><?php echo count($cartItems); ?> article(s)</span>
                            </div>
                            <div class="card-body">
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="row align-items-center mb-3 border-bottom pb-3">
                                        <div class="col-md-2">
                                            <img src="assets/images/products/<?php echo $item['image_url']; ?>" 
                                                 class="img-fluid rounded" 
                                                 alt="<?php echo $item['name']; ?>"
                                                 style="height: 80px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-3">
                                            <h6 class="product-title-adidas mb-1"><?php echo $item['name']; ?></h6>
                                            <p class="text-muted mb-0 small">
                                                <span id="price_<?php echo $item['product_id']; ?>">
                                                    <?php echo number_format($item['price'], 0, ',', ' '); ?>
                                                </span> FCFA l'unité
                                            </p>
                                        </div>
                                        <div class="col-md-3">
                                            <!-- Contrôle de quantité -->
                                            <form method="POST" class="d-flex align-items-center">
                                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                                <input type="hidden" id="unit_price_<?php echo $item['product_id']; ?>" value="<?php echo $item['price']; ?>">
                                                <div class="input-group input-group-sm" style="width: 130px;">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="changeQuantity(<?php echo $item['product_id']; ?>, -1)">-</button>
                                                    <input type="number" 
                                                           name="quantity" 
                                                           id="quantity_<?php echo $item['product_id']; ?>"
                                                           class="form-control text-center" 
                                                           value="<?php echo $item['quantity']; ?>" 
                                                           min="1" 
                                                           max="50"
                                                           onchange="updateQuantity(<?php echo $item['product_id']; ?>)">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="changeQuantity(<?php echo $item['product_id']; ?>, 1)">+</button>
                                                </div>
                                                <button type="submit" name="update_quantity" class="btn btn-sm btn-outline-primary ms-2" style="display: none;" id="update_btn_<?php echo $item['product_id']; ?>">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="col-md-2">
                                            <strong class="product-price-adidas" id="total_<?php echo $item['product_id']; ?>">
                                                <?php echo number_format($item['total_price'], 0, ',', ' '); ?> FCFA
                                            </strong>
                                        </div>
                                        <div class="col-md-2 text-end">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                                <button type="submit" name="remove_item" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card sticky-top" style="top: 120px;">
                            <div class="card-header bg-dark text-white">
                                <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Récapitulatif</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Sous-total:</span>
                                    <strong id="cart-subtotal"><?php echo number_format($cartTotal, 0, ',', ' '); ?> FCFA</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Frais de livraison:</span>
                                    <strong class="text-success">0 FCFA</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-4">
                                    <span class="fw-bold">Total:</span>
                                    <strong class="product-price-adidas fs-5" id="cart-total"><?php echo number_format($cartTotal, 0, ',', ' '); ?> FCFA</strong>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($_SESSION['balance'] >= $cartTotal && $validCard): ?>
                                        <a href="checkout.php" class="btn btn-adidas btn-success-premium btn-lg">
                                            <i class="fas fa-lock me-2"></i>Valider la Commande
                                        </a>
                                    <?php elseif (!empty($cartItems)): ?>
                                        <button class="btn btn-adidas btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#rechargeModal">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <?php echo (!$validCard) ? 'Carte Requise' : 'Solde Insuffisant'; ?>
                                        </button>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-3 text-center">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Solde actuel: <?php echo number_format($_SESSION['balance'], 0, ',', ' '); ?> FCFA
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal de recharge -->
    <div class="modal fade" id="rechargeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-wallet me-2"></i>Recharger votre solde</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between">
                            <span>Solde actuel:</span>
                            <strong><?php echo number_format($_SESSION['balance'], 0, ',', ' '); ?> FCFA</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Total commande:</span>
                            <strong><?php echo number_format($cartTotal, 0, ',', ' '); ?> FCFA</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Solde manquant:</span>
                            <strong class="text-danger"><?php echo number_format($cartTotal - $_SESSION['balance'], 0, ',', ' '); ?> FCFA</strong>
                        </div>
                    </div>
                    
                    <form method="POST" action="recharge.php">
                        <div class="mb-3">
                            <label for="amount" class="form-label">Montant à recharger (FCFA)</label>
                            <input type="number" class="form-control" id="amount" name="amount" 
                                   min="<?php echo max(1000, $cartTotal - $_SESSION['balance']); ?>" 
                                   value="<?php echo max(1000, $cartTotal - $_SESSION['balance']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Méthode de paiement</label>
                            <div class="btn-group-vertical w-100" role="group">
                                <input type="radio" class="btn-check" name="payment_method" value="carte" id="carte" checked>
                                <label class="btn btn-outline-primary" for="carte">
                                    <i class="fas fa-credit-card me-2"></i>Carte Bancaire
                                </label>

                                <input type="radio" class="btn-check" name="payment_method" value="momo" id="momo">
                                <label class="btn btn-outline-success" for="momo">
                                    <i class="fas fa-mobile-alt me-2"></i>Mobile Money (MoMo)
                                </label>

                                <input type="radio" class="btn-check" name="payment_method" value="wave" id="wave">
                                <label class="btn btn-outline-info" for="wave">
                                    <i class="fas fa-wave-square me-2"></i>Wave
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-adidas btn-primary-adidas">
                                <i class="fas fa-bolt me-2"></i>Recharger maintenant
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Animation au scroll
    document.addEventListener('DOMContentLoaded', function() {
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        
        fadeElements.forEach(el => observer.observe(el));
    });

    // Fonctions pour gérer la quantité et le calcul
    function changeQuantity(productId, change) {
        const quantityInput = document.getElementById('quantity_' + productId);
        let newQuantity = parseInt(quantityInput.value) + change;
        
        if (newQuantity < 1) newQuantity = 1;
        if (newQuantity > 50) newQuantity = 50;
        
        quantityInput.value = newQuantity;
        updateQuantity(productId);
    }

    function updateQuantity(productId) {
        // Afficher le bouton de mise à jour
        const updateBtn = document.getElementById('update_btn_' + productId);
        updateBtn.style.display = 'inline-block';
        
        // Calculer le nouveau total pour cet article
        const quantity = parseInt(document.getElementById('quantity_' + productId).value);
        const unitPrice = parseFloat(document.getElementById('unit_price_' + productId).value);
        const total = quantity * unitPrice;
        
        // Mettre à jour l'affichage du total pour cet article
        const totalElement = document.getElementById('total_' + productId);
        totalElement.textContent = formatPrice(total) + ' FCFA';
        
        // Recalculer le total du panier
        calculateCartTotal();
    }

    function calculateCartTotal() {
        let subtotal = 0;
        
        // Parcourir tous les articles du panier
        <?php foreach ($cartItems as $item): ?>
            const quantity<?php echo $item['product_id']; ?> = parseInt(document.getElementById('quantity_<?php echo $item['product_id']; ?>').value);
            const unitPrice<?php echo $item['product_id']; ?> = parseFloat(document.getElementById('unit_price_<?php echo $item['product_id']; ?>').value);
            subtotal += quantity<?php echo $item['product_id']; ?> * unitPrice<?php echo $item['product_id']; ?>;
        <?php endforeach; ?>
        
        // Mettre à jour l'affichage des totaux
        document.getElementById('cart-subtotal').textContent = formatPrice(subtotal) + ' FCFA';
        document.getElementById('cart-total').textContent = formatPrice(subtotal) + ' FCFA';
    }

    function formatPrice(price) {
        return new Intl.NumberFormat('fr-FR').format(Math.round(price));
    }
    </script>
</body>
</html>