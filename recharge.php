<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Vérifier si l'utilisateur a une carte valide
$hasValidCard = true; // À implémenter avec la logique de carte

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = floatval($_POST['amount']);
    $paymentMethod = sanitize($_POST['payment_method']);
    
    if ($amount >= 1000) {
        // Simuler le processus de paiement
        if ($functions->rechargeBalance($_SESSION['user_id'], $amount, $paymentMethod)) {
            $_SESSION['balance'] = $auth->getUserBalance($_SESSION['user_id']);
            $success = "Recharge de " . number_format($amount, 0, ',', ' ') . " FCFA effectuée avec succès!";
        } else {
            $error = "Erreur lors de la recharge. Veuillez réessayer.";
        }
    } else {
        $error = "Le montant minimum de recharge est de 1 000 FCFA.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recharger le solde - MaBoutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Recharger votre solde</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                            <div class="text-center">
                                <a href="profile.php" class="btn btn-primary">Retour au profil</a>
                            </div>
                        <?php else: ?>
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>

                            <div class="mb-4 text-center">
                                <h5>Solde actuel</h5>
                                <h3 class="text-primary"><?php echo number_format($_SESSION['balance'], 0, ',', ' '); ?> FCFA</h3>
                            </div>

                            <form method="POST">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Montant à recharger (FCFA)</label>
                                    <input type="number" class="form-control" id="amount" name="amount" 
                                           min="1000" value="5000" required>
                                    <div class="form-text">Montant minimum: 1 000 FCFA</div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">Méthode de paiement</label>
                                    <div class="payment-methods">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" value="carte" id="carte" checked>
                                            <label class="form-check-label" for="carte">
                                                <i class="fas fa-credit-card"></i> Carte Bancaire
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" value="momo" id="momo">
                                            <label class="form-check-label" for="momo">
                                                <i class="fas fa-mobile-alt"></i> Mobile Money (MoMo)
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" value="wave" id="wave">
                                            <label class="form-check-label" for="wave">
                                                <i class="fas fa-wave-square"></i> Wave
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" value="espèce" id="espece">
                                            <label class="form-check-label" for="espece">
                                                <i class="fas fa-money-bill"></i> Espèce
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Simulation de paiement -->
                                <div id="paymentDetails" class="mb-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>Détails du paiement</h6>
                                            <p id="paymentAmount">Montant: 5 000 FCFA</p>
                                            <p id="paymentMethod">Méthode: Carte Bancaire</p>
                                            <p id="paymentFees">Frais: 0 FCFA</p>
                                            <hr>
                                            <p id="paymentTotal"><strong>Total: 5 000 FCFA</strong></p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">Confirmer la recharge</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Information sur la carte -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5>Information Carte Client</h5>
                        <p>La carte client est obligatoire pour effectuer des achats.</p>
                        <ul>
                            <li><strong>Carte Premium:</strong> 5 000 FCFA par an</li>
                            <li><strong>Essai gratuit:</strong> 30 jours</li>
                        </ul>
                        <?php if (!$hasValidCard): ?>
                            <div class="alert alert-warning">
                                <p>Vous n'avez pas de carte valide. <a href="purchase_card.php" class="alert-link">Acheter une carte</a></p>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success">
                                <p>Votre carte est valide jusqu'au: <strong>31/12/2024</strong></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const amountInput = document.getElementById('amount');
        const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
        
        function updatePaymentDetails() {
            const amount = parseInt(amountInput.value) || 0;
            const method = document.querySelector('input[name="payment_method"]:checked').value;
            const methodNames = {
                'carte': 'Carte Bancaire',
                'momo': 'Mobile Money',
                'wave': 'Wave',
                'espèce': 'Espèce'
            };
            
            document.getElementById('paymentAmount').textContent = 'Montant: ' + amount.toLocaleString() + ' FCFA';
            document.getElementById('paymentMethod').textContent = 'Méthode: ' + methodNames[method];
            document.getElementById('paymentTotal').innerHTML = '<strong>Total: ' + amount.toLocaleString() + ' FCFA</strong>';
        }
        
        amountInput.addEventListener('input', updatePaymentDetails);
        paymentMethodRadios.forEach(radio => {
            radio.addEventListener('change', updatePaymentDetails);
        });
        
        updatePaymentDetails();
    });
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>