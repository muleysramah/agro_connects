<?php
// includes/functions.php

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user role - ADMIN can do everything
function hasRole($role) {
    // Admin has access to all roles
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        return true;
    }
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

// Check if user has EXACTLY this role (strict)
function hasExactRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /agoro/login.php');
        exit();
    }
}

// Redirect if doesn't have specific role (ADMIN allowed)
function requireRole($role) {
    requireLogin();
    // Admin can access any page
    if (hasRole('admin')) {
        return true;
    }
    if (!hasExactRole($role)) {
        header('Location: /agoro/index.php');
        exit();
    }
}

// Get user data by ID
function getUserById($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Get all products with farmer info
function getAllProducts($pdo, $limit = null) {
    $sql = "SELECT p.*, u.fullname, u.phone, u.location 
            FROM products p 
            JOIN users u ON p.farmer_id = u.id 
            WHERE p.status = 'available' 
            ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get products by farmer
function getProductsByFarmer($pdo, $farmer_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE farmer_id = ? ORDER BY created_at DESC");
    $stmt->execute([$farmer_id]);
    return $stmt->fetchAll();
}

// Add a product
function addProduct($pdo, $farmer_id, $name, $quantity, $unit, $price) {
    $stmt = $pdo->prepare("INSERT INTO products (farmer_id, name, quantity, unit, price) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$farmer_id, $name, $quantity, $unit, $price]);
}

// Send a message
function sendMessage($pdo, $sender_id, $receiver_id, $product_id, $message) {
    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, product_id, message) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$sender_id, $receiver_id, $product_id, $message]);
}

// Get unread message count
function getUnreadCount($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM messages WHERE receiver_id = ? AND is_read = 0");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    return $result['count'];
}

// Get market prices
function getMarketPrices($pdo, $limit = 10) {
    $stmt = $pdo->prepare("SELECT * FROM market_prices ORDER BY date DESC LIMIT :limit");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get extension tips
function getExtensionTips($pdo, $limit = 5) {
    $stmt = $pdo->prepare("SELECT * FROM extension_tips ORDER BY created_at DESC LIMIT :limit");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

// Display success/error messages
function displayMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'info';
        $msg = $_SESSION['message'];
        echo "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $msg
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['message'], $_SESSION['message_type']);
    }
}

// Set session message
function setMessage($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}
?>