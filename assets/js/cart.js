// Gestion dynamique du panier
class CartManager {
    constructor() {
        this.cartItems = [];
        this.init();
    }

    init() {
        this.loadCart();
        this.bindEvents();
        this.updateCartDisplay();
    }

    // Charger le panier depuis le localStorage ou le serveur
    loadCart() {
        // Pour l'instant, on utilise le localStorage
        const savedCart = localStorage.getItem('userCart');
        if (savedCart) {
            this.cartItems = JSON.parse(savedCart);
        }
    }

    // Sauvegarder le panier
    saveCart() {
        localStorage.setItem('userCart', JSON.stringify(this.cartItems));
    }

    // Lier les événements
    bindEvents() {
        // Ajout au panier
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('add-to-cart') || 
                e.target.closest('.add-to-cart')) {
                const button = e.target.classList.contains('add-to-cart') ? e.target : e.target.closest('.add-to-cart');
                this.addToCart(button);
            }
        });

        // Gestion des quantités
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('quantity-input')) {
                this.updateQuantity(e.target);
            }
        });

        // Suppression d'articles
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-item') || 
                e.target.closest('.remove-item')) {
                const button = e.target.classList.contains('remove-item') ? e.target : e.target.closest('.remove-item');
                this.removeItem(button);
            }
        });

        // Vider le panier
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('clear-cart') || 
                e.target.closest('.clear-cart')) {
                this.clearCart();
            }
        });
    }

    // Ajouter un produit au panier
    async addToCart(button) {
        const productId = button.dataset.productId;
        const productName = button.dataset.productName || 'Produit';
        const productPrice = button.dataset.productPrice || 0;
        const productImage = button.dataset.productImage || '';

        // Animation de feedback
        this.showAddToCartAnimation(button);

        try {
            // Envoyer la requête au serveur
            const response = await fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}`
            });

            const data = await response.json();

            // Gestion des différentes réponses
            if (data.success) {
                this.showNotification('"' + productName + '" ajouté au panier!', 'success');
                
                // Mettre à jour l'affichage
                this.updateCartCount();
                this.updateCartDisplay();
                this.notifyHeaderUpdate();
            } else if (data.message === 'card_required') {
                this.showNotification('Carte client requise pour acheter', 'warning');
                setTimeout(() => {
                    window.location.href = 'purchase_card.php';
                }, 2000);
            } else {
                this.showNotification('Erreur: ' + data.message, 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur de connexion', 'error');
        }
    }

    // Mettre à jour la quantité
    async updateQuantity(input) {
        const productId = input.dataset.productId;
        const newQuantity = parseInt(input.value);

        if (newQuantity < 0) return;

        try {
            const response = await fetch('update_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=${newQuantity}`
            });

            const data = await response.json();

            if (data.success) {
                this.updateCartDisplay();
                this.showNotification('Quantité mise à jour', 'success');
                this.notifyHeaderUpdate();
            } else {
                this.showNotification('Erreur: ' + data.message, 'error');
                // Recharger la page pour synchroniser
                location.reload();
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur de connexion', 'error');
        }
    }

    // Supprimer un article
    async removeItem(button) {
        const productId = button.dataset.productId;
        const productName = button.dataset.productName || 'cet article';

        if (!confirm(`Êtes-vous sûr de vouloir supprimer ${productName} du panier?`)) {
            return;
        }

        try {
            const response = await fetch('update_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=0`
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Article supprimé du panier', 'success');
                this.notifyHeaderUpdate();
                // Recharger la page pour mettre à jour l'affichage
                location.reload();
            } else {
                this.showNotification('Erreur: ' + data.message, 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur de connexion', 'error');
        }
    }

    // Vider le panier
    async clearCart() {
        if (!confirm('Êtes-vous sûr de vouloir vider tout le panier?')) {
            return;
        }

        try {
            const response = await fetch('clear_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Panier vidé', 'success');
                this.cartItems = [];
                this.saveCart();
                this.updateCartDisplay();
                this.notifyHeaderUpdate();
            } else {
                this.showNotification('Erreur: ' + data.message, 'error');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur de connexion', 'error');
        }
    }

    // Notifier la mise à jour du header
    notifyHeaderUpdate() {
        // Émettre un événement pour mettre à jour le header
        const event = new CustomEvent('cartUpdated');
        document.dispatchEvent(event);
        
        // Appeler la fonction globale si elle existe
        if (typeof updateHeaderCart === 'function') {
            updateHeaderCart();
        }
    }

    // Mettre à jour le compteur du panier
    updateCartCount() {
        const cartCountElements = document.querySelectorAll('.cart-count, .cart-badge');
        
        cartCountElements.forEach(element => {
            if (this.cartItems.length > 0) {
                element.textContent = this.cartItems.reduce((total, item) => total + item.quantity, 0);
                element.style.display = 'inline';
            } else {
                element.style.display = 'none';
            }
        });
    }

    // Mettre à jour l'affichage du panier
    updateCartDisplay() {
        const cartContainer = document.getElementById('cartItems');
        const cartTotalElement = document.getElementById('cartTotal');
        const emptyCartMessage = document.getElementById('emptyCartMessage');

        if (!cartContainer) return;

        if (this.cartItems.length === 0) {
            if (emptyCartMessage) emptyCartMessage.style.display = 'block';
            if (cartContainer) cartContainer.innerHTML = '';
            if (cartTotalElement) cartTotalElement.textContent = '0 FCFA';
            return;
        }

        if (emptyCartMessage) emptyCartMessage.style.display = 'none';

        // Calculer le total
        const total = this.cartItems.reduce((sum, item) => {
            return sum + (item.price * item.quantity);
        }, 0);

        if (cartTotalElement) {
            cartTotalElement.textContent = this.formatPrice(total);
        }

        // Mettre à jour les éléments du panier
        this.updateCartItemsDisplay();
    }

    // Mettre à jour l'affichage des articles du panier
    updateCartItemsDisplay() {
        const cartContainer = document.getElementById('cartItems');
        if (!cartContainer) return;

        cartContainer.innerHTML = this.cartItems.map(item => `
            <div class="cart-item row align-items-center mb-3 pb-3 border-bottom">
                <div class="col-md-2">
                    <img src="assets/images/products/${item.image}" alt="${item.name}" class="img-fluid rounded">
                </div>
                <div class="col-md-4">
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="text-muted mb-0">${this.formatPrice(item.price)}</p>
                </div>
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary quantity-decrease" type="button" data-product-id="${item.id}">-</button>
                        <input type="number" class="form-control quantity-input text-center" value="${item.quantity}" min="1" data-product-id="${item.id}">
                        <button class="btn btn-outline-secondary quantity-increase" type="button" data-product-id="${item.id}">+</button>
                    </div>
                </div>
                <div class="col-md-2">
                    <strong>${this.formatPrice(item.price * item.quantity)}</strong>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-danger btn-sm remove-item" data-product-id="${item.id}" data-product-name="${item.name}">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');

        // Ajouter les événements pour les boutons +/-
        this.bindQuantityButtons();
    }

    // Lier les boutons de quantité
    bindQuantityButtons() {
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('quantity-decrease') || 
                e.target.closest('.quantity-decrease')) {
                const button = e.target.classList.contains('quantity-decrease') ? e.target : e.target.closest('.quantity-decrease');
                this.decreaseQuantity(button);
            }

            if (e.target.classList.contains('quantity-increase') || 
                e.target.closest('.quantity-increase')) {
                const button = e.target.classList.contains('quantity-increase') ? e.target : e.target.closest('.quantity-increase');
                this.increaseQuantity(button);
            }
        });
    }

    // Diminuer la quantité
    decreaseQuantity(button) {
        const productId = button.dataset.productId;
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        
        if (input && parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
            this.updateQuantity(input);
        }
    }

    // Augmenter la quantité
    increaseQuantity(button) {
        const productId = button.dataset.productId;
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        
        if (input) {
            input.value = parseInt(input.value) + 1;
            this.updateQuantity(input);
        }
    }

    // Formater le prix
    formatPrice(price) {
        return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
    }

    // Afficher une notification
    showNotification(message, type = 'info') {
        // Créer la notification
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        `;
        
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Supprimer automatiquement après 3 secondes
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }

    // Animation d'ajout au panier
    showAddToCartAnimation(button) {
        const originalText = button.innerHTML;
        
        // Animation de pulse
        button.style.transform = 'scale(0.95)';
        button.innerHTML = '<i class="fas fa-check"></i> Ajouté !';
        button.classList.remove('btn-primary');
        button.classList.add('btn-success');

        setTimeout(() => {
            button.style.transform = 'scale(1)';
            button.innerHTML = originalText;
            button.classList.remove('btn-success');
            button.classList.add('btn-primary');
        }, 1000);
    }

    // Calculer le total du panier
    calculateTotal() {
        return this.cartItems.reduce((total, item) => {
            return total + (item.price * item.quantity);
        }, 0);
    }

    // Vérifier si le panier est vide
    isEmpty() {
        return this.cartItems.length === 0;
    }

    // Obtenir le nombre total d'articles
    getTotalItems() {
        return this.cartItems.reduce((total, item) => total + item.quantity, 0);
    }
}

// Initialisation quand le DOM est chargé
document.addEventListener('DOMContentLoaded', function() {
    const cartManager = new CartManager();

    // Exposer globalement pour un accès facile
    window.cartManager = cartManager;

    // Gestion des messages flash
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('cart_message')) {
        const message = urlParams.get('cart_message');
        const type = urlParams.get('type') || 'success';
        cartManager.showNotification(decodeURIComponent(message), type);
    }

    // Animation des éléments du panier
    const cartItems = document.querySelectorAll('.cart-item');
    cartItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            item.style.transition = 'all 0.3s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, index * 100);
    });

    // Validation du formulaire de commande
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            if (cartManager.isEmpty()) {
                e.preventDefault();
                cartManager.showNotification('Votre panier est vide!', 'warning');
                return false;
            }

            const total = cartManager.calculateTotal();
            const userBalance = parseInt(document.getElementById('userBalance')?.value || 0);

            if (total > userBalance) {
                e.preventDefault();
                cartManager.showNotification('Solde insuffisant! Veuillez recharger votre compte.', 'error');
                return false;
            }

            // Afficher un indicateur de chargement
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Traitement...';
            submitButton.disabled = true;

            setTimeout(() => {
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            }, 3000);
        });
    }
});

// Fonctions utilitaires globales
window.CartUtils = {
    // Ajouter rapidement au panier
    quickAdd: function(productId, productName, productPrice, productImage) {
        if (window.cartManager) {
            const button = document.createElement('button');
            button.dataset.productId = productId;
            button.dataset.productName = productName;
            button.dataset.productPrice = productPrice;
            button.dataset.productImage = productImage;
            window.cartManager.addToCart(button);
        }
    },

    // Obtenir le nombre d'articles
    getItemCount: function() {
        return window.cartManager ? window.cartManager.getTotalItems() : 0;
    },

    // Vider le panier
    clear: function() {
        if (window.cartManager) {
            window.cartManager.clearCart();
        }
    },

    // Mettre à jour l'affichage
    refresh: function() {
        if (window.cartManager) {
            window.cartManager.updateCartDisplay();
        }
    }
};