<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaBoutique - Debug</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header_debug.php'; ?>

    <div class="container mt-4">
        <h1>Page d'accueil - Version Debug</h1>
        
        <?php
        echo "<h2>Test des fonctions</h2>";
        
        // Test categories
        try {
            $categories = $functions->getAllCategories();
            echo "✅ Categories: " . count($categories) . " trouvées<br>";
        } catch (Exception $e) {
            echo "❌ Erreur categories: " . $e->getMessage() . "<br>";
        }
        
        // Test products
        try {
            $products = $functions->getAllProducts();
            echo "✅ Produits: " . count($products) . " trouvés<br>";
        } catch (Exception $e) {
            echo "❌ Erreur produits: " . $e->getMessage() . "<br>";
        }
        ?>
    </div>
</body>
</html>