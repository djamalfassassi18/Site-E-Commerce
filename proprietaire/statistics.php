<?php
require_once '../includes/header.php';

if (!$auth->isProprietaire()) {
    header("Location: ../login.php");
    exit;
}

// Statistiques générales
$sqlGeneral = "SELECT 
                COUNT(DISTINCT o.id) as total_orders,
                SUM(o.total_amount) as total_revenue,
                COUNT(DISTINCT o.user_id) as unique_customers,
                AVG(o.total_amount) as avg_order_value
            FROM orders o 
            WHERE o.status != 'cancelled'";
$generalStats = $pdo->query($sqlGeneral)->fetch(PDO::FETCH_ASSOC);

// Revenus par mois
$sqlMonthly = "SELECT 
                YEAR(created_at) as year,
                MONTH(created_at) as month,
                SUM(total_amount) as monthly_revenue,
                COUNT(*) as monthly_orders
            FROM orders 
            WHERE status != 'cancelled'
            GROUP BY YEAR(created_at), MONTH(created_at)
            ORDER BY year DESC, month DESC
            LIMIT 6";
$monthlyStats = $pdo->query($sqlMonthly)->fetchAll(PDO::FETCH_ASSOC);

// Produits les plus vendus
$sqlProducts = "SELECT 
                p.name,
                SUM(oi.quantity) as total_sold,
                SUM(oi.quantity * oi.unit_price) as total_revenue
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status != 'cancelled'
            GROUP BY p.id, p.name
            ORDER BY total_sold DESC
            LIMIT 10";
$topProducts = $pdo->query($sqlProducts)->fetchAll(PDO::FETCH_ASSOC);

// Clients les plus actifs
$sqlClients = "SELECT 
                u.first_name,
                u.last_name,
                u.email,
                COUNT(o.id) as order_count,
                SUM(o.total_amount) as total_spent
            FROM users u
            JOIN orders o ON u.id = o.user_id
            WHERE o.status != 'cancelled'
            GROUP BY u.id
            ORDER BY total_spent DESC
            LIMIT 10";
$topClients = $pdo->query($sqlClients)->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Statistiques Détaillées</h2>

<!-- Statistiques Générales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h3><?php echo $generalStats['total_orders']; ?></h3>
                <p>Commandes Total</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h3><?php echo number_format($generalStats['total_revenue'] ?? 0, 0, ',', ' '); ?> FCFA</h3>
                <p>Chiffre d'Affaires</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body text-center">
                <h3><?php echo $generalStats['unique_customers']; ?></h3>
                <p>Clients Actifs</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h3><?php echo number_format($generalStats['avg_order_value'] ?? 0, 0, ',', ' '); ?> FCFA</h3>
                <p>Panier Moyen</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Revenus par Mois -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Revenus des 6 Derniers Mois</h5>
            </div>
            <div class="card-body">
                <?php if (empty($monthlyStats)): ?>
                    <p class="text-muted">Aucune donnée disponible</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Mois</th>
                                    <th>Commandes</th>
                                    <th>Revenus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($monthlyStats as $month): ?>
                                    <tr>
                                        <td><?php echo date('F Y', mktime(0, 0, 0, $month['month'], 1)); ?></td>
                                        <td><?php echo $month['monthly_orders']; ?></td>
                                        <td><strong><?php echo number_format($month['monthly_revenue'], 0, ',', ' '); ?> FCFA</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Produits Populaires -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Produits les Plus Vendus</h5>
            </div>
            <div class="card-body">
                <?php if (empty($topProducts)): ?>
                    <p class="text-muted">Aucune donnée disponible</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Ventes</th>
                                    <th>Revenus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topProducts as $product): ?>
                                    <tr>
                                        <td><?php echo $product['name']; ?></td>
                                        <td><?php echo $product['total_sold']; ?></td>
                                        <td><?php echo number_format($product['total_revenue'], 0, ',', ' '); ?> FCFA</td>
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

<div class="row mt-4">
    <!-- Meilleurs Clients -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Top 10 des Clients</h5>
            </div>
            <div class="card-body">
                <?php if (empty($topClients)): ?>
                    <p class="text-muted">Aucune donnée disponible</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Email</th>
                                    <th>Commandes</th>
                                    <th>Total Dépensé</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topClients as $client): ?>
                                    <tr>
                                        <td><?php echo $client['first_name'] . ' ' . $client['last_name']; ?></td>
                                        <td><?php echo $client['email']; ?></td>
                                        <td><?php echo $client['order_count']; ?></td>
                                        <td><strong><?php echo number_format($client['total_spent'], 0, ',', ' '); ?> FCFA</strong></td>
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

<!-- Graphiques (à implémenter avec Chart.js) -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Évolution des Ventes</h5>
            </div>
            <div class="card-body">
                <canvas id="salesChart" width="400" height="200"></canvas>
                <div class="text-center mt-3">
                    <small class="text-muted">Les graphiques détaillés seront implémentés avec Chart.js</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Exemple d'implémentation future avec Chart.js
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    // Implémentation du graphique à ajouter
});
</script>

<?php
require_once '../includes/footer.php';
?>