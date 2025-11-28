<?php
session_start();

// Message de déconnexion
$_SESSION['success_message'] = "Vous avez été déconnecté avec succès.";

// Nettoyer toutes les variables de session
$_SESSION = array();

// Supprimer le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session
session_destroy();

// Redirection vers la page de connexion
header("Location: /ecommerce_shop/login.php");
exit();
?>