<?php
require_once '../includes/header.php';

if (!$auth->isAdmin()) {
    header("Location: ../login.php");
    exit;
}

// Statistiques
$sqlProducts = "SELECT COUNT(*) as total FROM products WHERE is_active = TRUE";
$sqlCategories = "SELECT COUNT(*) as total FROM categories";
$sqlOrders = "SELECT COUNT(*) as total FROM orders";
$sqlUsers = "SELECT COUNT(*) as total FROM users WHERE user_type = 'client'";

$totalProducts = $pdo->query($sqlProducts)->fetch(PDO::FETCH_ASSOC)['total'];
$totalCategories = $pdo->query($sqlCategories)->fetch(PDO::FETCH_ASSOC)['total'];
$totalOrders = $pdo->query($sqlOrders)->fetch(PDO::FETCH_ASSOC)['total'];
$totalUsers = $pdo->query($sqlUsers)->fetch(PDO::FETCH_ASSOC)['total'];
?>

<h2 class="mb-4">Tableau de Bord Administrateur</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $totalProducts; ?></h4>
                        <p>Produits</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-box fa-2x"></i>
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
                        <h4><?php echo $totalCategories; ?></h4>
                        <p>Catégories</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tags fa-2x"></i>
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
                        <h4><?php echo $totalOrders; ?></h4>
                        <p>Commandes</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shopping-cart fa-2x"></i>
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
                        <p>Clients</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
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
                <h5>Actions Rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="add_product.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter un Produit
                    </a>
                    <a href="products.php" class="btn btn-success">
                        <i class="fas fa-edit"></i> Gérer les Produits
                    </a>
                    <a href="categories.php" class="btn btn-info">
                        <i class="fas fa-tags"></i> Gérer les Catégories
                    </a>
                    <a href="orders.php" class="btn btn-warning">
                        <i class="fas fa-shopping-cart"></i> Voir les Commandes
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Dernières Commandes</h5>
            </div>
            <div class="card-body">
                <?php
                $sql = "SELECT o.*, u.first_name, u.last_name 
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
                        echo "<div class='border-bottom pb-2 mb-2'>
                                <strong>Commande #{$order['id']}</strong><br>
                                <small>Client: {$order['first_name']} {$order['last_name']}</small><br>
                                <small>Total: " . number_format($order['total_amount'], 0, ',', ' ') . " FCFA</small><br>
                                <span class='badge bg-secondary'>{$order['status']}</span>
                              </div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>