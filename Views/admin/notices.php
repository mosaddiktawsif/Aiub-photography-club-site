<?php
require_once __DIR__ . '/../../Controllers/bootstrap.php';
require_admin();
$pageTitle = 'Manage notices'; $nav = 'admin'; $adminArea = 'notices';
$editing = isset($_GET['edit']) ? notice_find((int) $_GET['edit']) : null;
$notices = notices_all();
include VIEW_PATH . '/partials/header.php';
?>
<h1>Notices</h1>
<section class="card">
  <h2><?= $editing ? 'Edit notice' : 'Post a notice' ?></h2>
  <form method="post" action="<?= url('Controllers/AdminController.php') ?>">
    <?= csrf_field() ?><input type="hidden" name="action" value="notice_save"><input type="hidden" name="id" value="<?= $editing ? (int) $editing['id'] : 0 ?>">
    <label>Title <input type="text" name="title" maxlength="160" required value="<?= e(old('title', $editing ? $editing['title'] : '')) ?>"></label>
    <label>Message <textarea name="body" rows="4" maxlength="2000" required><?= e(old('body', $editing ? $editing['body'] : '')) ?></textarea></label>
    <button class="btn" type="submit"><?= $editing ? 'Save changes' : 'Post notice' ?></button>
    <?php if ($editing): ?><a class="btn btn-ghost" href="<?= url('Views/admin/notices.php') ?>">Cancel</a><?php endif; ?>
  </form>
</section>
<h2 class="section">All notices</h2>
<?php if (!$notices): ?><p class="empty">No notices yet.</p><?php endif; ?>
<?php foreach ($notices as $n): ?>
  <article class="card notice">
    <div class="notice-date"><?= fmt_date($n['created_at']) ?></div>
    <div class="grow"><h3><?= e($n['title']) ?></h3><p><?= nl2br(e($n['body'])) ?></p></div>
    <div class="actions">
      <a class="btn btn-small btn-ghost" href="?edit=<?= (int) $n['id'] ?>">Edit</a>
      <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="inline-form" data-confirm="Delete this notice?">
        <?= csrf_field() ?><input type="hidden" name="action" value="notice_delete"><input type="hidden" name="id" value="<?= (int) $n['id'] ?>">
        <button class="btn btn-small btn-danger" type="submit">Delete</button></form>
    </div>
  </article>
<?php endforeach; ?>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
