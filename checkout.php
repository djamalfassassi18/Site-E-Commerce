<?php
require_once 'includes/header.php';

if (!$auth->isLoggedIn() || !$auth->isClient()) {
    header("Location: login.php");
    exit;
}
// Vérifier si l'utilisateur a une carte valide
$sql = "SELECT * FROM client_cards WHERE user_id = ? AND is_active = TRUE AND (expiry_date IS NULL OR expiry_date > NOW())";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$validCard = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$validCard) {
    // Rediriger vers la page d'achat de carte
    header("Location: purchase_card.php");
    exit;
}

$cartItems = $functions->getCartItems($_SESSION['user_id']);
$cartTotal = $functions->getCartTotal($_SESSION['user_id']);

if (empty($cartItems)) {
    header("Location: cart.php");
    exit;
}

// Traitement du paiement
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_SESSION['balance'] >= $cartTotal) {
        // Créer la commande
        $orderId = $functions->createOrder($_SESSION['user_id'], $cartItems);
        
        if ($orderId) {
            // Traiter le paiement
            if ($functions->processPayment($_SESSION['user_id'], $cartTotal, 'solde')) {
                $success = "Commande validée avec succès! Numéro de commande: #" . $orderId;
                
                // Mettre à jour le solde dans la session
                $_SESSION['balance'] = $auth->getUserBalance($_SESSION['user_id']);
                
                // Vider les variables du panier
                $cartItems = [];
                $cartTotal = 0;
            } else {
                $error = "Erreur lors du traitement du paiement.";
            }
        } else {
            $error = "Erreur lors de la création de la commande.";
        }
    } else {
        $error = "Solde insuffisant. Veuillez recharger votre compte.";
    }
}
?>

<h2 class="mb-4">Validation de la Commande</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success">
        <?php echo $success; ?>
        <br>
        <a href="products.php" class="btn btn-primary mt-2">Continuer les achats</a>
    </div>
<?php else: ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Détails de la commande</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="row mb-3 border-bottom pb-3">
                            <div class="col-md-2">
                                <img src="assets/images/products/<?php echo $item['image_url']; ?>" class="img-fluid" alt="<?php echo $item['name']; ?>">
                            </div>
                            <div class="col-md-6">
                                <h5><?php echo $item['name']; ?></h5>
                                <p class="text-muted"><?php echo number_format($item['price'], 0, ',', ' '); ?> FCFA x <?php echo $item['quantity']; ?></p>
                            </div>
                            <div class="col-md-4 text-end">
                                <strong><?php echo number_format($item['total_price'], 0, ',', ' '); ?> FCFA</strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Paiement</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <p><strong>Solde disponible:</strong> <?php echo number_format($_SESSION['balance'], 0, ',', ' '); ?> FCFA</p>
                        <p><strong>Total à payer:</strong> <?php echo number_format($cartTotal, 0, ',', ' '); ?> FCFA</p>
                        
                        <?php if ($_SESSION['balance'] >= $cartTotal): ?>
                            <div class="alert alert-success">
                                Solde suffisant
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                Solde insuffisant. <a href="cart.php">Recharger votre compte</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($_SESSION['balance'] >= $cartTotal): ?>
                        <form method="POST">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">Confirmer le Paiement</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php
require_once 'includes/footer.php';
?>