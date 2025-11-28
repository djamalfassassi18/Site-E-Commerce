-- Création de la base de données
CREATE DATABASE IF NOT EXISTS ecommerce_shop;
USE ecommerce_shop;

-- Table des utilisateurs
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone VARCHAR(20),
    user_type ENUM('client', 'admin', 'proprietaire') DEFAULT 'client',
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des cartes clients
CREATE TABLE client_cards (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    card_type ENUM('gratuit', 'premium') DEFAULT 'gratuit',
    is_active BOOLEAN DEFAULT TRUE,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expiry_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_active_card (user_id, is_active) -- Un utilisateur ne peut avoir qu'une carte active
);

-- Table des catégories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des produits
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    category_id INT,
    image_url VARCHAR(255),
    stock_quantity INT DEFAULT 0 CHECK (stock_quantity >= 0),
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Table du panier
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1 CHECK (quantity > 0),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id) -- Éviter les doublons
);

-- Table des commandes
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL CHECK (total_amount >= 0),
    status ENUM('pending', 'paid', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table des détails de commande
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(10,2) NOT NULL CHECK (unit_price >= 0),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Table des transactions
CREATE TABLE transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL CHECK (amount != 0),
    transaction_type ENUM('deposit', 'purchase', 'refund', 'card_purchase') NOT NULL,
    payment_method ENUM('carte', 'momo', 'wave', 'espèce', 'solde') NOT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reference VARCHAR(100), -- Référence unique pour le paiement
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table des notifications
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    notification_type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ====================================================================
-- INSERTION DES DONNÉES INITIALES
-- ====================================================================

-- Insertion des comptes par défaut
INSERT INTO users (email, password, first_name, last_name, user_type, balance) VALUES 
('admin@boutique.com', MD5('admin123'), 'Admin', 'Boutique', 'admin', 0.00),
('proprietaire@boutique.com', MD5('prop123'), 'Propriétaire', 'Boutique', 'proprietaire', 100000.00);

-- Insertion des catégories
INSERT INTO categories (name, description, image_url) VALUES 
('T-shirts', 'T-shirts de toutes tailles et styles pour hommes et femmes', 'tshirts.jpg'),
('Pantalons', 'Pantalons décontractés et élégants pour toutes occasions', 'pantalons.jpg'),
('Robes', 'Robes élégantes, décontractées et de soirée', 'robes.jpg'),
('Chapeaux', 'Chapeaux et casquettes pour compléter votre look', 'chapeaux.jpg');

-- Insertion de produits d'exemple
INSERT INTO products (name, description, price, category_id, image_url, stock_quantity, created_by) VALUES 
('T-shirt Blanc Classique', 'T-shirt 100% coton, coupe classique', 5000, 1, 'tshirt-blanc.jpg', 50, 1),
('Jean Slim Noir', 'Jean slim noir, coupe moderne', 15000, 2, 'jean-slim-noir.jpg', 30, 1),
('Robe d''Été Florale', 'Robe légère à motif floral, parfaite pour l''été', 12000, 3, 'robe-ete-florale.jpg', 25, 1),
('Casquette Baseball', 'Casquette ajustable, style baseball', 6000, 4, 'casquette-baseball.jpg', 40, 1);

-- ====================================================================
-- INDEX POUR LES PERFORMANCES
-- ====================================================================

-- Index pour la table users
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_type ON users(user_type);
CREATE INDEX idx_users_balance ON users(balance);

-- Index pour la table client_cards
CREATE INDEX idx_cards_user ON client_cards(user_id);
CREATE INDEX idx_cards_active ON client_cards(is_active);
CREATE INDEX idx_cards_expiry ON client_cards(expiry_date);

-- Index pour la table products
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_active ON products(is_active);
CREATE INDEX idx_products_price ON products(price);
CREATE INDEX idx_products_stock ON products(stock_quantity);

-- Index pour la table cart
CREATE INDEX idx_cart_user ON cart(user_id);
CREATE INDEX idx_cart_product ON cart(product_id);
CREATE INDEX idx_cart_user_product ON cart(user_id, product_id);

-- Index pour la table orders
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_date ON orders(created_at);
CREATE INDEX idx_orders_amount ON orders(total_amount);

-- Index pour la table order_items
CREATE INDEX idx_order_items_order ON order_items(order_id);
CREATE INDEX idx_order_items_product ON order_items(product_id);

-- Index pour la table transactions
CREATE INDEX idx_transactions_user ON transactions(user_id);
CREATE INDEX idx_transactions_date ON transactions(transaction_date);
CREATE INDEX idx_transactions_type ON transactions(transaction_type);
CREATE INDEX idx_transactions_status ON transactions(status);

-- Index pour la table notifications
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_read ON notifications(is_read);
CREATE INDEX idx_notifications_date ON notifications(created_at);

-- ====================================================================
-- VÉRIFICATIONS FINALES
-- ====================================================================

SELECT 'Base de données initialisée avec succès!' as message;

-- Affichage des comptes créés
SELECT 
    'COMPTES CRÉÉS :' as info,
    email,
    user_type as type,
    CONCAT('Mot de passe: ', 
        CASE 
            WHEN email = 'admin@boutique.com' THEN 'admin123'
            WHEN email = 'proprietaire@boutique.com' THEN 'prop123'
        END
    ) as password,
    CONCAT('Solde: ', balance, ' FCFA') as solde
FROM users 
WHERE user_type IN ('admin', 'proprietaire');

-- Vérification des données insérées
SELECT 'CATÉGORIES:' as info;
SELECT id, name, description FROM categories;

SELECT 'PRODUITS:' as info;
SELECT p.id, p.name, p.price, c.name as categorie, p.stock_quantity 
FROM products p 
JOIN categories c ON p.category_id = c.id;