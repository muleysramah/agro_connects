<?php
// buyer/contact.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('buyer');

$buyer_id = $_SESSION['user_id'];
$product_id = (int)$_GET['product_id'];

// Get product and farmer details - FIXED: Added u.location
$stmt = $pdo->prepare("
    SELECT p.*, u.id as farmer_id, u.fullname as farmer_name, u.phone as farmer_phone, u.location as farmer_location
    FROM products p
    JOIN users u ON p.farmer_id = u.id
    WHERE p.id = ? AND p.status = 'available'
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    setMessage('Product not found or no longer available.', 'danger');
    header('Location: browse_products.php');
    exit();
}

// Handle message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = sanitize($_POST['message']);
    
    if (empty($message)) {
        $error = 'Please enter a message.';
    } else {
        if (sendMessage($pdo, $buyer_id, $product['farmer_id'], $product_id, $message)) {
            setMessage('Your message has been sent to the farmer! They will contact you soon.', 'success');
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-envelope"></i> Contact Farmer</h4>
            </div>
            <div class="card-body">
                <!-- Product Summary -->
                <div class="alert alert-info">
                    <h5>Product: <?php echo sanitize($product['name']); ?></h5>
                    <p class="mb-0">
                        <strong>Farmer:</strong> <?php echo sanitize($product['farmer_name']); ?><br>
                        <strong>Quantity:</strong> <?php echo sanitize($product['quantity'] . ' ' . $product['unit']); ?><br>
                        <strong>Price:</strong> ₵<?php echo number_format($product['price'], 2); ?><br>
                        <strong>Location:</strong> <?php echo sanitize($product['farmer_location'] ?? 'Not specified'); ?>
                    </p>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message *</label>
                        <textarea name="message" id="message" rows="6" class="form-control" required 
                                  placeholder="Example: Hello, I'm interested in buying your <?php echo sanitize($product['name']); ?>. Is it still available? Can you deliver to my location?"></textarea>
                        <small class="text-muted">Be specific about quantity needed, delivery preferences, etc.</small>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> <strong>Note:</strong> The farmer will see your phone number and can contact you directly.
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="fas fa-paper-plane"></i> Send Message to Farmer
                    </button>
                    <a href="browse_products.php" class="btn btn-secondary w-100 mt-2">Back to Products</a>
                </form>
            </div>
        </div>
        
        <!-- Tips -->
        <div class="card mt-3">
            <div class="card-body">
                <h6><i class="fas fa-lightbulb text-warning"></i> Tips for contacting farmers:</h6>
                <ul class="mb-0">
                    <li>Be polite and professional</li>
                    <li>Specify the quantity you want to buy</li>
                    <li>Ask about delivery options and costs</li>
                    <li>Confirm the total price before committing</li>
                    <li>Exchange phone numbers for easier communication</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>