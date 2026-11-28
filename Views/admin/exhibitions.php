<?php
require_once __DIR__ . '/../../Controllers/bootstrap.php';
require_admin();
$pageTitle = 'Exhibitions'; $nav = 'admin'; $adminArea = 'exhibitions';
$list = exhibitions_all();
$today = date('Y-m-d');
include VIEW_PATH . '/partials/header.php';
?>
<h1>Exhibitions</h1>
<section class="card">
  <h2>Create an exhibition</h2>
  <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="form-grid">
    <?= csrf_field() ?><input type="hidden" name="action" value="exhibition_create">
    <label>Title <input type="text" name="title" value="<?= e(old('title')) ?>" maxlength="150" required></label>
    <label>Type
      <select name="type" required>
        <?php foreach (EXHIBITION_TYPES as $t): ?><option <?= old('type') === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
      </select></label>
    <label>Category
      <select name="category" required>
        <option>Any</option>
        <?php foreach (CATEGORIES as $c): ?><option <?= old('category') === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
      </select></label>
    <label>Deadline <input type="date" name="deadline" min="<?= $today ?>" value="<?= e(old('deadline')) ?>" required></label>
    <label class="span-2">Description <textarea name="description" rows="3" maxlength="1000"><?= e(old('description')) ?></textarea></label>
    <div class="span-2"><button class="btn" type="submit">Create exhibition</button></div>
  </form>
</section>

<h2 class="section">All exhibitions</h2>
<?php if (!$list): ?><p class="empty">No exhibitions yet.</p><?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>Title</th><th>Type</th><th>Category</th><th>Deadline</th><th>Entries</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($list as $e): $expired = $e['deadline'] < $today; ?>
    <tr>
      <td><strong><?= e($e['title']) ?></strong></td>
      <td><?= e($e['type']) ?></td><td><?= e($e['category']) ?></td>
      <td><?= fmt_date($e['deadline']) ?><?= $expired ? ' <span class="small muted">(passed)</span>' : '' ?></td>
      <td><?= (int) $e['submission_count'] ?></td>
      <td><?= status_badge($e['status']) ?></td>
      <td class="actions">
        <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="inline-form">
          <?= csrf_field() ?><input type="hidden" name="action" value="exhibition_toggle"><input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
          <button class="btn btn-small btn-ghost" type="submit"><?= $e['status'] === 'open' ? 'Close' : 'Reopen' ?></button></form>
        <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="inline-form" data-confirm="Delete this exhibition? Its submissions are kept.">
          <?= csrf_field() ?><input type="hidden" name="action" value="exhibition_delete"><input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
          <button class="btn btn-small btn-danger" type="submit">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
