<?php
require_once '../includes/header.php';

if (!$auth->isAdmin()) {
    header("Location: ../login.php");
    exit;
}

$categories = $functions->getAllCategories();

// Ajouter une catégorie
if (isset($_POST['add_category'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    
    $imageUrl = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $fileType = $_FILES['image']['type'];
        
        if (in_array($fileType, $allowedTypes)) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageUrl = uniqid() . '.' . $extension;
            $uploadPath = '../assets/images/categories/' . $imageUrl;
            
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
        }
    }
    
    $sql = "INSERT INTO categories (name, description, image_url) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$name, $description, $imageUrl])) {
        $_SESSION['success_message'] = "Catégorie ajoutée avec succès!";
        header("Location: categories.php");
        exit;
    }
}

// Supprimer une catégorie
if (isset($_POST['delete_category'])) {
    $categoryId = intval($_POST['category_id']);
    
    // Vérifier si la catégorie est utilisée
    $sql = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$categoryId]);
    $productCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($productCount > 0) {
        $_SESSION['error_message'] = "Impossible de supprimer cette catégorie car elle contient des produits.";
    } else {
        $sql = "DELETE FROM categories WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$categoryId])) {
            $_SESSION['success_message'] = "Catégorie supprimée avec succès!";
        }
    }
    header("Location: categories.php");
    exit;
}
?>

<h2 class="mb-4">Gestion des Catégories</h2>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Ajouter une Catégorie</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom de la catégorie</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="add_category" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Liste des Catégories</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td>
                                        <img src="../assets/images/categories/<?php echo $category['image_url']; ?>" 
                                             alt="<?php echo $category['name']; ?>" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    </td>
                                    <td><?php echo $category['name']; ?></td>
                                    <td><?php echo $category['description']; ?></td>
                                    <td>
                                        <a href="edit_category.php?id=<?php echo $category['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie?');">
                                            <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                            <button type="submit" name="delete_category" class="btn btn-sm btn-danger">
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
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>