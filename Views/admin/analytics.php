<?php
require_once __DIR__ . '/../../Controllers/bootstrap.php';
require_admin();
$pageTitle = 'Analytics'; $nav = 'admin'; $adminArea = 'analytics';
$s       = analytics_summary();
$perDay  = analytics_per_day(14);
$byCat   = analytics_by_category();
$topEx   = analytics_top_exhibitions(5);
$topPh   = analytics_top_photographers(5);

function render_bars(array $rows, $emptyText = 'No data yet.') {
    if (!$rows) { echo '<p class="muted">' . e($emptyText) . '</p>'; return; }
    $max = max(1, max(array_map(function ($r) { return (int) $r['value']; }, $rows)));
    echo '<div class="bars">';
    foreach ($rows as $r) {
        $pct = round(((int) $r['value'] / $max) * 100);
        echo '<div class="bar-row"><span class="bar-label">' . e($r['label']) . '</span>'
           . '<span class="bar-track"><span class="bar-fill" style="width:' . $pct . '%"></span></span>'
           . '<span class="bar-value">' . (int) $r['value'] . '</span></div>';
    }
    echo '</div>';
}
$dayMax = max(1, max(array_map(function ($r) { return $r['value']; }, $perDay)));
include VIEW_PATH . '/partials/header.php';
?>
<h1>Analytics</h1>
<div class="stats">
  <div class="stat"><span class="stat-num"><?= $s['users'] ?></span><span>Registered users</span></div>
  <div class="stat"><span class="stat-num"><?= $s['active_users'] ?></span><span>Active users (<?= ACTIVE_DAYS ?> days)</span></div>
  <div class="stat"><span class="stat-num"><?= $s['submissions'] ?></span><span>Photo submissions</span></div>
  <div class="stat"><span class="stat-num"><?= $s['stories'] ?></span><span>Photo stories</span></div>
  <div class="stat"><span class="stat-num"><?= $s['exhibitions'] ?></span><span>Exhibitions</span></div>
  <div class="stat"><span class="stat-num"><?= e(fmt_bytes($s['storage'])) ?></span><span>Photo storage used</span></div>
</div>

<div class="grid grid-2">
  <section class="card">
    <h2>Submissions · last 14 days</h2>
    <div class="columns" role="img" aria-label="Submissions per day">
      <?php foreach ($perDay as $d): ?>
        <div class="col"><span class="col-value"><?= (int) $d['value'] ?></span>
          <span class="col-bar" style="height:<?= round($d['value'] / $dayMax * 100) ?>%"></span>
          <span class="col-label"><?= e(substr($d['label'], 0, 2)) ?></span></div>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="card">
    <h2>Review status</h2>
    <?php render_bars([
        ['label' => 'Submitted', 'value' => $s['submitted']],
        ['label' => 'Accepted',  'value' => $s['accepted']],
        ['label' => 'Rejected',  'value' => $s['rejected']],
    ]); ?>
    <p class="small muted">Verified emails: <?= $s['verified'] ?> of <?= $s['users'] ?> users.</p>
  </section>
  <section class="card"><h2>Submissions by category</h2><?php render_bars($byCat); ?></section>
  <section class="card"><h2>Top exhibitions</h2><?php render_bars($topEx, 'No exhibitions yet.'); ?></section>
  <section class="card"><h2>Most active photographers</h2><?php render_bars($topPh); ?></section>
</div>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
