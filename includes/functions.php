<?php
require_once 'config.php';

class EcommerceFunctions {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Vérifier si l'utilisateur a une carte valide
    public function hasValidCard($userId) {
        $sql = "SELECT COUNT(*) as count FROM client_cards WHERE user_id = ? AND is_active = TRUE AND (expiry_date IS NULL OR expiry_date > NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    // Obtenir les informations de la carte
    public function getCardInfo($userId) {
        $sql = "SELECT * FROM client_cards WHERE user_id = ? AND is_active = TRUE AND (expiry_date IS NULL OR expiry_date > NOW()) ORDER BY created_at DESC LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Gestion des produits
    public function getAllProducts($categoryId = null) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        
        $params = [];
        
        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProductsByCategory($categoryId, $limit = null) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = ?";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$categoryId, $limit]);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$categoryId]);
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProductById($id) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function addProduct($name, $description, $price, $categoryId, $imageUrl, $stock, $createdBy) {
        try {
            $sql = "INSERT INTO products (name, description, price, category_id, image_url, stock_quantity, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$name, $description, $price, $categoryId, $imageUrl, $stock, $createdBy]);
        } catch (PDOException $e) {
            error_log("Erreur ajout produit: " . $e->getMessage());
            return false;
        }
    }
    
    public function updateProduct($id, $name, $description, $price, $categoryId, $imageUrl, $stock) {
        try {
            $sql = "UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, image_url = ?, stock_quantity = ? 
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$name, $description, $price, $categoryId, $imageUrl, $stock, $id]);
        } catch (PDOException $e) {
            error_log("Erreur modification produit: " . $e->getMessage());
            return false;
        }
    }
    
    public function deleteProduct($id) {
        try {
            $sql = "DELETE FROM products WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erreur suppression produit: " . $e->getMessage());
            return false;
        }
    }
    
    // Gestion des catégories
    public function getAllCategories() {
        try {
            $sql = "SELECT * FROM categories ORDER BY name";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération catégories: " . $e->getMessage());
            return [];
        }
    }
    
    // Gestion du panier
    public function addToCart($userId, $productId, $quantity = 1) {
        try {
            // Vérifier si le produit est déjà dans le panier
            $sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId, $productId]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existing) {
                $sql = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute([$quantity, $userId, $productId]);
            } else {
                $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute([$userId, $productId, $quantity]);
            }
        } catch (PDOException $e) {
            error_log("Erreur ajout au panier: " . $e->getMessage());
            return false;
        }
    }
    
    public function getCartItems($userId) {
        try {
            $sql = "SELECT c.*, p.name, p.price, p.image_url, p.stock_quantity, 
                           cat.name as category_name,
                           (c.quantity * p.price) as total_price
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    LEFT JOIN categories cat ON p.category_id = cat.id
                    WHERE c.user_id = ? 
                    ORDER BY c.added_at DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération panier: " . $e->getMessage());
            return [];
        }
    }
    
    public function getCartTotal($userId) {
        try {
            $sql = "SELECT SUM(c.quantity * p.price) as total 
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    WHERE c.user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Erreur calcul total panier: " . $e->getMessage());
            return 0;
        }
    }
    
    public function removeFromCart($userId, $productId) {
        try {
            $sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$userId, $productId]);
        } catch (PDOException $e) {
            error_log("Erreur suppression du panier: " . $e->getMessage());
            return false;
        }
    }
    
    public function clearCart($userId) {
        try {
            $sql = "DELETE FROM cart WHERE user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$userId]);
        } catch (PDOException $e) {
            error_log("Erreur vidage panier: " . $e->getMessage());
            return false;
        }
    }
    
    public function updateCartQuantity($userId, $productId, $quantity) {
        try {
            if ($quantity <= 0) {
                return $this->removeFromCart($userId, $productId);
            }
            
            $sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$quantity, $userId, $productId]);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour quantité: " . $e->getMessage());
            return false;
        }
    }
    
    // Gestion des commandes
    public function createOrder($userId, $cartItems) {
        $total = $this->getCartTotal($userId);
        
        $this->pdo->beginTransaction();
        
        try {
            // Créer la commande
            $sql = "INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId, $total]);
            $orderId = $this->pdo->lastInsertId();
            
            // Ajouter les articles de la commande
            foreach ($cartItems as $item) {
                $sql = "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
                
                // Mettre à jour le stock
                $sql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            // Vider le panier
            $this->clearCart($userId);
            
            $this->pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Erreur création commande: " . $e->getMessage());
            return false;
        }
    }
    
    public function getUserOrders($userId) {
        try {
            $sql = "SELECT o.*, 
                           (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
                    FROM orders o 
                    WHERE o.user_id = ? 
                    ORDER BY o.order_date DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération commandes: " . $e->getMessage());
            return [];
        }
    }
    
    public function getOrderDetails($orderId) {
        try {
            $sql = "SELECT oi.*, p.name, p.image_url
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$orderId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération détails commande: " . $e->getMessage());
            return [];
        }
    }
    
    // Gestion des transactions
    public function createTransaction($userId, $amount, $type, $method, $status = 'pending') {
        try {
            $sql = "INSERT INTO transactions (user_id, amount, type, payment_method, status) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$userId, $amount, $type, $method, $status]);
        } catch (PDOException $e) {
            error_log("Erreur création transaction: " . $e->getMessage());
            return false;
        }
    }
    
    public function processPayment($userId, $amount, $method) {
        $this->pdo->beginTransaction();
        
        try {
            // Vérifier le solde
            $sql = "SELECT balance FROM users WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user['balance'] < $amount) {
                throw new Exception("Solde insuffisant");
            }
            
            // Déduire le montant du client
            $sql = "UPDATE users SET balance = balance - ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$amount, $userId]);
            
            // Ajouter le montant au propriétaire
            $sql = "UPDATE users SET balance = balance + ? WHERE user_type = 'proprietaire'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$amount]);
            
            // Enregistrer la transaction
            $this->createTransaction($userId, $amount, 'purchase', $method, 'completed');
            
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Erreur traitement paiement: " . $e->getMessage());
            return false;
        }
    }
    
    public function rechargeBalance($userId, $amount, $method) {
        $this->pdo->beginTransaction();
        
        try {
            // Ajouter le montant au client
            $sql = "UPDATE users SET balance = balance + ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$amount, $userId]);
            
            // Enregistrer la transaction
            $this->createTransaction($userId, $amount, 'deposit', $method, 'completed');
            
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Erreur recharge solde: " . $e->getMessage());
            return false;
        }
    }
    
    public function getUserTransactions($userId) {
        try {
            $sql = "SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération transactions: " . $e->getMessage());
            return [];
        }
    }
    
    // Fonctions statistiques pour l'admin/propriétaire
    public function getTotalSales() {
        try {
            $sql = "SELECT SUM(total_amount) as total_sales FROM orders WHERE status = 'completed'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total_sales'] ?? 0;
        } catch (PDOException $e) {
            error_log("Erreur calcul ventes totales: " . $e->getMessage());
            return 0;
        }
    }
    
    public function getTotalUsers() {
        try {
            $sql = "SELECT COUNT(*) as total FROM users WHERE user_type = 'client'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Erreur calcul utilisateurs: " . $e->getMessage());
            return 0;
        }
    }
    
    public function getTotalProducts() {
        try {
            $sql = "SELECT COUNT(*) as total FROM products";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Erreur calcul produits: " . $e->getMessage());
            return 0;
        }
    }
}

$functions = new EcommerceFunctions($pdo);
?>