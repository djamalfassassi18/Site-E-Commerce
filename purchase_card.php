<?php
require_once 'includes/header.php';

if (!$auth->isLoggedIn() || !$auth->isClient()) {
    header("Location: login.php");
    exit;
}

$cardPrice = 5000; // Prix de la carte premium
$trialDays = 30; // Essai gratuit en jours

// Vérifier si l'utilisateur a déjà une carte valide
$sql = "SELECT * FROM client_cards WHERE user_id = ? AND is_active = TRUE AND (expiry_date IS NULL OR expiry_date > NOW()) ORDER BY created_at DESC LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$existingCard = $stmt->fetch(PDO::FETCH_ASSOC);

$hasValidCard = ($existingCard !== false);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['purchase_premium'])) {
        // Achat carte premium
        if ($_SESSION['balance'] >= $cardPrice) {
            // Déduire le montant du client
            $sql = "UPDATE users SET balance = balance - ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cardPrice, $_SESSION['user_id']]);
            
            // Ajouter le montant au propriétaire
            $sql = "UPDATE users SET balance = balance + ? WHERE user_type = 'proprietaire'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cardPrice]);
            
            // Créer la carte premium
            $expiryDate = date('Y-m-d H:i:s', strtotime('+1 year'));
            $sql = "INSERT INTO client_cards (user_id, card_type, expiry_date) VALUES (?, 'premium', ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_SESSION['user_id'], $expiryDate]);
            
            // Enregistrer la transaction
            $sql = "INSERT INTO transactions (user_id, amount, transaction_type, payment_method, status) VALUES (?, ?, 'card_purchase', 'solde', 'completed')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_SESSION['user_id'], $cardPrice]);
            
            // Mettre à jour la session
            $_SESSION['balance'] = $auth->getUserBalance($_SESSION['user_id']);
            
            $success = "Carte premium achetée avec succès! Valable 1 an.";
            $hasValidCard = true;
            
        } else {
            $error = "Solde insuffisant. Votre solde: " . number_format($_SESSION['balance'], 0, ',', ' ') . " FCFA";
        }
        
    } elseif (isset($_POST['activate_trial'])) {
        // Activation essai gratuit
        $expiryDate = date('Y-m-d H:i:s', strtotime("+$trialDays days"));
        $sql = "INSERT INTO client_cards (user_id, card_type, expiry_date) VALUES (?, 'gratuit', ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id'], $expiryDate]);
        
        $success = "Essai gratuit activé! Valable $trialDays jours.";
        $hasValidCard = true;
    }
}
?>

<h2 class="mb-4">Carte Client Obligatoire</h2>

<div class="row justify-content-center">
    <div class="col-md-8">
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <br>
                <a href="products.php" class="btn btn-primary mt-2">Commencer vos achats</a>
            </div>
        <?php else: ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Carte Premium -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Carte Client Premium</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h3 class="text-primary"><?php echo number_format($cardPrice, 0, ',', ' '); ?> FCFA / An</h3>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Accès illimité à tous les produits</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Paiement sécurisé</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Support prioritaire</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Offres exclusives</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Livraison suivie</li>
                                <li><i class="fas fa-check text-success"></i> Pas de publicité</li>
                            </ul>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="mb-3">
                                <i class="fas fa-id-card fa-4x text-primary"></i>
                            </div>
                            
                            <div class="mb-3">
                                <p><strong>Votre solde:</strong> <?php echo number_format($_SESSION['balance'], 0, ',', ' '); ?> FCFA</p>
                                <p><strong>Coût:</strong> <?php echo number_format($cardPrice, 0, ',', ' '); ?> FCFA</p>
                                
                                <?php if ($_SESSION['balance'] >= $cardPrice): ?>
                                    <div class="alert alert-success small">
                                        Solde suffisant
                                    </div>
                                    <form method="POST">
                                        <button type="submit" name="purchase_premium" class="btn btn-primary btn-lg">
                                            Acheter la Carte Premium
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="alert alert-warning small">
                                        Solde insuffisant
                                    </div>
                                    <a href="recharge.php" class="btn btn-warning">Recharger le solde</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Essai Gratuit -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Essai Gratuit</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h3 class="text-success">Gratuit - <?php echo $trialDays; ?> Jours</h3>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Accès à tous les produits pendant <?php echo $trialDays; ?> jours</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Paiement sécurisé</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Support de base</li>
                                <li><i class="fas fa-check text-success"></i> Fonctionnalités complètes</li>
                            </ul>
                            <p class="text-muted">Après <?php echo $trialDays; ?> jours, vous devrez acheter la carte premium pour continuer.</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="mb-3">
                                <i class="fas fa-gift fa-4x text-success"></i>
                            </div>
                            <form method="POST">
                                <button type="submit" name="activate_trial" class="btn btn-success btn-lg">
                                    Activer l'Essai Gratuit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Information sur la carte existante -->
        <?php if ($hasValidCard && !isset($success)): ?>
            <div class="alert alert-info mt-4">
                <h5>Vous avez déjà une carte valide</h5>
                <p>Type: <strong><?php echo $existingCard['card_type'] == 'premium' ? 'Premium' : 'Essai Gratuit'; ?></strong></p>
                <p>Expire le: <strong><?php echo date('d/m/Y', strtotime($existingCard['expiry_date'])); ?></strong></p>
                <a href="products.php" class="btn btn-primary">Continuer les achats</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>