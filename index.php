<?php
require_once 'includes/header.php';
?>

<div class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-4">Bienvenue dans Notre Boutique</h1>
        <p class="lead">Découvrez nos collections exclusives de vêtements et accessoires</p>
        <?php if (!$auth->isLoggedIn()): ?>
            <a href="register.php" class="btn btn-light btn-lg mt-3">Créer un Compte</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <h2 class="text-center mb-4">Nos Catégories Populaires</h2>
    
    <div class="row">
        <?php
        $categories = $functions->getAllCategories();
        foreach ($categories as $category) {
            echo "
            <div class='col-md-3 mb-4'>
                <div class='card category-card'>
                    <img src='assets/images/categories/{$category['image_url']}' class='card-img-top' alt='{$category['name']}' style='height: 200px; object-fit: cover;'>
                    <div class='card-body text-center'>
                        <h5 class='card-title'>{$category['name']}</h5>
                        <p class='card-text'>{$category['description']}</p>
                        <a href='category.php?id={$category['id']}' class='btn btn-primary'>Voir les Produits</a>
                    </div>
                </div>
            </div>";
        }
        ?>
    </div>

    <h2 class="text-center mb-4 mt-5">Produits Récents</h2>
    
    <div class="row">
        <?php
        $products = $functions->getAllProducts();
        $recentProducts = array_slice($products, 0, 8); // Afficher les 8 premiers produits
        
        foreach ($recentProducts as $product) {
            echo "
            <div class='col-md-3 mb-4'>
                <div class='card product-card'>
                    <img src='assets/images/products/{$product['image_url']}' class='card-img-top' alt='{$product['name']}' style='height: 250px; object-fit: cover;'>
                    <div class='card-body'>
                        <h5 class='card-title'>{$product['name']}</h5>
                        <p class='card-text'>{$product['description']}</p>
                        <p class='card-text'><strong>" . number_format($product['price'], 0, ',', ' ') . " FCFA</strong></p>";
            
            if ($auth->isLoggedIn() && $auth->isClient()) {
                echo "<button class='btn btn-primary add-to-cart' 
                        data-product-id='{$product['id']}'
                        data-product-name='{$product['name']}'
                        data-product-price='{$product['price']}'
                        data-product-image='{$product['image_url']}'>
                        Ajouter au Panier
                      </button>";
            } elseif (!$auth->isLoggedIn()) {
                echo "<a href='login.php' class='btn btn-outline-primary'>Connectez-vous pour acheter</a>";
            }
            
            echo "</div></div></div>";
        }
        ?>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>

<!-- Ajout des scripts JavaScript -->
<script src="assets/js/header-cart.js"></script>
<script src="assets/js/cart.js"></script>