// Script principal pour les fonctionnalités du site

document.addEventListener('DOMContentLoaded', function() {
    // Gestion des messages flash
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Confirmation des suppressions
    const deleteForms = document.querySelectorAll('form[onsubmit]');
    deleteForms.forEach(form => {
        form.onsubmit = function() {
            return confirm('Êtes-vous sûr de vouloir effectuer cette action?');
        };
    });

    // Gestion des quantités dans le panier
    const quantityInputs = document.querySelectorAll('.quantity-input');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.getAttribute('data-product-id');
            const newQuantity = this.value;
            
            // Mettre à jour la quantité via AJAX
            updateCartQuantity(productId, newQuantity);
        });
    });

    // Animation des cartes au survol
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.style.transition = 'all 0.3s ease';
    });
});

// Fonction pour mettre à jour la quantité du panier
function updateCartQuantity(productId, quantity) {
    fetch('update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Recharger la page pour mettre à jour les totaux
        } else {
            alert('Erreur: ' + data.message);
        }
    });
}

// Fonction pour formater les prix
function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
}

// Gestion des filtres de produits
function initializeProductFilters() {
    const filters = {
        categories: [],
        priceMin: 0,
        priceMax: 100000
    };

    return {
        updateCategory: function(categoryId, isChecked) {
            if (isChecked) {
                filters.categories.push(categoryId);
            } else {
                filters.categories = filters.categories.filter(id => id !== categoryId);
            }
            this.applyFilters();
        },
        
        updatePrice: function(min, max) {
            filters.priceMin = min;
            filters.priceMax = max;
            this.applyFilters();
        },
        
        applyFilters: function() {
            const products = document.querySelectorAll('.product-item');
            
            products.forEach(product => {
                const productCategory = product.getAttribute('data-category');
                const productPrice = parseInt(product.getAttribute('data-price'));
                
                const categoryMatch = filters.categories.length === 0 || 
                                    filters.categories.includes(productCategory);
                const priceMatch = productPrice >= filters.priceMin && 
                                 productPrice <= filters.priceMax;
                
                if (categoryMatch && priceMatch) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        }
    };
}