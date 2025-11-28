// Gestion du compteur du panier dans le header
class HeaderCart {
    constructor() {
        this.init();
    }

    init() {
        this.updateCartCount();
        this.bindCartEvents();
    }

    // Mettre à jour le compteur du panier
    updateCartCount() {
        const cartCountElements = document.querySelectorAll('.cart-count');
        
        // Récupérer le nombre d'articles via AJAX
        this.fetchCartCount().then(count => {
            cartCountElements.forEach(element => {
                if (count > 0) {
                    element.textContent = count;
                    element.style.display = 'inline-block';
                } else {
                    element.style.display = 'none';
                }
            });
        });
    }

    // Récupérer le nombre d'articles du panier
    async fetchCartCount() {
        try {
            const response = await fetch('get_cart_count.php');
            const data = await response.json();
            
            if (data.success) {
                return data.count;
            } else {
                console.error('Erreur:', data.message);
                return 0;
            }
        } catch (error) {
            console.error('Erreur de connexion:', error);
            return 0;
        }
    }

    // Lier les événements du panier
    bindCartEvents() {
        // Écouter les mises à jour du panier
        document.addEventListener('cartUpdated', () => {
            this.updateCartCount();
        });

        // Mettre à jour périodiquement (au cas où)
        setInterval(() => {
            this.updateCartCount();
        }, 30000); // Toutes les 30 secondes
    }
}

// Initialiser quand le DOM est chargé
document.addEventListener('DOMContentLoaded', function() {
    const headerCart = new HeaderCart();
    window.headerCart = headerCart;
});

// Émettre un événement quand le panier est mis à jour
function emitCartUpdate() {
    const event = new CustomEvent('cartUpdated');
    document.dispatchEvent(event);
}

// Fonction pour forcer la mise à jour du compteur
window.updateHeaderCart = function() {
    if (window.headerCart) {
        window.headerCart.updateCartCount();
    }
};