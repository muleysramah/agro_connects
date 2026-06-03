<?php
// buyer/browse_products.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('buyer');

// Search and filter
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$sql = "SELECT p.*, u.fullname, u.phone, u.location 
        FROM products p 
        JOIN users u ON p.farmer_id = u.id 
        WHERE p.status = 'available'";

$params = [];

if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR u.fullname LIKE ? OR u.location LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param]);
}

if (!empty($min_price)) {
    $sql .= " AND p.price >= ?";
    $params[] = $min_price;
}

if (!empty($max_price)) {
    $sql .= " AND p.price <= ?";
    $params[] = $max_price;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">Browse Products</h1>
        <p>Find fresh produce directly from farmers near you.</p>
    </div>
</div>

<!-- Search and Filter -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Search by product, farmer, or location..." value="<?php echo sanitize($search); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Min Price (₵)</label>
                        <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?php echo sanitize($min_price); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Max Price (₵)</label>
                        <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo sanitize($max_price); ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="browse_products.php" class="btn btn-secondary w-100 ms-2">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Results Count -->
<div class="row mb-3">
    <div class="col">
        <p class="text-muted">Found <?php echo count($products); ?> product(s)</p>
    </div>
</div>

<!-- Products Grid -->
<div class="row">
    <?php if (empty($products)): ?>
        <div class="col">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No products found matching your criteria.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm product-card">
                    <div class="card-body">
                        <h5 class="card-title product-title"><?php echo sanitize($product['name']); ?></h5>
                        <p class="card-text">
                            <strong><i class="fas fa-user"></i> Farmer:</strong> <?php echo sanitize($product['fullname']); ?><br>
                            <strong><i class="fas fa-map-marker-alt"></i> Location:</strong> <?php echo sanitize($product['location']); ?><br>
                            <strong><i class="fas fa-weight-hanging"></i> Quantity:</strong> <?php echo sanitize($product['quantity'] . ' ' . $product['unit']); ?><br>
                            <strong><i class="fas fa-phone"></i> Phone:</strong> <?php echo sanitize($product['phone']); ?><br>
                            <span class="price">₵<?php echo number_format($product['price'], 2); ?></span>
                        </p>
                        <a href="contact.php?product_id=<?php echo $product['id']; ?>" class="btn btn-success w-100">
                            <i class="fas fa-envelope"></i> Contact Farmer
                        </a>
                    </div>
                    <div class="card-footer text-muted small">
                        Listed: <?php echo date('M d, Y', strtotime($product['created_at'])); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>