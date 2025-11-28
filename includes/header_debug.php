<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<div style='background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb;'>";
echo "<strong>=== DÉBUT HEADER DEBUG ===</strong><br>";

// Test config
try {
    require_once 'config.php';
    echo "✅ Config chargée<br>";
} catch (Exception $e) {
    echo "❌ Erreur config: " . $e->getMessage() . "<br>";
}

// Test auth
try {
    require_once 'auth.php';
    echo "✅ Auth chargée - User: " . ($_SESSION['first_name'] ?? 'Non connecté') . "<br>";
} catch (Exception $e) {
    echo "❌ Erreur auth: " . $e->getMessage() . "<br>";
}

// Test functions
try {
    require_once 'functions.php';
    echo "✅ Functions chargée<br>";
} catch (Exception $e) {
    echo "❌ Erreur functions: " . $e->getMessage() . "<br>";
}

echo "Session user_type: " . ($_SESSION['user_type'] ?? 'Non défini') . "<br>";
echo "<strong>=== FIN HEADER DEBUG ===</strong>";
echo "</div>";
?>