<?php
// admin/dashboard.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$total_users = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'farmer'");
$total_farmers = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'buyer'");
$total_buyers = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
$total_products = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM products WHERE status = 'available'");
$available_products = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM messages");
$total_messages = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM market_prices");
$total_prices = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM extension_tips");
$total_tips = $stmt->fetch()['total'];

// Recent activities
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
$recent_users = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
$recent_products = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">Admin Dashboard</h1>
        <p>Welcome, <?php echo sanitize($_SESSION['user_name']); ?>! Manage the entire platform from here.</p>
    </div>
</div>

<!-- Stats Cards Row 1 -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Users</h6>
                        <h2 class="mb-0"><?php echo $total_users; ?></h2>
                        <small><?php echo $total_farmers; ?> Farmers | <?php echo $total_buyers; ?> Buyers</small>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Products</h6>
                        <h2 class="mb-0"><?php echo $total_products; ?></h2>
                        <small><?php echo $available_products; ?> Available</small>
                    </div>
                    <i class="fas fa-boxes fa-3x opacity-50"></i>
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
                        <small>Total conversations</small>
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
                        <h6 class="card-title">Content</h6>
                        <h2 class="mb-0"><?php echo $total_prices + $total_tips; ?></h2>
                        <small><?php echo $total_prices; ?> Prices | <?php echo $total_tips; ?> Tips</small>
                    </div>
                    <i class="fas fa-newspaper fa-3x opacity-50"></i>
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
                <a href="manage_users.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-users"></i> Manage Users
                </a>
                <a href="manage_products.php" class="btn btn-outline-success me-2">
                    <i class="fas fa-boxes"></i> Manage Products
                </a>
                <a href="market_prices.php" class="btn btn-outline-info me-2">
                    <i class="fas fa-chart-line"></i> Market Prices
                </a>
                <a href="extension_tips.php" class="btn btn-outline-warning">
                    <i class="fas fa-lightbulb"></i> Extension Tips
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users & Products -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user-plus"></i> Recent Registrations</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_users)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Name</th><th>Role</th><th>Phone</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_users as $user): ?>
                                    <tr>
                                        <td><?php echo sanitize($user['fullname']); ?></td>
                                        <td><span class="badge bg-<?php echo $user['role'] == 'farmer' ? 'success' : 'info'; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                        <td><?php echo sanitize($user['phone']); ?></td>
                                        <td><?php echo date('M d', strtotime($user['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No users yet.</p>
                <?php endif; ?>
                <a href="manage_users.php" class="btn btn-sm btn-primary">View All Users →</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Recent Products</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_products)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Product</th><th>Farmer ID</th><th>Price</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_products as $product): ?>
                                    <tr>
                                        <td><?php echo sanitize($product['name']); ?></td>
                                        <td>#<?php echo $product['farmer_id']; ?></td>
                                        <td>₵<?php echo number_format($product['price'], 2); ?></td>
                                        <td><span class="badge bg-<?php echo $product['status'] == 'available' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($product['status']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No products yet.</p>
                <?php endif; ?>
                <a href="manage_products.php" class="btn btn-sm btn-success">View All Products →</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>