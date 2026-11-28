<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$user = require_login();
$pageTitle = 'Dashboard'; $nav = 'dashboard';
$counts  = submission_counts_by_user($user['id']);
$total   = array_sum($counts);
$stories = count(stories_by_user($user['id']));
$open    = exhibitions_open();
$isAdmin = $user['role'] === 'admin';
$focus   = $user['photo_role'];                     // role-specific content (PRD 1.3)
$featured = array_values(array_filter($open, function ($e) use ($focus) {
    return $focus === 'General' || $e['category'] === 'Any' || $e['category'] === $focus;
}));
$inspo = $focus !== 'General' ? gallery_latest(3, $focus) : gallery_latest(3);
$tips = [
    'General'   => 'Try shooting the same subject in three different categories this week.',
    'Landscape' => 'Shoot during golden hour and use a small aperture (f/8–f/11) for sharp scenes.',
    'Portrait'  => 'Focus on the eyes and use window light for flattering, soft shadows.',
    'Street'    => 'Be patient — pick a good background and wait for the subject to walk into the frame.',
    'Wildlife'  => 'Use a fast shutter speed and respect the animals\' space. Early mornings work best.',
    'Macro'     => 'Use a tripod and manual focus; even tiny movements blur at close range.',
    'Event'     => 'Capture the moments between the moments: reactions, details and candid laughs.',
    'Abstract'  => 'Look for patterns, reflections and shadows — simplify the frame to one idea.',
];
include VIEW_PATH . '/partials/header.php';
?>
<h1>Hello, <?= e($user['name']) ?> 👋</h1>
<p class="muted">
  <?= $isAdmin ? 'Administrator' : 'Member' ?> · Photography focus: <strong><?= e($focus) ?></strong> · <?= e($user['email']) ?>
</p>

<?php if (!$user['email_verified']): ?>
  <div class="flash flash-warn">
    <strong>Your email is not verified yet.</strong> You can browse, but photo submissions unlock after verification.
    <form method="post" action="<?= url('Controllers/AuthController.php') ?>" class="inline-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="resend_verification">
      <button class="btn btn-small" type="submit">Resend verification link</button>
    </form>
    <?php if (DEV_SHOW_VERIFY_LINK && !empty($_SESSION['dev_verify_link'])): ?>
      <div class="small">Developer mode link: <a href="<?= e($_SESSION['dev_verify_link']) ?>">verify now</a></div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<div class="stats">
  <div class="stat"><span class="stat-num"><?= $total ?></span><span>Photos submitted</span></div>
  <div class="stat"><span class="stat-num"><?= $counts['Submitted'] ?></span><span>Pending review</span></div>
  <div class="stat stat-ok"><span class="stat-num"><?= $counts['Accepted'] ?></span><span>Accepted</span></div>
  <div class="stat stat-bad"><span class="stat-num"><?= $counts['Rejected'] ?></span><span>Rejected</span></div>
  <div class="stat"><span class="stat-num"><?= $stories ?></span><span>Photo stories</span></div>
</div>

<div class="shortcuts">
  <a class="shortcut" href="<?= url('Views/submit_photo.php') ?>"><strong>📷 Submit a photo</strong><span>Enter an open exhibition</span></a>
  <a class="shortcut" href="<?= url('Views/submit_story.php') ?>"><strong>🎞 Upload a photo story</strong><span><?= STORY_MIN ?>–<?= STORY_MAX ?> images</span></a>
  <a class="shortcut" href="<?= url('Views/history.php') ?>"><strong>🕘 My submissions</strong><span>Track review status</span></a>
  <?php if ($isAdmin): ?>
    <a class="shortcut shortcut-admin" href="<?= url('Views/admin/analytics.php') ?>"><strong>⚙ Admin panel</strong><span>Analytics, review, users</span></a>
  <?php endif; ?>
</div>

<div class="grid grid-2">
  <section class="card">
    <h2>Your photography category</h2>
    <form method="post" action="<?= url('Controllers/AuthController.php') ?>" class="row-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="update_role">
      <select name="photo_role" aria-label="Photography category">
        <?php foreach (PHOTO_ROLES as $r): ?>
          <option value="<?= e($r) ?>" <?= $focus === $r ? 'selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-small" type="submit">Save</button>
    </form>
    <p class="tip">💡 <strong><?= e($focus) ?> tip:</strong> <?= e($tips[$focus]) ?></p>
  </section>
  <section class="card">
    <h2><?= $focus === 'General' ? 'Open exhibitions' : 'Exhibitions for ' . e($focus) ?></h2>
    <?php if (!$featured): ?><p class="muted">Nothing open for your category right now.</p><?php endif; ?>
    <?php foreach ($featured as $e): ?>
      <p><strong><?= e($e['title']) ?></strong><br>
      <span class="small muted"><?= e($e['type']) ?> · <?= e($e['category']) ?> · deadline <?= fmt_date($e['deadline']) ?></span></p>
    <?php endforeach; ?>
  </section>
</div>

<?php if ($inspo): ?>
<section class="section">
  <div class="section-head"><h2>Inspiration<?= $focus !== 'General' ? ' · ' . e($focus) : '' ?></h2><a href="<?= url('Views/gallery.php') ?>">Gallery →</a></div>
  <div class="gallery">
    <?php foreach ($inspo as $g): ?>
      <figure class="tile"><a href="<?= e(upload_url($g['image_path'])) ?>" data-lightbox="<?= e($g['title'] . ' — ' . $g['photographer']) ?>">
        <img src="<?= e(upload_url($g['thumb_path'])) ?>" alt="<?= e($g['title']) ?>" loading="lazy"></a>
        <figcaption><strong><?= e($g['title']) ?></strong><span><?= e($g['photographer']) ?></span></figcaption></figure>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
