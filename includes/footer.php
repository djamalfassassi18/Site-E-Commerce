<?php
// Vérifier si on est dans l'admin ou non pour ajuster les chemins
$is_admin_page = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
$is_proprietaire_page = strpos($_SERVER['REQUEST_URI'], '/proprietaire/') !== false;

if ($is_admin_page) {
    $base_path = '../';
} elseif ($is_proprietaire_page) {
    $base_path = '../';
} else {
    $base_path = '';
}
?>

    </div> <!-- Fermeture du container -->

    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>MaBoutique</h5>
                    <p>Votre boutique en ligne de confiance pour les vêtements et accessoires de qualité.</p>
                </div>
                <div class="col-md-4">
                    <h5>Liens Rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo $base_path; ?>index.php" class="text-white">Accueil</a></li>
                        <li><a href="<?php echo $base_path; ?>products.php" class="text-white">Produits</a></li>
                        <li><a href="<?php echo $base_path; ?>cart.php" class="text-white">Panier</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p><i class="fas fa-envelope"></i> contact@maboutique.com</p>
                    <p><i class="fas fa-phone"></i> +229 XX XX XX XX</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2024 MaBoutique. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Nos scripts -->
    <?php if (!$is_admin_page && !$is_proprietaire_page): ?>
        <script src="<?php echo $base_path; ?>assets/js/main.js"></script>
        <script src="<?php echo $base_path; ?>assets/js/header-cart.js"></script>
        <script src="<?php echo $base_path; ?>assets/js/cart.js"></script>
    <?php endif; ?>
</body>
</html>