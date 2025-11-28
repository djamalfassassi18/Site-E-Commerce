<?php
require_once '../includes/header.php';

if (!$auth->isAdmin()) {
    header("Location: ../login.php");
    exit;
}

$products = $functions->getAllProducts();

// Supprimer un produit
if (isset($_POST['delete_product'])) {
    $productId = intval($_POST['product_id']);
    if ($functions->deleteProduct($productId)) {
        $_SESSION['success_message'] = "Produit supprimé avec succès!";
    } else {
        $_SESSION['error_message'] = "Erreur lors de la suppression du produit.";
    }
    header("Location: products.php");
    exit;
}
?>

<h2 class="mb-4">Gestion des Produits</h2>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
<?php endif; ?>

<div class="mb-3">
    <a href="add_product.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter un Produit
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img src="../assets/images/products/<?php echo $product['image_url']; ?>" 
                                     alt="<?php echo $product['name']; ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['category_name']; ?></td>
                            <td><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo $product['stock_quantity']; ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?');">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="delete_product" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>