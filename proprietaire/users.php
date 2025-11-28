<?php
require_once '../includes/header.php';

if (!$auth->isProprietaire()) {
    header("Location: ../login.php");
    exit;
}

// Récupérer tous les clients
$sql = "SELECT * FROM users WHERE user_type = 'client' ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques clients
$sqlStats = "SELECT 
                COUNT(*) as total_clients,
                SUM(balance) as total_balances,
                AVG(balance) as avg_balance
            FROM users 
            WHERE user_type = 'client'";
$stats = $pdo->query($sqlStats)->fetch(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Gestion des Clients</h2>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h4><?php echo $stats['total_clients']; ?></h4>
                <p>Clients Inscrits</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h4><?php echo number_format($stats['total_balances'] ?? 0, 0, ',', ' '); ?> FCFA</h4>
                <p>Total des Soldes</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h4><?php echo number_format($stats['avg_balance'] ?? 0, 0, ',', ' '); ?> FCFA</h4>
                <p>Solde Moyen</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Solde</th>
                        <th>Date d'inscription</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr>
                            <td><?php echo $client['id']; ?></td>
                            <td>
                                <?php echo $client['first_name'] . ' ' . $client['last_name']; ?>
                            </td>
                            <td><?php echo $client['email']; ?></td>
                            <td><?php echo $client['phone'] ?: 'Non renseigné'; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $client['balance'] > 0 ? 'success' : 'secondary'; ?>">
                                    <?php echo number_format($client['balance'], 0, ',', ' '); ?> FCFA
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($client['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#clientModal<?php echo $client['id']; ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#transactionModal<?php echo $client['id']; ?>">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Détails Client -->
                        <div class="modal fade" id="clientModal<?php echo $client['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Détails Client</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Nom complet:</strong> <?php echo $client['first_name'] . ' ' . $client['last_name']; ?></p>
                                        <p><strong>Email:</strong> <?php echo $client['email']; ?></p>
                                        <p><strong>Téléphone:</strong> <?php echo $client['phone'] ?: 'Non renseigné'; ?></p>
                                        <p><strong>Solde:</strong> <?php echo number_format($client['balance'], 0, ',', ' '); ?> FCFA</p>
                                        <p><strong>Inscrit le:</strong> <?php echo date('d/m/Y à H:i', strtotime($client['created_at'])); ?></p>
                                        
                                        <h6 class="mt-3">Dernières transactions:</h6>
                                        <?php
                                        $sqlTransactions = "SELECT * FROM transactions 
                                                          WHERE user_id = ? 
                                                          ORDER BY transaction_date DESC 
                                                          LIMIT 5";
                                        $stmtTransactions = $pdo->prepare($sqlTransactions);
                                        $stmtTransactions->execute([$client['id']]);
                                        $transactions = $stmtTransactions->fetchAll(PDO::FETCH_ASSOC);
                                        
                                        if (empty($transactions)) {
                                            echo "<p class='text-muted'>Aucune transaction</p>";
                                        } else {
                                            foreach ($transactions as $transaction) {
                                                $typeBadge = $transaction['transaction_type'] == 'deposit' ? 'success' : 'danger';
                                                $typeSymbol = $transaction['transaction_type'] == 'deposit' ? '+' : '-';
                                                echo "<div class='border-bottom pb-1 mb-1'>
                                                        <small>{$typeSymbol}" . number_format($transaction['amount'], 0, ',', ' ') . " FCFA</small><br>
                                                        <small class='text-muted'>" . date('d/m H:i', strtotime($transaction['transaction_date'])) . " - {$transaction['payment_method']}</small>
                                                      </div>";
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Transactions -->
                        <div class="modal fade" id="transactionModal<?php echo $client['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Ajouter une transaction</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="add_transaction.php">
                                        <div class="modal-body">
                                            <input type="hidden" name="user_id" value="<?php echo $client['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Type de transaction</label>
                                                <select class="form-control" name="transaction_type" required>
                                                    <option value="deposit">Dépôt</option>
                                                    <option value="refund">Remboursement</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Montant (FCFA)</label>
                                                <input type="number" class="form-control" name="amount" min="1" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Méthode</label>
                                                <select class="form-control" name="payment_method" required>
                                                    <option value="carte">Carte Bancaire</option>
                                                    <option value="momo">Mobile Money</option>
                                                    <option value="wave">Wave</option>
                                                    <option value="espèce">Espèce</option>
                                                    <option value="solde">Solde</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Confirmer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>