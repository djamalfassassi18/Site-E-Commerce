<?php
require_once 'includes/header.php';

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Récupérer les informations complètes de l'utilisateur depuis la base de données
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// VÉRIFICATION CRITIQUE : Si l'utilisateur n'existe pas
if (!$user) {
    echo "<div class='alert alert-danger'>Erreur: Utilisateur non trouvé. Veuillez vous reconnecter.</div>";
    require_once 'includes/footer.php';
    exit;
}

// Récupérer les transactions de l'utilisateur
$sql = "SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les informations de la carte
$cardInfo = $functions->getCardInfo($_SESSION['user_id']);
?>

<h2 class="mb-4">Mon Profil</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Informations Personnelles</h5>
            </div>
            <div class="card-body">
                <p><strong>Nom:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . ($user['last_name'] ?? '')); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($user['phone'] ?: 'Non renseigné'); ?></p>
                <p><strong>Type de compte:</strong> <?php echo ucfirst($user['user_type'] ?? 'client'); ?></p>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Mon Solde</h5>
            </div>
            <div class="card-body text-center">
                <h3 class="text-primary"><?php echo number_format($_SESSION['balance'], 0, ',', ' '); ?> FCFA</h3>
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#rechargeModal">
                    Recharger le solde
                </button>
            </div>
        </div>

        <!-- Section Carte Client -->
        <div class="card mt-4">
            <div class="card-header">
                <h5>Ma Carte Client</h5>
            </div>
            <div class="card-body">
                <?php if ($cardInfo): ?>
                    <div class="alert alert-success">
                        <p><strong>Type:</strong> <?php echo $cardInfo['card_type'] == 'premium' ? 'Premium' : 'Essai Gratuit'; ?></p>
                        <p><strong>Statut:</strong> Active</p>
                        <p><strong>Expire le:</strong> <?php echo date('d/m/Y', strtotime($cardInfo['expiry_date'])); ?></p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <p>Vous n'avez pas de carte client active.</p>
                        <a href="purchase_card.php" class="btn btn-primary">Obtenir une carte</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Historique des Transactions</h5>
            </div>
            <div class="card-body">
                <?php if (empty($transactions)): ?>
                    <p class="text-muted">Aucune transaction pour le moment.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Méthode</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $transaction): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y H:i', strtotime($transaction['transaction_date'])); ?></td>
                                        <td>
                                            <?php 
                                            $types = [
                                                'deposit' => 'Dépôt',
                                                'purchase' => 'Achat',
                                                'refund' => 'Remboursement',
                                                'card_purchase' => 'Achat Carte'
                                            ];
                                            echo $types[$transaction['transaction_type']] ?? $transaction['transaction_type'];
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $methods = [
                                                'carte' => 'Carte',
                                                'momo' => 'MoMo',
                                                'wave' => 'Wave',
                                                'espèce' => 'Espèce',
                                                'solde' => 'Solde'
                                            ];
                                            echo $methods[$transaction['payment_method']] ?? $transaction['payment_method'];
                                            ?>
                                        </td>
                                        <td class="<?php 
                                            echo in_array($transaction['transaction_type'], ['deposit', 'card_purchase']) ? 'text-success' : 'text-danger'; 
                                        ?>">
                                            <?php 
                                            $sign = in_array($transaction['transaction_type'], ['deposit', 'card_purchase']) ? '+' : '-';
                                            echo $sign . number_format($transaction['amount'], 0, ',', ' ') . ' FCFA';
                                            ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $transaction['status'] == 'completed' ? 'success' : 
                                                     ($transaction['status'] == 'pending' ? 'warning' : 'danger');
                                            ?>">
                                                <?php 
                                                $statusLabels = [
                                                    'completed' => 'Terminé',
                                                    'pending' => 'En attente',
                                                    'failed' => 'Échoué'
                                                ];
                                                echo $statusLabels[$transaction['status']] ?? $transaction['status'];
                                                ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal de recharge -->
<div class="modal fade" id="rechargeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Recharger votre solde</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="recharge.php">
                    <div class="mb-3">
                        <label for="amount" class="form-label">Montant à recharger (FCFA)</label>
                        <input type="number" class="form-control" id="amount" name="amount" min="1000" value="5000" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Méthode de paiement</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="carte" id="carte" checked>
                                <label class="form-check-label" for="carte">
                                    Carte Bancaire
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="momo" id="momo">
                                <label class="form-check-label" for="momo">
                                    Mobile Money (MoMo)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="wave" id="wave">
                                <label class="form-check-label" for="wave">
                                    Wave
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Recharger</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>