<?php
require_once 'includes/header.php';

$categoryId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$products = $functions->getAllProducts($categoryId);
$category = null;

if ($categoryId) {
    $categories = $functions->getAllCategories();
    foreach ($categories as $cat) {
        if ($cat['id'] == $categoryId) {
            $category = $cat;
            break;
        }
    }
}

if (!$category) {
    header("Location: products.php");
    exit;
}
?>

<h2 class="mb-4"><?php echo $category['name']; ?></h2>
<p class="lead mb-4"><?php echo $category['description']; ?></p>

<div class="row">
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="alert alert-info">Aucun produit disponible dans cette catégorie pour le moment.</div>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="assets/images/products/<?php echo $product['image_url']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text flex-grow-1"><?php echo $product['description']; ?></p>
                        <div class="mt-auto">
                            <p class="card-text"><strong><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</strong></p>
                            <?php if ($auth->isLoggedIn() && $auth->isClient()): ?>
                                <button class="btn btn-primary add-to-cart" 
                                        data-product-id="<?php echo $product['id']; ?>"
                                        data-product-name="<?php echo $product['name']; ?>"
                                        data-product-price="<?php echo $product['price']; ?>"
                                        data-product-image="<?php echo $product['image_url']; ?>">
                                    Ajouter au Panier
                                </button>
                            <?php elseif (!$auth->isLoggedIn()): ?>
                                <a href="login.php" class="btn btn-outline-primary">Connectez-vous pour acheter</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>

<!-- Ajout des scripts JavaScript -->
<script src="assets/js/header-cart.js"></script>
<script src="assets/js/cart.js"></script>