<?php
function generateCardNumber() {
    $prefix = 'CARD';
    $timestamp = time();
    $random = mt_rand(1000, 9999);
    return $prefix . $timestamp . $random;
}

function activateTrialCard($userId, $pdo) {
    $cardNumber = generateCardNumber();
    $expiryDate = date('Y-m-d H:i:s', strtotime('+30 days'));
    
    $sql = "INSERT INTO client_cards (user_id, card_number, card_type, expiry_date) 
            VALUES (?, ?, 'gratuit', ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$userId, $cardNumber, $expiryDate]);
}

function purchasePremiumCard($userId, $pdo) {
    $cardNumber = generateCardNumber();
    $expiryDate = date('Y-m-d H:i:s', strtotime('+1 year'));
    
    $sql = "INSERT INTO client_cards (user_id, card_number, card_type, expiry_date) 
            VALUES (?, ?, 'premium', ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$userId, $cardNumber, $expiryDate]);
}

function hasValidCard($userId, $pdo) {
    $sql = "SELECT COUNT(*) as count 
            FROM client_cards 
            WHERE user_id = ? AND is_active = TRUE AND expiry_date > NOW()";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'] > 0;
}

function getCardInfo($userId, $pdo) {
    $sql = "SELECT * FROM client_cards 
            WHERE user_id = ? AND is_active = TRUE AND expiry_date > NOW() 
            ORDER BY created_at DESC 
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>