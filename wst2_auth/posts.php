<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
require_login();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = trim((string)$_POST['title']);
    $body = trim((string)($_POST['body'] ?? ''));
    if ($title !== '' && $body !== '' && strlen($title) <= 150) {
        $uid = (int)$_SESSION['user_id'];
        $stmt = $conn->prepare('INSERT INTO posts (user_id, title, body) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $uid, $title, $body);
        $stmt->execute(); $stmt->close();
        flash('Post published.');
    }
    header('Location: posts.php'); exit;
}
$posts = $conn->query('SELECT p.id,p.user_id,p.title,p.body,p.created_at,u.username FROM posts p JOIN users u ON u.id=p.user_id ORDER BY p.id DESC')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Forum';
require __DIR__ . '/includes/header.php';
?>
<section class="card"><h1>Forum</h1>
<form method="post" class="stack"><input type="text" name="title" placeholder="Title" maxlength="150" required><textarea name="body" rows="3" placeholder="Write something…" required></textarea><button type="submit">Post</button></form>
<?php foreach ($posts as $p): ?><article class="post"><header><strong>#<?= (int)$p['id'] ?> · <?= e($p['title']) ?></strong><span class="muted">by <?= e($p['username']) ?> · <?= e($p['created_at']) ?></span></header>
<p><?= nl2br(e($p['body'])) ?></p>
<?php if ((int)$p['user_id'] === (int)$_SESSION['user_id']): ?>
<form method="post" action="delete_post.php" class="inline-form">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
<button type="submit" class="danger-btn">Delete</button></form>
<?php endif; ?></article><?php endforeach; ?>
<?php if (!$posts): ?><p class="muted">No posts yet.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>