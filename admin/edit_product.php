<?php
ob_start();
require_once '../includes/header.php';

if (!$auth->isAdmin()) {
    header("Location: ../login.php");
    exit;
}

$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = $functions->getProductById($productId);
$categories = $functions->getAllCategories();

if (!$product) {
    header("Location: products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $categoryId = intval($_POST['category_id']);
    $stock = intval($_POST['stock_quantity']);
    
    $imageUrl = $product['image_url'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $fileType = $_FILES['image']['type'];
        
        if (in_array($fileType, $allowedTypes)) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageUrl = uniqid() . '.' . $extension;
            $uploadPath = '../assets/images/products/' . $imageUrl;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // Supprimer l'ancienne image si ce n'est pas l'image par défaut
                if ($product['image_url'] != 'default.jpg') {
                    $oldImagePath = '../assets/images/products/' . $product['image_url'];
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }
        }
    }
    
    if ($functions->updateProduct($productId, $name, $description, $price, $categoryId, $imageUrl, $stock)) {
        $_SESSION['success_message'] = "Produit modifié avec succès!";
        header("Location: products.php");
        exit;
    } else {
        $error = "Erreur lors de la modification du produit.";
    }
}
?>

<h2 class="mb-4">Modifier le Produit</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom du produit</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo $product['name']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="3" required><?php echo $product['description']; ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Prix (FCFA)</label>
                        <input type="number" class="form-control" id="price" name="price" 
                               value="<?php echo $product['price']; ?>" min="0" step="100" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Catégorie</label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <option value="">Sélectionnez une catégorie</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                    <?php echo $category['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo $category['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="stock_quantity" class="form-label">Quantité en stock</label>
                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                               value="<?php echo $product['stock_quantity']; ?>" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image du produit</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <div class="form-text">
                            Image actuelle: 
                            <?php if ($product['image_url']): ?>
                                <img src="../assets/images/products/<?php echo $product['image_url']; ?>" 
                                     alt="<?php echo $product['name']; ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                Aucune image
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex">
                <button type="submit" class="btn btn-primary">Modifier le Produit</button>
                <a href="products.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>