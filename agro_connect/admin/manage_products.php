<?php
// admin/manage_products.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

// Handle delete product
if (isset($_GET['delete'])) {
    $product_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    setMessage('Product deleted successfully!', 'success');
    header('Location: manage_products.php');
    exit();
}

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $status = sanitize($_GET['status']);
    $stmt = $pdo->prepare("UPDATE products SET status = ? WHERE id = ?");
    $stmt->execute([$status, $product_id]);
    setMessage('Product status updated!', 'success');
    header('Location: manage_products.php');
    exit();
}

// Get all products with farmer info
$stmt = $pdo->query("
    SELECT p.*, u.fullname as farmer_name, u.phone as farmer_phone
    FROM products p
    JOIN users u ON p.farmer_id = u.id
    ORDER BY p.created_at DESC
");
$products = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">Manage Products</h1>
        <p>Monitor and moderate all product listings.</p>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-boxes"></i> All Products (<?php echo count($products); ?>)</h5>
            </div>
            <div class="card-body table-responsive">
                <?php if (empty($products)): ?>
                    <div class="alert alert-info">No products listed yet.</div>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Farmer</th>
                                <th>Phone</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td>#<?php echo $product['id']; ?></td>
                                    <td><?php echo sanitize($product['name']); ?></td>
                                    <td><?php echo sanitize($product['farmer_name']); ?></td>
                                    <td><?php echo sanitize($product['farmer_phone']); ?></td>
                                    <td><?php echo sanitize($product['quantity'] . ' ' . $product['unit']); ?></td>
                                    <td>₵<?php echo number_format($product['price'], 2); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $product['status'] == 'available' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($product['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                    <td>
                                        <?php if ($product['status'] == 'available'): ?>
                                            <a href="?status=sold&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Mark this product as sold?')">
                                                <i class="fas fa-check"></i> Sold
                                            </a>
                                        <?php else: ?>
                                            <a href="?status=available&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Make this product available again?')">
                                                <i class="fas fa-undo"></i> Available
                                            </a>
                                        <?php endif; ?>
                                        <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete('<?php echo $product['name']; ?>')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>