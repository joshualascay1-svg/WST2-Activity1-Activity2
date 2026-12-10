<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
require_role('student');
$id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT subject, grade, updated_at FROM grades WHERE student_id = ? ORDER BY subject');
$stmt->bind_param('i', $id);
$stmt->execute();
$grades = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$pageTitle = 'My Grades';
require __DIR__ . '/../includes/header.php';
?>
<section class="card"><h1>My Grades <span class="badge">student only</span></h1>
<p class="muted">Showing records for <strong><?= e($_SESSION['username'] ?? '') ?></strong>.</p>
<table><thead><tr><th>Subject</th><th>Grade</th><th>Last updated</th></tr></thead><tbody>
<?php foreach ($grades as $g): ?><tr><td><?= e($g['subject']) ?></td><td><?= e($g['grade']) ?></td><td><?= e($g['updated_at']) ?></td></tr><?php endforeach; ?>
<?php if (!$grades): ?><tr><td colspan="3" class="muted">No grades yet.</td></tr><?php endif; ?>
</tbody></table></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>