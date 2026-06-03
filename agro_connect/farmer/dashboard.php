<?php
// farmer/dashboard.php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Only farmers can access
requireRole('farmer');

$farmer_id = $_SESSION['user_id'];
$farmer_name = $_SESSION['user_name'];

// Get statistics
// Total products
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM products WHERE farmer_id = ?");
$stmt->execute([$farmer_id]);
$total_products = $stmt->fetch()['total'];

// Available products
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM products WHERE farmer_id = ? AND status = 'available'");
$stmt->execute([$farmer_id]);
$available_products = $stmt->fetch()['total'];

// Total messages received
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM messages WHERE receiver_id = ?");
$stmt->execute([$farmer_id]);
$total_messages = $stmt->fetch()['total'];

// Unread messages
$unread_messages = getUnreadCount($pdo, $farmer_id);

// Recent products
$recent_products = getProductsByFarmer($pdo, $farmer_id);
$recent_products = array_slice($recent_products, 0, 5);

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">Welcome, <?php echo sanitize($farmer_name); ?>!</h1>
        <p class="lead">Manage your farm products and connect with buyers directly.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Products</h6>
                        <h2 class="mb-0"><?php echo $total_products; ?></h2>
                    </div>
                    <i class="fas fa-boxes fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Available Products</h6>
                        <h2 class="mb-0"><?php echo $available_products; ?></h2>
                    </div>
                    <i class="fas fa-check-circle fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Messages</h6>
                        <h2 class="mb-0"><?php echo $total_messages; ?></h2>
                    </div>
                    <i class="fas fa-envelope fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Unread</h6>
                        <h2 class="mb-0"><?php echo $unread_messages; ?></h2>
                    </div>
                    <i class="fas fa-bell fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="add_product.php" class="btn btn-success me-2">
                    <i class="fas fa-plus-circle"></i> Add New Product
                </a>
                <a href="my_products.php" class="btn btn-outline-success me-2">
                    <i class="fas fa-list"></i> View All Products
                </a>
                <a href="messages.php" class="btn btn-outline-info">
                    <i class="fas fa-envelope"></i> Check Messages
                    <?php if ($unread_messages > 0): ?>
                        <span class="badge bg-danger"><?php echo $unread_messages; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="row">
    <div class="col">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-history"></i> Recent Products</h5>
                <a href="my_products.php" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_products)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_products as $product): ?>
                                    <tr>
                                        <td><?php echo sanitize($product['name']); ?></td>
                                        <td><?php echo sanitize($product['quantity'] . ' ' . $product['unit']); ?></td>
                                        <td>₵<?php echo number_format($product['price'], 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $product['status'] == 'available' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($product['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                        <td>
                                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('<?php echo $product['name']; ?>')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        You haven't added any products yet. 
                        <a href="add_product.php" class="alert-link">Click here to add your first product</a>.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>