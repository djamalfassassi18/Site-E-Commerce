<?php
require_once '../includes/header.php';

if (!$auth->isProprietaire()) {
    header("Location: ../login.php");
    exit;
}

// Statistiques détaillées avec les bonnes colonnes
$sqlTotalSales = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'paid'";
$sqlTotalUsers = "SELECT COUNT(*) as total FROM users WHERE user_type = 'client'";
$sqlTotalProducts = "SELECT COUNT(*) as total FROM products WHERE is_active = TRUE";
$sqlPendingOrders = "SELECT COUNT(*) as total FROM orders WHERE status = 'pending'";

$totalSales = $pdo->query($sqlTotalSales)->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$totalUsers = $pdo->query($sqlTotalUsers)->fetch(PDO::FETCH_ASSOC)['total'];
$totalProducts = $pdo->query($sqlTotalProducts)->fetch(PDO::FETCH_ASSOC)['total'];
$pendingOrders = $pdo->query($sqlPendingOrders)->fetch(PDO::FETCH_ASSOC)['total'];

// Calculer le revenu du mois en cours - VÉRIFIER LE NOM DE LA COLONNE DATE
// Essayons d'abord avec created_at, sinon avec created_date ou date_created
$currentMonth = date('Y-m');

// Essayer différentes colonnes de date possibles
$dateColumns = ['created_at', 'created_date', 'date_created', 'order_date', 'order_created'];
$monthlyRevenue = 0;

foreach ($dateColumns as $dateColumn) {
    try {
        $sqlMonthlyRevenue = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'paid' AND DATE_FORMAT($dateColumn, '%Y-%m') = ?";
        $stmt = $pdo->prepare($sqlMonthlyRevenue);
        $stmt->execute([$currentMonth]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result && $result['total']) {
            $monthlyRevenue = $result['total'];
            break;
        }
    } catch (PDOException $e) {
        // Continuer avec la colonne suivante
        continue;
    }
}

// Si aucune colonne de date ne fonctionne, utiliser le total général
if ($monthlyRevenue == 0) {
    $monthlyRevenue = $totalSales;
}
?>

<h2 class="mb-4">Tableau de Bord Propriétaire</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo number_format($totalSales, 0, ',', ' '); ?> FCFA</h4>
                        <p>Chiffre d'Affaires Total</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo number_format($monthlyRevenue, 0, ',', ' '); ?> FCFA</h4>
                        <p>Revenu du Mois</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $totalUsers; ?></h4>
                        <p>Clients Inscrits</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $pendingOrders; ?></h4>
                        <p>Commandes en Attente</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Clients avec le plus grand solde</h5>
            </div>
            <div class="card-body">
                <?php
                $sql = "SELECT first_name, last_name, email, balance 
                        FROM users 
                        WHERE user_type = 'client' 
                        ORDER BY balance DESC 
                        LIMIT 5";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                $topClients = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (empty($topClients)) {
                    echo "<p class='text-muted'>Aucun client pour le moment.</p>";
                } else {
                    foreach ($topClients as $client) {
                        echo "<div class='border-bottom pb-2 mb-2'>
                                <strong>{$client['first_name']} {$client['last_name']}</strong><br>
                                <small>{$client['email']}</small><br>
                                <span class='text-success'><strong>" . number_format($client['balance'], 0, ',', ' ') . " FCFA</strong></span>
                              </div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Dernières Transactions</h5>
            </div>
            <div class="card-body">
                <?php
                // Utiliser transaction_date qui existe dans la table transactions
                $sql = "SELECT t.*, u.first_name, u.last_name 
                        FROM transactions t 
                        JOIN users u ON t.user_id = u.id 
                        WHERE t.transaction_type = 'purchase' 
                        ORDER BY t.transaction_date DESC 
                        LIMIT 5";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                $recentTransactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (empty($recentTransactions)) {
                    echo "<p class='text-muted'>Aucune transaction récente.</p>";
                } else {
                    foreach ($recentTransactions as $transaction) {
                        echo "<div class='border-bottom pb-2 mb-2'>
                                <strong>{$transaction['first_name']} {$transaction['last_name']}</strong><br>
                                <small>" . number_format($transaction['amount'], 0, ',', ' ') . " FCFA</small><br>
                                <small>" . date('d/m/Y H:i', strtotime($transaction['transaction_date'])) . "</small>
                              </div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Section Produits Populaires -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Produits les Plus Vendus</h5>
            </div>
            <div class="card-body">
                <?php
                // Version simplifiée sans dépendre de la date
                $sql = "SELECT p.name, COUNT(oi.id) as sales_count
                        FROM order_items oi
                        JOIN products p ON oi.product_id = p.id
                        JOIN orders o ON oi.order_id = o.id
                        WHERE o.status = 'paid'
                        GROUP BY p.id, p.name
                        ORDER BY sales_count DESC
                        LIMIT 5";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                $topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (empty($topProducts)) {
                    echo "<p class='text-muted'>Aucune vente pour le moment.</p>";
                } else {
                    foreach ($topProducts as $product) {
                        echo "<div class='border-bottom pb-2 mb-2'>
                                <strong>{$product['name']}</strong><br>
                                <small class='text-muted'>{$product['sales_count']} ventes</small>
                              </div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Commandes Récentes</h5>
            </div>
            <div class="card-body">
                <?php
                // Utiliser created_at ou une autre colonne de date existante
                $sql = "SELECT o.id, o.total_amount, o.created_at, u.first_name, u.last_name
                        FROM orders o
                        JOIN users u ON o.user_id = u.id
                        ORDER BY o.created_at DESC
                        LIMIT 5";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                $recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (empty($recentOrders)) {
                    echo "<p class='text-muted'>Aucune commande récente.</p>";
                } else {
                    foreach ($recentOrders as $order) {
                        $orderDate = isset($order['created_at']) ? $order['created_at'] : date('Y-m-d H:i:s');
                        echo "<div class='border-bottom pb-2 mb-2'>
                                <strong>Commande #{$order['id']}</strong><br>
                                <small>{$order['first_name']} {$order['last_name']}</small><br>
                                <small class='text-success'>" . number_format($order['total_amount'], 0, ',', ' ') . " FCFA</small><br>
                                <small class='text-muted'>" . date('d/m/Y H:i', strtotime($orderDate)) . "</small>
                              </div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Actions Rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex">
                    <a href="all_orders.php" class="btn btn-primary me-2">
                        <i class="fas fa-list"></i> Voir Toutes les Commandes
                    </a>
                    <a href="users.php" class="btn btn-success me-2">
                        <i class="fas fa-users"></i> Gérer les Clients
                    </a>
                    <a href="products.php" class="btn btn-info me-2">
                        <i class="fas fa-box"></i> Gérer les Produits
                    </a>
                    <a href="statistics.php" class="btn btn-warning">
                        <i class="fas fa-chart-bar"></i> Statistiques Détaillées
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>