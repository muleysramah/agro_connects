<?php
// farmer/messages.php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('farmer');

$farmer_id = $_SESSION['user_id'];

// Mark message as read
if (isset($_GET['read'])) {
    $msg_id = (int)$_GET['read'];
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
    $stmt->execute([$msg_id, $farmer_id]);
    header('Location: messages.php');
    exit();
}

// Reply to message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {
    $receiver_id = (int)$_POST['receiver_id'];
    $product_id = (int)$_POST['product_id'];
    $reply_message = sanitize($_POST['reply_message']);
    
    if (!empty($reply_message)) {
        sendMessage($pdo, $farmer_id, $receiver_id, $product_id, $reply_message);
        setMessage('Reply sent successfully!', 'success');
        header('Location: messages.php');
        exit();
    }
}

// Get all conversations for this farmer
$stmt = $pdo->prepare("
    SELECT DISTINCT 
        m.*,
        u_sender.fullname as sender_name,
        u_sender.phone as sender_phone,
        p.name as product_name
    FROM messages m
    JOIN users u_sender ON m.sender_id = u_sender.id
    LEFT JOIN products p ON m.product_id = p.id
    WHERE m.receiver_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$farmer_id]);
$messages = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row">
    <div class="col">
        <h1 class="text-success">My Messages</h1>
        <p>Communicate with potential buyers.</p>
    </div>
</div>

<?php if (empty($messages)): ?>
    <div class="alert alert-info">
        <i class="fas fa-inbox"></i> No messages yet. When buyers contact you, they'll appear here.
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8 mx-auto">
            <?php foreach ($messages as $msg): ?>
                <div class="card mb-3 shadow-sm <?php echo !$msg['is_read'] ? 'border-primary' : ''; ?>">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>
                                    <i class="fas fa-user"></i> From: <?php echo sanitize($msg['sender_name']); ?>
                                </strong>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-phone"></i> <?php echo sanitize($msg['sender_phone']); ?>
                                </small>
                            </div>
                            <div>
                                <small class="text-muted">
                                    <?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?>
                                </small>
                                <?php if (!$msg['is_read']): ?>
                                    <a href="?read=<?php echo $msg['id']; ?>" class="btn btn-sm btn-primary ms-2">
                                        <i class="fas fa-check"></i> Mark Read
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p><strong>Product:</strong> <?php echo sanitize($msg['product_name'] ?? 'General Inquiry'); ?></p>
                        <p><strong>Message:</strong></p>
                        <div class="alert alert-light">
                            <?php echo nl2br(sanitize($msg['message'])); ?>
                        </div>
                        
                        <!-- Reply Form -->
                        <hr>
                        <form method="POST" action="">
                            <input type="hidden" name="receiver_id" value="<?php echo $msg['sender_id']; ?>">
                            <input type="hidden" name="product_id" value="<?php echo $msg['product_id']; ?>">
                            <div class="mb-2">
                                <label class="form-label">Your Reply:</label>
                                <textarea name="reply_message" class="form-control" rows="3" required placeholder="Type your reply here..."></textarea>
                            </div>
                            <button type="submit" name="reply" class="btn btn-success">
                                <i class="fas fa-paper-plane"></i> Send Reply
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>