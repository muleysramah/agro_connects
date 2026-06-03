<?php
// farmer/add_product.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('farmer');

$farmer_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $quantity = sanitize($_POST['quantity']);
    $unit = sanitize($_POST['unit']);
    $price = floatval($_POST['price']);
    
    // Validation
    if (empty($name) || empty($quantity) || empty($unit) || $price <= 0) {
        $error = 'Please fill in all fields correctly.';
    } else {
        if (addProduct($pdo, $farmer_id, $name, $quantity, $unit, $price)) {
            setMessage('Product added successfully!', 'success');
            header('Location: my_products.php');
            exit();
        } else {
            $error = 'Failed to add product. Please try again.';
        }
    }
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Product</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required 
                               placeholder="e.g., Tomatoes, Maize, Cassava, Eggs">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Quantity *</label>
                            <input type="text" class="form-control" id="quantity" name="quantity" required 
                                   placeholder="e.g., 100, 50, 25">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="unit" class="form-label">Unit *</label>
                            <select class="form-control" id="unit" name="unit" required>
                                <option value="">Select unit...</option>
                                <option value="kg">Kilograms (kg)</option>
                                <option value="bunch">Bunch</option>
                                <option value="piece">Piece</option>
                                <option value="crate">Crate</option>
                                <option value="bag">Bag (50kg)</option>
                                <option value="liter">Liter</option>
                                <option value="dozen">Dozen</option>
                                <option value="ton">Ton</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Price (₵) *</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required 
                               placeholder="e.g., 50.00">
                        <small class="text-muted">Price per unit selected above</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Tip: 
                        <ul class="mb-0 mt-1">
                            <li>Be accurate with your quantity and price</li>
                            <li>Update product status to "sold" when no longer available</li>
                            <li>Buyers will contact you through the messaging system</li>
                        </ul>
                    </div>
                    
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Add Product
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>