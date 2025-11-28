<?php
require_once '../includes/header.php';

if (!$auth->isAdmin()) {
    header("Location: ../login.php");
    exit;
}

$categories = $functions->getAllCategories();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $categoryId = intval($_POST['category_id']);
    $stock = intval($_POST['stock_quantity']);
    
    // Gestion de l'upload d'image
$imageUrl = 'default.jpg';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $fileType = $_FILES['image']['type'];
    
    if (in_array($fileType, $allowedTypes)) {
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageUrl = uniqid() . '.' . $extension;
        $uploadPath = '../assets/images/products/' . $imageUrl;
        
        // CRÉER LE DOSSIER S'IL N'EXISTE PAS
        if (!is_dir('../assets/images/products/')) {
            mkdir('../assets/images/products/', 0755, true);
        }
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            // Image uploadée avec succès
        } else {
            $imageUrl = 'default.jpg';
        }
    }
}
    
    if ($functions->addProduct($name, $description, $price, $categoryId, $imageUrl, $stock, $_SESSION['user_id'])) {
        $_SESSION['success_message'] = "Produit ajouté avec succès!";
        header("Location: products.php");
        exit;
    } else {
        $error = "Erreur lors de l'ajout du produit.";
    }
}
?>

<h2 class="mb-4">Ajouter un Produit</h2>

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
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Prix (FCFA)</label>
                        <input type="number" class="form-control" id="price" name="price" min="0" step="100" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Catégorie</label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <option value="">Sélectionnez une catégorie</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="stock_quantity" class="form-label">Quantité en stock</label>
                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image du produit</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                </div>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Ajouter le Produit</button>
            </div>
        </form>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>