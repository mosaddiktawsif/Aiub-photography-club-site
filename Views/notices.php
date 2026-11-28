<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$pageTitle = 'Notice board'; $nav = 'notices';
$notices = notices_all();            // newest first
include VIEW_PATH . '/partials/header.php';
?>
<h1>Notice board</h1>
<p class="muted">Announcements from the club, newest first.</p>
<?php if (!$notices): ?>
  <p class="empty">No notices yet.</p>
<?php endif; ?>
<?php foreach ($notices as $n): ?>
  <article class="card notice">
    <div class="notice-date"><?= fmt_date($n['created_at']) ?></div>
    <div><h3><?= e($n['title']) ?></h3><p><?= nl2br(e($n['body'])) ?></p></div>
  </article>
<?php endforeach; ?>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
