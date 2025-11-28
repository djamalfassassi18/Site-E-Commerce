<?php
require_once '../includes/header.php';

if (!$auth->isProprietaire()) {
    header("Location: ../login.php");
    exit;
}

// Récupérer toutes les commandes avec statistiques
$sql = "SELECT o.*, u.first_name, u.last_name, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques
$sqlStats = "SELECT 
                COUNT(*) as total_orders,
                SUM(total_amount) as total_revenue,
                AVG(total_amount) as avg_order_value,
                COUNT(DISTINCT user_id) as unique_customers
            FROM orders 
            WHERE status != 'cancelled'";
$stats = $pdo->query($sqlStats)->fetch(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Toutes les Commandes</h2>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h4><?php echo $stats['total_orders']; ?></h4>
                <p>Commandes Total</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h4><?php echo number_format($stats['total_revenue'] ?? 0, 0, ',', ' '); ?> FCFA</h4>
                <p>Chiffre d'Affaires</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h4><?php echo number_format($stats['avg_order_value'] ?? 0, 0, ',', ' '); ?> FCFA</h4>
                <p>Panier Moyen</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h4><?php echo $stats['unique_customers']; ?></h4>
                <p>Clients Uniques</p>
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
                        <th>Client</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Détails</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>
                                <?php echo $order['first_name'] . ' ' . $order['last_name']; ?><br>
                                <small><?php echo $order['email']; ?></small>
                            </td>
                            <td><strong><?php echo number_format($order['total_amount'], 0, ',', ' '); ?> FCFA</strong></td>
                            <td>
                                <span class="badge bg-<?php 
                                    switch($order['status']) {
                                        case 'pending': echo 'warning'; break;
                                        case 'paid': echo 'info'; break;
                                        case 'shipped': echo 'primary'; break;
                                        case 'delivered': echo 'success'; break;
                                        case 'cancelled': echo 'danger'; break;
                                        default: echo 'secondary';
                                    }
                                ?>">
                                    <?php 
                                    $statusLabels = [
                                        'pending' => 'En attente',
                                        'paid' => 'Payée',
                                        'shipped' => 'Expédiée',
                                        'delivered' => 'Livrée',
                                        'cancelled' => 'Annulée'
                                    ];
                                    echo $statusLabels[$order['status']];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $order['id']; ?>">
                                    <i class="fas fa-eye"></i> Voir
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Détails Commande -->
                        <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Commande #<?php echo $order['id']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php
                                        $sqlItems = "SELECT oi.*, p.name, p.image_url 
                                                    FROM order_items oi 
                                                    JOIN products p ON oi.product_id = p.id 
                                                    WHERE oi.order_id = ?";
                                        $stmtItems = $pdo->prepare($sqlItems);
                                        $stmtItems->execute([$order['id']]);
                                        $orderItems = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
                                        ?>
                                        
                                        <h6>Articles commandés:</h6>
                                        <?php foreach ($orderItems as $item): ?>
                                            <div class="row mb-3 border-bottom pb-2">
                                                <div class="col-md-2">
                                                    <img src="../assets/images/products/<?php echo $item['image_url']; ?>" 
                                                         class="img-fluid" alt="<?php echo $item['name']; ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <h6><?php echo $item['name']; ?></h6>
                                                    <p class="text-muted"><?php echo number_format($item['unit_price'], 0, ',', ' '); ?> FCFA x <?php echo $item['quantity']; ?></p>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <strong><?php echo number_format($item['quantity'] * $item['unit_price'], 0, ',', ' '); ?> FCFA</strong>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <h6>Informations client:</h6>
                                                <p><strong>Nom:</strong> <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></p>
                                                <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
                                                <p><strong>Date:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <h5>Total: <?php echo number_format($order['total_amount'], 0, ',', ' '); ?> FCFA</h5>
                                                <p class="text-muted">Statut: 
                                                    <span class="badge bg-<?php 
                                                        switch($order['status']) {
                                                            case 'pending': echo 'warning'; break;
                                                            case 'paid': echo 'info'; break;
                                                            case 'shipped': echo 'primary'; break;
                                                            case 'delivered': echo 'success'; break;
                                                            case 'cancelled': echo 'danger'; break;
                                                            default: echo 'secondary';
                                                        }
                                                    ?>">
                                                        <?php echo $statusLabels[$order['status']]; ?>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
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