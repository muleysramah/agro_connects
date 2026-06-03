<?php
// farmer/edit_product.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('farmer');

$farmer_id = $_SESSION['user_id'];
$product_id = (int)$_GET['id'];

// Get product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND farmer_id = ?");
$stmt->execute([$product_id, $farmer_id]);
$product = $stmt->fetch();

if (!$product) {
    setMessage('Product not found!', 'danger');
    header('Location: my_products.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $quantity = sanitize($_POST['quantity']);
    $unit = sanitize($_POST['unit']);
    $price = floatval($_POST['price']);
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, quantity = ?, unit = ?, price = ? WHERE id = ? AND farmer_id = ?");
    $stmt->execute([$name, $quantity, $unit, $price, $product_id, $farmer_id]);
    
    setMessage('Product updated successfully!', 'success');
    header('Location: my_products.php');
    exit();
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Product</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo sanitize($product['name']); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="text" name="quantity" class="form-control" value="<?php echo sanitize($product['quantity']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Unit</label>
                            <select name="unit" class="form-control" required>
                                <option value="kg" <?php echo $product['unit'] == 'kg' ? 'selected' : ''; ?>>Kilograms (kg)</option>
                                <option value="bunch" <?php echo $product['unit'] == 'bunch' ? 'selected' : ''; ?>>Bunch</option>
                                <option value="piece" <?php echo $product['unit'] == 'piece' ? 'selected' : ''; ?>>Piece</option>
                                <option value="crate" <?php echo $product['unit'] == 'crate' ? 'selected' : ''; ?>>Crate</option>
                                <option value="bag" <?php echo $product['unit'] == 'bag' ? 'selected' : ''; ?>>Bag (50kg)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (₵)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success">Update Product</button>
                    <a href="my_products.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>