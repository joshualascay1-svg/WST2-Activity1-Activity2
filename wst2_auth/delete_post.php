<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
$submittedToken = (string)($_POST['csrf_token'] ?? '');
$sessionToken = (string)($_SESSION['csrf_token'] ?? '');
if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    http_response_code(403);
    exit('Request could not be verified.');
}
$postId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$postId || $postId < 1) {
    http_response_code(400);
    exit('Invalid request.');
}
$userId = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $postId, $userId);
$stmt->execute();
$deleted = $stmt->affected_rows;
$stmt->close();
if ($deleted === 1) {
    $action = 'delete_post';
    $details = 'Deleted post ID ' . $postId;
    $ip = substr((string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), 0, 45);
    $log = $conn->prepare('INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)');
    $log->bind_param('isss', $userId, $action, $details, $ip);
    $log->execute();
    $log->close();
    flash('Your post was deleted.');
} else {
    flash('Post not found or you do not have permission to delete it.');
}
header('Location: posts.php');
exit;