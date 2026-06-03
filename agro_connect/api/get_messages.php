<?php
// api/get_messages.php
// For AJAX polling to get new messages without page refresh

header('Content-Type: application/json');

require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$user_id = $_SESSION['user_id'];
$last_id = $_GET['last_id'] ?? 0;

// Get new messages
$stmt = $pdo->prepare("
    SELECT m.*, u.fullname as sender_name 
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.receiver_id = ? AND m.id > ?
    ORDER BY m.id ASC
");
$stmt->execute([$user_id, $last_id]);
$messages = $stmt->fetchAll();

// Mark as read (optional - can be done separately)
foreach ($messages as $msg) {
    if (!$msg['is_read']) {
        $update = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
        $update->execute([$msg['id']]);
    }
}

echo json_encode([
    'success' => true,
    'messages' => $messages,
    'count' => count($messages)
]);
?>