<?php
// buyer/dashboard.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('buyer');

$buyer_id = $_SESSION['user_id'];
$buyer_name = $_SESSION['user_name'];

// Get statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM messages WHERE sender_id = ?");
$stmt->execute([$buyer_id]);
$messages_sent = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM transactions WHERE buyer_id = ? AND status = 'completed'");
$stmt->execute([$buyer_id]);
$purchases = $stmt->fetch()['total'];

// Get recent products
$recent_products = getAllProducts($pdo, 6);

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">Welcome, <?php echo sanitize($buyer_name); ?>!</h1>
        <p class="lead">Find fresh farm produce directly from farmers.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Messages Sent</h6>
                        <h2 class="mb-0"><?php echo $messages_sent; ?></h2>
                    </div>
                    <i class="fas fa-paper-plane fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Purchases Made</h6>
                        <h2 class="mb-0"><?php echo $purchases; ?></h2>
                    </div>
                    <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card bg-info text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Active Products</h6>
                        <h2 class="mb-0"><?php echo count($recent_products); ?></h2>
                    </div>
                    <i class="fas fa-seedling fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Browse Products Button -->
<div class="row mb-4">
    <div class="col">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Ready to buy fresh produce?</h5>
                <a href="browse_products.php" class="btn btn-success btn-lg">
                    <i class="fas fa-search"></i> Browse All Products
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="row mb-4">
    <div class="col">
        <h2 class="text-success">Recently Added Products</h2>
        <hr>
    </div>
</div>

<div class="row">
    <?php if (!empty($recent_products)): ?>
        <?php foreach ($recent_products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo sanitize($product['name']); ?></h5>
                        <p class="card-text">
                            <strong>Farmer:</strong> <?php echo sanitize($product['fullname']); ?><br>
                            <strong>Location:</strong> <?php echo sanitize($product['location']); ?><br>
                            <strong>Quantity:</strong> <?php echo sanitize($product['quantity'] . ' ' . $product['unit']); ?><br>
                            <span class="price">₵<?php echo number_format($product['price'], 2); ?></span>
                        </p>
                        <a href="contact.php?product_id=<?php echo $product['id']; ?>" class="btn btn-success">
                            <i class="fas fa-envelope"></i> Contact Farmer
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col">
            <div class="alert alert-info">No products available at the moment.</div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>