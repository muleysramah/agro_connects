<?php
// admin/extension_tips.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

// Handle add/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_tip'])) {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $category = sanitize($_POST['category']);
    
    $stmt = $pdo->prepare("INSERT INTO extension_tips (title, content, category) VALUES (?, ?, ?)");
    $stmt->execute([$title, $content, $category]);
    setMessage('Extension tip added!', 'success');
    header('Location: extension_tips.php');
    exit();
}

if (isset($_GET['delete'])) {
    $tip_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM extension_tips WHERE id = ?");
    $stmt->execute([$tip_id]);
    setMessage('Tip deleted!', 'success');
    header('Location: extension_tips.php');
    exit();
}

// Get all tips
$stmt = $pdo->query("SELECT * FROM extension_tips ORDER BY created_at DESC");
$tips = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="text-success">Extension Services</h1>
        <p>Share farming advice, weather updates, pest control tips, and loan information.</p>
    </div>
</div>

<div class="row">
    <!-- Add Tip Form -->
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-plus"></i> Add New Tip/Advice</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g., How to prevent pest attacks">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-control" required>
                            <option value="general">General Advice</option>
                            <option value="weather">Weather Update</option>
                            <option value="pest_control">Pest Control</option>
                            <option value="planting">Planting Tips</option>
                            <option value="loans">Loans & Subsidies</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="5" required placeholder="Write detailed advice here..."></textarea>
                    </div>
                    <button type="submit" name="add_tip" class="btn btn-warning w-100">
                        <i class="fas fa-save"></i> Publish Tip
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Tips List -->
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-list"></i> Published Tips (<?php echo count($tips); ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($tips)): ?>
                    <div class="alert alert-info">No tips published yet.</div>
                <?php else: ?>
                    <?php foreach ($tips as $tip): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-title"><?php echo sanitize($tip['title']); ?></h6>
                                        <span class="badge bg-secondary mb-2"><?php echo str_replace('_', ' ', ucfirst($tip['category'])); ?></span>
                                        <p class="card-text small"><?php echo nl2br(sanitize($tip['content'])); ?></p>
                                        <small class="text-muted">Posted: <?php echo date('M d, Y', strtotime($tip['created_at'])); ?></small>
                                    </div>
                                    <a href="?delete=<?php echo $tip['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this tip?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>