<?php
declare(strict_types=1);
require __DIR__ . '/includes/init.php';
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare('SELECT id, username, password_hash, role, failed_attempts, locked_until FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $valid = false;
    if ($user) {
        $locked = !empty($user['locked_until']) && strtotime((string)$user['locked_until']) > time();
        if (!$locked && password_verify($password, (string)$user['password_hash'])) $valid = true;
    }
    if ($valid) {
        $reset = $conn->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?');
        $reset->bind_param('i', $user['id']);
        $reset->execute();
        $reset->close();
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = (string)$user['username'];
        $_SESSION['role'] = (string)$user['role'];
        header('Location: dashboard.php');
        exit;
    }
    if ($user) {
        $attempts = min(255, (int)$user['failed_attempts'] + 1);
        if ($attempts >= 5) {
            $update = $conn->prepare('UPDATE users SET failed_attempts = ?, locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?');
        } else {
            $update = $conn->prepare('UPDATE users SET failed_attempts = ? WHERE id = ?');
        }
        $update->bind_param('ii', $attempts, $user['id']);
        $update->execute();
        $update->close();
    }
    $error = 'Invalid username or password.';
}
$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="card narrow"><h1>Log in</h1>
<?php if ($msg = flash()): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="errors"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="login.php">
<label>Username <input type="text" name="username" value="<?= e($username) ?>" required autocomplete="username"></label>
<label>Password <input type="password" name="password" required autocomplete="current-password"></label>
<button type="submit">Log in</button></form>
<p class="muted">No account yet? <a href="register.php">Register</a></p></section>
<?php require __DIR__ . '/includes/footer.php'; ?>