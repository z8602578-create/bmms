<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['notifications' => [], 'count' => 0]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Mark all as read
if (isset($_GET['action']) && $_GET['action'] === 'mark_read') {
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :user_id AND is_read = 0");
    $stmt->execute(['user_id' => $user_id]);
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit();
}

// Fetch latest notifications
$stmt = $conn->prepare("
    SELECT id, message, is_read, created_at 
    FROM notifications 
    WHERE user_id = :user_id AND is_read = 0
    ORDER BY created_at DESC 
    LIMIT 20
");
$stmt->execute(['user_id' => $user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

$unread_count = 0;
foreach ($notifications as $n) {
    if (!$n['is_read']) $unread_count++;
}

// Cast types and add time_ago
foreach ($notifications as &$n) {
    $n['id']       = (int)$n['id'];
    $n['is_read']  = (int)$n['is_read'];
    $n['time_ago'] = time_ago($n['created_at']);
}
unset($n);

header('Content-Type: application/json');
echo json_encode([
    'notifications' => $notifications,
    'count'         => (int)$unread_count
]);

function time_ago($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)    return 'Just now';
    if ($diff < 3600)  return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    return date('M d, Y', strtotime($datetime));
}
