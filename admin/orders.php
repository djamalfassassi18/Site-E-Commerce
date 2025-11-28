<?php
require_once '../includes/header.php';

if (!$auth->isAdmin()) {
    header("Location: ../login.php");
    exit;
}

// Récupérer toutes les commandes
$sql = "SELECT o.*, u.first_name, u.last_name, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Changer le statut d'une commande
if (isset($_POST['update_status'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = sanitize($_POST['status']);
    
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$newStatus, $orderId])) {
        $_SESSION['success_message'] = "Statut de la commande mis à jour!";
    } else {
        $_SESSION['error_message'] = "Erreur lors de la mise à jour du statut.";
    }
    header("Location: orders.php");
    exit;
}
?>

<h2 class="mb-4">Gestion des Commandes</h2>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
<?php endif; ?>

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
                        <th>Actions</th>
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
                            <td><?php echo number_format($order['total_amount'], 0, ',', ' '); ?> FCFA</td>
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
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $order['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Détails Commande -->
                        <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Détails de la commande #<?php echo $order['id']; ?></h5>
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
                                                </div>
                                                <div class="col-md-2">
                                                    <p><?php echo $item['quantity']; ?> x <?php echo number_format($item['unit_price'], 0, ',', ' '); ?> FCFA</p>
                                                </div>
                                                <div class="col-md-2">
                                                    <strong><?php echo number_format($item['quantity'] * $item['unit_price'], 0, ',', ' '); ?> FCFA</strong>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <h6>Informations client:</h6>
                                                <p><strong>Nom:</strong> <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></p>
                                                <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <h5>Total: <?php echo number_format($order['total_amount'], 0, ',', ' '); ?> FCFA</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Changement Statut -->
                        <div class="modal fade" id="statusModal<?php echo $order['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Changer le statut</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <div class="mb-3">
                                                <label for="status<?php echo $order['id']; ?>" class="form-label">Nouveau statut</label>
                                                <select class="form-control" id="status<?php echo $order['id']; ?>" name="status" required>
                                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>En attente</option>
                                                    <option value="paid" <?php echo $order['status'] == 'paid' ? 'selected' : ''; ?>>Payée</option>
                                                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Expédiée</option>
                                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Livrée</option>
                                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Annulée</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" name="update_status" class="btn btn-primary">Mettre à jour</button>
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