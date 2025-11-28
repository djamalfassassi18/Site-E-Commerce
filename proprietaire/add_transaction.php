<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!$auth->isProprietaire()) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId = intval($_POST['user_id']);
    $amount = floatval($_POST['amount']);
    $transactionType = sanitize($_POST['transaction_type']);
    $paymentMethod = sanitize($_POST['payment_method']);
    
    if ($amount > 0) {
        if ($transactionType == 'deposit') {
            $functions->rechargeBalance($userId, $amount, $paymentMethod);
        } else {
            // Remboursement - logique à implémenter
        }
        
        $_SESSION['success_message'] = "Transaction effectuée avec succès!";
    } else {
        $_SESSION['error_message'] = "Montant invalide.";
    }
}

header("Location: users.php");
exit;
?>