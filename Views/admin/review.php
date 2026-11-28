<?php
require_once __DIR__ . '/../../Controllers/bootstrap.php';
require_admin();
$pageTitle = 'Review submissions'; $nav = 'admin'; $adminArea = 'review';
$tab    = (isset($_GET['tab']) && $_GET['tab'] === 'stories') ? 'stories' : 'photos';
$status = isset($_GET['status']) ? (string) $_GET['status'] : 'Submitted';
if ($status !== '' && !in_array($status, SUBMISSION_STATUSES, true)) $status = 'Submitted';
$items = $tab === 'stories' ? stories_all($status) : submissions_all($status);
$kind  = $tab === 'stories' ? 'story' : 'photo';
include VIEW_PATH . '/partials/header.php';

function review_form($kind, $id, $decision, $label, $cls, $status) { ?>
  <button class="btn btn-small <?= $cls ?>" type="submit" name="decision" value="<?= e($decision) ?>"><?= e($label) ?></button>
<?php } ?>
<h1>Review submissions</h1>
<div class="filters">
  <a href="?tab=photos&status=<?= urlencode($status) ?>" class="<?= $tab === 'photos' ? 'active' : '' ?>">Photos</a>
  <a href="?tab=stories&status=<?= urlencode($status) ?>" class="<?= $tab === 'stories' ? 'active' : '' ?>">Stories</a>
  <span class="nav-sep"></span>
  <a href="?tab=<?= $tab ?>&status=" class="<?= $status === '' ? 'active' : '' ?>">All</a>
  <?php foreach (SUBMISSION_STATUSES as $st): ?>
    <a href="?tab=<?= $tab ?>&status=<?= $st ?>" class="<?= $status === $st ? 'active' : '' ?>"><?= $st ?></a>
  <?php endforeach; ?>
</div>
<?php if (!$items): ?><p class="empty">Nothing to review here. 🎉</p><?php endif; ?>

<div class="review-list">
<?php foreach ($items as $it): ?>
  <article class="card review-card">
    <div class="review-preview">
      <?php if ($kind === 'photo'): ?>
        <a href="<?= e(upload_url($it['image_path'])) ?>" data-lightbox="<?= e($it['title']) ?>"><img src="<?= e(upload_url($it['thumb_path'])) ?>" alt="<?= e($it['title']) ?>"></a>
      <?php else: ?>
        <div class="strip">
        <?php foreach ($it['images'] as $im): ?>
          <a href="<?= e(upload_url($im['image_path'])) ?>" data-lightbox="<?= e($it['title']) ?>"><img class="thumb" src="<?= e(upload_url($im['thumb_path'])) ?>" alt=""></a>
        <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="review-info">
      <div class="story-head"><h3><?= e($it['title']) ?></h3><?= status_badge($it['status']) ?></div>
      <p class="small muted">
        by <?= e($it['author']) ?> (<?= e($it['author_email']) ?>) · <?= fmt_date($it['created_at'], true) ?>
        <?php if ($kind === 'photo'): ?> · <?= e($it['category']) ?> · <?= e($it['exhibition_title'] ?: 'no exhibition') ?> · <?= e(fmt_bytes($it['file_size'])) ?>
        <?php else: ?> · <?= count($it['images']) ?> images<?php endif; ?>
      </p>
      <?php if ($it['description']): ?><p><?= nl2br(e($it['description'])) ?></p><?php endif; ?>
      <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="review-actions">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="review"><input type="hidden" name="kind" value="<?= $kind ?>">
        <input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><input type="hidden" name="back_status" value="<?= e($status) ?>">
        <input type="text" name="note" maxlength="255" placeholder="Optional note to the photographer" value="<?= e($it['admin_note']) ?>">
        <?php review_form($kind, $it['id'], 'Accepted', 'Approve', 'btn-ok', $status); ?>
        <?php review_form($kind, $it['id'], 'Rejected', 'Reject', 'btn-danger', $status); ?>
        <?php if ($it['status'] !== 'Submitted') review_form($kind, $it['id'], 'Submitted', 'Reset', 'btn-ghost', $status); ?>
      </form>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
