<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$user = require_login();
$pageTitle = 'My submissions'; $nav = 'history';
$subs = submissions_by_user($user['id']);
$stories = stories_by_user($user['id']);
include VIEW_PATH . '/partials/header.php';
?>
<h1>My submissions</h1>
<div class="section-head"><h2>Photos</h2><a class="btn btn-small" href="<?= url('Views/submit_photo.php') ?>">+ Submit a photo</a></div>
<?php if (!$subs): ?>
  <p class="empty">You haven't submitted any photos yet.</p>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Photo</th><th>Title</th><th>Category</th><th>Exhibition</th><th>Submitted</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($subs as $s): ?>
      <tr>
        <td><a href="<?= e(upload_url($s['image_path'])) ?>" data-lightbox="<?= e($s['title']) ?>"><img class="thumb" src="<?= e(upload_url($s['thumb_path'])) ?>" alt=""></a></td>
        <td><strong><?= e($s['title']) ?></strong><?php if ($s['admin_note']): ?><br><span class="small muted">Note: <?= e($s['admin_note']) ?></span><?php endif; ?></td>
        <td><?= e($s['category']) ?></td>
        <td><?= e($s['exhibition_title'] ?: '—') ?></td>
        <td><?= fmt_date($s['created_at'], true) ?></td>
        <td><?= status_badge($s['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>

<div class="section-head section"><h2>Photo stories</h2><a class="btn btn-small" href="<?= url('Views/submit_story.php') ?>">+ New story</a></div>
<?php if (!$stories): ?>
  <p class="empty">No photo stories yet.</p>
<?php else: ?>
  <?php foreach ($stories as $st): ?>
    <article class="card">
      <div class="story-head"><h3><?= e($st['title']) ?></h3><?= status_badge($st['status']) ?></div>
      <p class="small muted"><?= count($st['images']) ?> images · <?= fmt_date($st['created_at'], true) ?><?= $st['admin_note'] ? ' · Note: ' . e($st['admin_note']) : '' ?></p>
      <?php if ($st['description']): ?><p><?= nl2br(e($st['description'])) ?></p><?php endif; ?>
      <div class="strip">
        <?php foreach ($st['images'] as $im): ?>
          <a href="<?= e(upload_url($im['image_path'])) ?>" data-lightbox="<?= e($st['title']) ?>"><img class="thumb" src="<?= e(upload_url($im['thumb_path'])) ?>" alt="" loading="lazy"></a>
        <?php endforeach; ?>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
