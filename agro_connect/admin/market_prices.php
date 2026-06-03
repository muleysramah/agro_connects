<?php
// admin/market_prices.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

// Handle add/update/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_price'])) {
    $crop_name = sanitize($_POST['crop_name']);
    $price = floatval($_POST['price']);
    $location = sanitize($_POST['location']);
    
    $stmt = $pdo->prepare("INSERT INTO market_prices (crop_name, price, location, date) VALUES (?, ?, ?, CURDATE())");
    $stmt->execute([$crop_name, $price, $location]);
    setMessage('Market price added!', 'success');
    header('Location: market_prices.php');
    exit();
}

if (isset($_GET['delete'])) {
    $price_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM market_prices WHERE id = ?");
    $stmt->execute([$price_id]);
    setMessage('Price deleted!', 'success');
    header('Location: market_prices.php');
    exit();
}

// Get all market prices
$stmt = $pdo->query("SELECT * FROM market_prices ORDER BY date DESC, id DESC");
$prices = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">Market Prices</h1>
        <p>Manage current market prices for different crops.</p>
    </div>
</div>

<div class="row">
    <!-- Add Price Form -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-plus"></i> Add New Price</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Crop Name</label>
                        <input type="text" name="crop_name" class="form-control" required placeholder="e.g., Tomatoes, Maize">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (₵)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required placeholder="e.g., 50.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location/Market</label>
                        <input type="text" name="location" class="form-control" required placeholder="e.g., Agbogbloshie, Techiman">
                    </div>
                    <button type="submit" name="add_price" class="btn btn-info w-100">
                        <i class="fas fa-save"></i> Add Price
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Prices List -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> Current Market Prices</h5>
            </div>
            <div class="card-body table-responsive">
                <?php if (empty($prices)): ?>
                    <div class="alert alert-info">No market prices added yet.</div>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Crop</th>
                                <th>Price (₵)</th>
                                <th>Location</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prices as $price): ?>
                                <tr>
                                    <td><?php echo sanitize($price['crop_name']); ?></td>
                                    <td><strong>₵<?php echo number_format($price['price'], 2); ?></strong></td>
                                    <td><?php echo sanitize($price['location']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($price['date'])); ?></td>
                                    <td>
                                        <a href="?delete=<?php echo $price['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this price?')">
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