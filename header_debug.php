<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "=== DÉBUT HEADER DEBUG ===<br>";

// Test config
require_once 'config.php';
echo "✅ Config chargée<br>";

// Test auth
require_once 'auth.php';
echo "✅ Auth chargée<br>";

// Test functions
require_once 'functions.php';
echo "✅ Functions chargée<br>";

echo "Session user_type: " . ($_SESSION['user_type'] ?? 'Non défini') . "<br>";
echo "=== FIN HEADER DEBUG ===<br>";
?>