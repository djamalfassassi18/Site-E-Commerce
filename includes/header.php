<?php
// S'assurer que les erreurs sont affichées
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure les dépendances dans le bon ordre
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';

// Déterminer la base URL
$base_url = '/ecommerce_shop';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique E-commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $base_url; ?>/index.php">
                <i class="fas fa-shopping-bag"></i> FASSPERSO
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_url; ?>/index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_url; ?>/products.php">Tous les Produits</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Catégories
                        </a>
                        <ul class="dropdown-menu">
                            <?php
                            $categories = $functions->getAllCategories();
                            foreach ($categories as $category) {
                                echo "<li><a class='dropdown-item' href='{$base_url}/category.php?id={$category['id']}'>{$category['name']}</a></li>";
                            }
                            ?>
                        </ul>
                    </li>
                    
                    <!-- LIENS ADMIN/PROPRIETAIRE VISIBLES -->
                    <?php if ($auth->isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="<?php echo $base_url; ?>/admin/dashboard.php">
                                <i class="fas fa-cog"></i> Administration
                            </a>
                        </li>
                    <?php elseif ($auth->isProprietaire()): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="<?php echo $base_url; ?>/proprietaire/dashboard.php">
                                <i class="fas fa-chart-line"></i> Tableau de Bord
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($auth->isLoggedIn() && $auth->isClient()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_url; ?>/cart.php">
                                <i class="fas fa-shopping-cart"></i> Panier
                                <?php
                                $cartItems = $functions->getCartItems($_SESSION['user_id']);
                                $itemCount = count($cartItems);
                                if ($itemCount > 0): ?>
                                    <span class="badge bg-primary cart-count"><?php echo $itemCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if ($auth->isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['first_name']; ?>
                                (<?php echo number_format($_SESSION['balance'], 0, ',', ' '); ?> FCFA)
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>/profile.php">
                                    <i class="fas fa-user-circle"></i> Mon Profil
                                </a></li>
                                <?php if ($auth->isAdmin()): ?>
                                    <li><a class="dropdown-item" href="<?php echo $base_url; ?>/admin/dashboard.php">
                                        <i class="fas fa-cog"></i> Administration
                                    </a></li>
                                <?php elseif ($auth->isProprietaire()): ?>
                                    <li><a class="dropdown-item" href="<?php echo $base_url; ?>/proprietaire/dashboard.php">
                                        <i class="fas fa-chart-line"></i> Tableau de Bord
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_url; ?>/login.php">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_url; ?>/register.php">Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">