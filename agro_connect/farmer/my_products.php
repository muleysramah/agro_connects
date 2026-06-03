<?php
// farmer/my_products.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('farmer');

$farmer_id = $_SESSION['user_id'];

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action === 'mark_sold') {
        $stmt = $pdo->prepare("UPDATE products SET status = 'sold' WHERE id = ? AND farmer_id = ?");
        $stmt->execute([$product_id, $farmer_id]);
        setMessage('Product marked as sold!', 'success');
    } elseif ($action === 'mark_available') {
        $stmt = $pdo->prepare("UPDATE products SET status = 'available' WHERE id = ? AND farmer_id = ?");
        $stmt->execute([$product_id, $farmer_id]);
        setMessage('Product is now available again!', 'success');
    }
    header('Location: my_products.php');
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $product_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND farmer_id = ?");
    $stmt->execute([$product_id, $farmer_id]);
    setMessage('Product deleted successfully!', 'success');
    header('Location: my_products.php');
    exit();
}

// Get filter
$filter = $_GET['filter'] ?? 'all';
if ($filter === 'available') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE farmer_id = ? AND status = 'available' ORDER BY created_at DESC");
} elseif ($filter === 'sold') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE farmer_id = ? AND status = 'sold' ORDER BY created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE farmer_id = ? ORDER BY created_at DESC");
}
$stmt->execute([$farmer_id]);
$products = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">My Products</h1>
        <p>Manage all your farm products here.</p>
    </div>
    <div class="col-auto">
        <a href="add_product.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>
</div>

<!-- Filter Tabs -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo $filter == 'all' ? 'active' : ''; ?>" href="?filter=all">
            All Products
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $filter == 'available' ? 'active' : ''; ?>" href="?filter=available">
            Available
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $filter == 'sold' ? 'active' : ''; ?>" href="?filter=sold">
            Sold
        </a>
    </li>
</ul>

<?php if (empty($products)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> You haven't added any products yet.
        <a href="add_product.php" class="alert-link">Click here to add your first product</a>.
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo sanitize($product['name']); ?></h5>
                        <p class="card-text">
                            <strong>Quantity:</strong> <?php echo sanitize($product['quantity'] . ' ' . $product['unit']); ?><br>
                            <strong>Price:</strong> <span class="text-success fw-bold">₵<?php echo number_format($product['price'], 2); ?></span><br>
                            <strong>Status:</strong> 
                            <span class="badge bg-<?php echo $product['status'] == 'available' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($product['status']); ?>
                            </span><br>
                            <strong>Added:</strong> <?php echo date('M d, Y', strtotime($product['created_at'])); ?>
                        </p>
                    </div>
                    <div class="card-footer bg-white">
                        <?php if ($product['status'] == 'available'): ?>
                            <a href="?action=mark_sold&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Mark this product as sold?')">
                                <i class="fas fa-check-circle"></i> Mark Sold
                            </a>
                        <?php else: ?>
                            <a href="?action=mark_available&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Make this product available again?')">
                                <i class="fas fa-undo"></i> Make Available
                            </a>
                        <?php endif; ?>
                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('<?php echo $product['name']; ?>')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>