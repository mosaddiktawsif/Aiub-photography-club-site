<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$user = require_login();
$pageTitle = 'Submit a photo'; $nav = 'submit';
$exhibitions = exhibitions_open();
$extraScripts = ['validation.js'];
include VIEW_PATH . '/partials/header.php';
?>
<h1>Submit a photo</h1>
<?php if (!$user['email_verified']): ?>
  <div class="flash flash-warn">Please verify your email first (see your <a href="<?= url('Views/dashboard.php') ?>">dashboard</a>).</div>
<?php elseif (!$exhibitions): ?>
  <p class="empty">There is no exhibition open for submissions right now. Check the <a href="<?= url('Views/notices.php') ?>">notice board</a>.</p>
<?php else: ?>
<div class="form-card form-wide">
  <form method="post" action="<?= url('Controllers/SubmissionController.php') ?>" enctype="multipart/form-data"
        data-validate="photo" data-max-bytes="<?= MAX_UPLOAD_BYTES ?>" novalidate>
    <?= csrf_field() ?><input type="hidden" name="action" value="submit_photo">
    <div class="js-errors" hidden></div>
    <label>Exhibition
      <select name="exhibition_id" required>
        <option value="">Select an exhibition…</option>
        <?php foreach ($exhibitions as $e): ?>
          <option value="<?= (int) $e['id'] ?>" <?= (int) old('exhibition_id') === (int) $e['id'] ? 'selected' : '' ?>>
            <?= e($e['title']) ?> — <?= e($e['type']) ?>, <?= e($e['category']) ?> (deadline <?= fmt_date($e['deadline']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Photo title
      <input type="text" name="title" value="<?= e(old('title')) ?>" maxlength="120" required>
    </label>
    <label>Category
      <select name="category" required>
        <option value="">Select a category…</option>
        <?php foreach (CATEGORIES as $c): ?>
          <option value="<?= e($c) ?>" <?= old('category', $user['photo_role']) === $c ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Description <small>(optional)</small>
      <textarea name="description" rows="4" maxlength="1000"><?= e(old('description')) ?></textarea>
    </label>
    <label>Photo <small>(JPG or PNG, max <?= fmt_bytes(MAX_UPLOAD_BYTES) ?>)</small>
      <input type="file" name="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
    </label>
    <div class="preview" data-preview></div>
    <p class="small muted">Photos are automatically compressed and resized to save storage.</p>
    <button class="btn" type="submit">Submit photo</button>
  </form>
</div>
<?php endif; ?>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
