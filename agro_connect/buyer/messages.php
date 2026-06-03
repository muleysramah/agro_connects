<?php
// buyer/messages.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('buyer');

$buyer_id = $_SESSION['user_id'];

// Get all conversations from this buyer
$stmt = $pdo->prepare("
    SELECT 
        m.*,
        u_receiver.fullname as receiver_name,
        u_receiver.phone as receiver_phone,
        p.name as product_name
    FROM messages m
    JOIN users u_receiver ON m.receiver_id = u_receiver.id
    LEFT JOIN products p ON m.product_id = p.id
    WHERE m.sender_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$buyer_id]);
$messages = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row">
    <div class="col">
        <h1 class="text-success">My Messages</h1>
        <p>Track all your communications with farmers.</p>
    </div>
</div>

<?php if (empty($messages)): ?>
    <div class="alert alert-info">
        <i class="fas fa-inbox"></i> You haven't sent any messages yet. 
        <a href="browse_products.php" class="alert-link">Browse products</a> to get started.
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8 mx-auto">
            <?php foreach ($messages as $msg): ?>
                <div class="card mb-3 shadow-sm">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>
                                    <i class="fas fa-user"></i> To: <?php echo sanitize($msg['receiver_name']); ?>
                                </strong>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-phone"></i> <?php echo sanitize($msg['receiver_phone']); ?>
                                </small>
                            </div>
                            <div>
                                <small class="text-muted">
                                    <?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p><strong>Product:</strong> <?php echo sanitize($msg['product_name'] ?? 'General Inquiry'); ?></p>
                        <p><strong>Your Message:</strong></p>
                        <div class="alert alert-light">
                            <?php echo nl2br(sanitize($msg['message'])); ?>
                        </div>
                        
                        <?php if ($msg['receiver_phone']): ?>
                            <hr>
                            <div class="text-center">
                                <small class="text-muted">You can also call the farmer directly:</small>
                                <a href="tel:<?php echo $msg['receiver_phone']; ?>" class="btn btn-sm btn-success ms-2">
                                    <i class="fas fa-phone"></i> Call Now
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>