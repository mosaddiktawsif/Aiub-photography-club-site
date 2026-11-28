<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$pageTitle = 'Results'; $nav = 'results';
$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$q = mb_substr($q, 0, 100);
$rows = results_search($q);
include VIEW_PATH . '/partials/header.php';
?>
<h1>Exhibition results</h1>
<form method="get" class="search-bar" role="search">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search by participant name or email…" aria-label="Search results">
  <button class="btn" type="submit">Search</button>
  <?php if ($q !== ''): ?><a class="btn btn-ghost" href="<?= url('Views/results.php') ?>">Clear</a><?php endif; ?>
</form>
<?php if (!$rows): ?>
  <p class="empty"><?= $q !== '' ? 'No results match “' . e($q) . '”.' : 'No results have been published yet.' ?></p>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Participant</th><th>Email</th><th>Exhibition</th><th>Photo</th><th>Award</th><th>Published</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['participant_name']) ?></td>
        <td><?= e(mask_email($r['participant_email'])) ?></td>
        <td><?= e($r['exhibition_title'] ?: '—') ?></td>
        <td><?= e($r['photo_title'] ?: '—') ?></td>
        <td><strong><?= e($r['award']) ?></strong></td>
        <td><?= fmt_date($r['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
