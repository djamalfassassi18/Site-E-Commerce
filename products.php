<?php
require_once 'includes/header.php';
?>

<h2 class="mb-4">Tous les Produits</h2>

<div class="row">
    <div class="col-md-3">
        <!-- Filtres -->
        <div class="card">
            <div class="card-header">
                <h5>Filtres</h5>
            </div>
            <div class="card-body">
                <h6>Catégories</h6>
                <?php
                $categories = $functions->getAllCategories();
                foreach ($categories as $category) {
                    echo "<div class='form-check'>
                            <input class='form-check-input category-filter' type='checkbox' value='{$category['id']}' id='cat{$category['id']}'>
                            <label class='form-check-label' for='cat{$category['id']}'>{$category['name']}</label>
                          </div>";
                }
                ?>
                
                <h6 class="mt-3">Prix</h6>
                <div class="mb-3">
                    <label for="priceMin" class="form-label">Min: <span id="priceMinValue">0</span> FCFA</label>
                    <input type="range" class="form-range" id="priceMin" min="0" max="100000" step="1000" value="0">
                </div>
                <div class="mb-3">
                    <label for="priceMax" class="form-label">Max: <span id="priceMaxValue">100000</span> FCFA</label>
                    <input type="range" class="form-range" id="priceMax" min="0" max="100000" step="1000" value="100000">
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <!-- Produits -->
        <div class="row" id="productsContainer">
            <?php
            $products = $functions->getAllProducts();
            foreach ($products as $product) {
                $image_url = $product['image_url'] ?? 'default.jpg';
                echo "
                <div class='col-md-4 mb-4 product-item' data-category='{$product['category_id']}' data-price='{$product['price']}'>
                    <div class='card product-card h-100'>
                        <img src='assets/images/products/{$image_url}' class='card-img-top' alt='{$product['name']}' style='height: 250px; object-fit: cover;' onerror=\"this.src='assets/images/products/default.jpg'\">
                        <div class='card-body d-flex flex-column'>
                            <h5 class='card-title'>{$product['name']}</h5>
                            <p class='card-text flex-grow-1'>{$product['description']}</p>
                            <div class='mt-auto'>
                                <p class='card-text'><strong>" . number_format($product['price'], 0, ',', ' ') . " FCFA</strong></p>";
                
                if ($auth->isLoggedIn() && $auth->isClient()) {
                    echo "<button class='btn btn-primary add-to-cart' 
                            data-product-id='{$product['id']}'
                            data-product-name='{$product['name']}'
                            data-product-price='{$product['price']}'
                            data-product-image='{$image_url}'>
                            Ajouter au Panier
                          </button>";
                } elseif (!$auth->isLoggedIn()) {
                    echo "<a href='login.php' class='btn btn-outline-primary'>Connectez-vous pour acheter</a>";
                }
                
                echo "</div></div></div></div>";
            }
            ?>
        </div>
    </div>
</div>

<script>
// Filtrage des produits
document.addEventListener('DOMContentLoaded', function() {
    const categoryFilters = document.querySelectorAll('.category-filter');
    const priceMin = document.getElementById('priceMin');
    const priceMax = document.getElementById('priceMax');
    const priceMinValue = document.getElementById('priceMinValue');
    const priceMaxValue = document.getElementById('priceMaxValue');
    const products = document.querySelectorAll('.product-item');
    
    function filterProducts() {
        const selectedCategories = Array.from(categoryFilters)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value);
        
        const minPrice = parseInt(priceMin.value);
        const maxPrice = parseInt(priceMax.value);
        
        products.forEach(product => {
            const category = product.getAttribute('data-category');
            const price = parseInt(product.getAttribute('data-price'));
            
            const categoryMatch = selectedCategories.length === 0 || selectedCategories.includes(category);
            const priceMatch = price >= minPrice && price <= maxPrice;
            
            if (categoryMatch && priceMatch) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    }
    
    categoryFilters.forEach(checkbox => {
        checkbox.addEventListener('change', filterProducts);
    });
    
    priceMin.addEventListener('input', function() {
        priceMinValue.textContent = this.value.toLocaleString();
        filterProducts();
    });
    
    priceMax.addEventListener('input', function() {
        priceMaxValue.textContent = this.value.toLocaleString();
        filterProducts();
    });
    
    // Initialiser les valeurs affichées
    priceMinValue.textContent = priceMin.value.toLocaleString();
    priceMaxValue.textContent = priceMax.value.toLocaleString();
    
    // Ajout au panier - maintenant géré par cart.js
    // Le gestionnaire d'événements est dans cart.js
});
</script>

<?php
require_once 'includes/footer.php';
?>

<!-- Ajout des scripts JavaScript -->
<script src="assets/js/header-cart.js"></script>
<script src="assets/js/cart.js"></script>