<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$user = require_login();
$pageTitle = 'Photo story'; $nav = 'submit';
$extraScripts = ['validation.js'];
include VIEW_PATH . '/partials/header.php';
?>
<h1>Upload a photo story</h1>
<p class="muted">Tell a story with <?= STORY_MIN ?> to <?= STORY_MAX ?> images.</p>
<?php if (!$user['email_verified']): ?>
  <div class="flash flash-warn">Please verify your email first (see your <a href="<?= url('Views/dashboard.php') ?>">dashboard</a>).</div>
<?php else: ?>
<div class="form-card form-wide">
  <form method="post" action="<?= url('Controllers/SubmissionController.php') ?>" enctype="multipart/form-data"
        data-validate="story" data-min="<?= STORY_MIN ?>" data-max="<?= STORY_MAX ?>" data-max-bytes="<?= MAX_UPLOAD_BYTES ?>" novalidate>
    <?= csrf_field() ?><input type="hidden" name="action" value="submit_story">
    <div class="js-errors" hidden></div>
    <label>Story title
      <input type="text" name="title" value="<?= e(old('title')) ?>" maxlength="120" required>
    </label>
    <label>Story description <small>(optional)</small>
      <textarea name="description" rows="4" maxlength="1000"><?= e(old('description')) ?></textarea>
    </label>
    <label>Photos <small>(<?= STORY_MIN ?>–<?= STORY_MAX ?> JPG/PNG files, max <?= fmt_bytes(MAX_UPLOAD_BYTES) ?> each)</small>
      <input type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
    </label>
    <p class="small" data-file-count>No photos selected.</p>
    <div class="preview" data-preview></div>
    <button class="btn" type="submit">Submit story</button>
  </form>
</div>
<?php endif; ?>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
