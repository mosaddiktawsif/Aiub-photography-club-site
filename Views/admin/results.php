<?php
require_once __DIR__ . '/../../Controllers/bootstrap.php';
require_admin();
$pageTitle = 'Manage results'; $nav = 'admin'; $adminArea = 'results';
$exhibitions = exhibitions_all();
$results = results_search('');
include VIEW_PATH . '/partials/header.php';
?>
<h1>Results</h1>
<section class="card">
  <h2>Publish a result</h2>
  <?php if (!$exhibitions): ?>
    <p class="muted">Create an exhibition first.</p>
  <?php else: ?>
  <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="form-grid">
    <?= csrf_field() ?><input type="hidden" name="action" value="result_create">
    <label>Exhibition
      <select name="exhibition_id" required>
        <option value="">Select…</option>
        <?php foreach ($exhibitions as $e): ?><option value="<?= (int) $e['id'] ?>" <?= (int) old('exhibition_id') === (int) $e['id'] ? 'selected' : '' ?>><?= e($e['title']) ?></option><?php endforeach; ?>
      </select></label>
    <label>Award / position <input type="text" name="award" maxlength="100" placeholder="e.g. 1st Place" required value="<?= e(old('award')) ?>"></label>
    <label>Participant name <input type="text" name="participant_name" maxlength="100" required value="<?= e(old('participant_name')) ?>"></label>
    <label>Participant email <input type="email" name="participant_email" maxlength="150" required value="<?= e(old('participant_email')) ?>"></label>
    <label class="span-2">Photo title <small>(optional)</small> <input type="text" name="photo_title" maxlength="120" value="<?= e(old('photo_title')) ?>"></label>
    <div class="span-2"><button class="btn" type="submit">Publish result</button></div>
  </form>
  <?php endif; ?>
</section>
<h2 class="section">Published results</h2>
<?php if (!$results): ?><p class="empty">No results yet.</p><?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>Participant</th><th>Email</th><th>Exhibition</th><th>Photo</th><th>Award</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($results as $r): ?>
    <tr><td><?= e($r['participant_name']) ?></td><td><?= e($r['participant_email']) ?></td><td><?= e($r['exhibition_title'] ?: '—') ?></td>
      <td><?= e($r['photo_title'] ?: '—') ?></td><td><strong><?= e($r['award']) ?></strong></td>
      <td class="actions"><form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="inline-form" data-confirm="Remove this result?">
        <?= csrf_field() ?><input type="hidden" name="action" value="result_delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <button class="btn btn-small btn-danger" type="submit">Remove</button></form></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
