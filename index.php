<?php
require_once __DIR__ . '/Controllers/bootstrap.php';
$pageTitle = 'Home';
$nav = 'home';
$notices = notices_latest(3);
$blogs   = blogs_latest(3);
$open    = exhibitions_open();
$gallery = gallery_latest(6);
include VIEW_PATH . '/partials/header.php';
?>
<section class="hero">
  <h1>Capture. Share. Exhibit.</h1>
  <p>The home of AIUB's photographers — submit your work to exhibitions, tell stories in pictures and follow club news.</p>
  <div class="hero-actions">
    <?php if (current_user()): ?>
      <a class="btn" href="<?= url('Views/submit_photo.php') ?>">Submit a photo</a>
      <a class="btn btn-ghost" href="<?= url('Views/dashboard.php') ?>">My dashboard</a>
    <?php else: ?>
      <a class="btn" href="<?= url('Views/register.php') ?>">Join the club</a>
      <a class="btn btn-ghost" href="<?= url('Views/gallery.php') ?>">Browse the gallery</a>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="section-head"><h2>Open exhibitions</h2></div>
  <?php if (!$open): ?>
    <p class="muted">No exhibition is open for submissions right now. Check the notice board for updates.</p>
  <?php else: ?>
    <div class="grid grid-3">
      <?php foreach ($open as $e): ?>
        <article class="card">
          <span class="chip"><?= e($e['type']) ?> · <?= e($e['category']) ?></span>
          <h3><?= e($e['title']) ?></h3>
          <p class="muted"><?= e(excerpt((string) $e['description'], 120)) ?></p>
          <p class="small">Deadline: <strong><?= fmt_date($e['deadline']) ?></strong></p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="section">
  <div class="section-head"><h2>Latest from the gallery</h2><a href="<?= url('Views/gallery.php') ?>">View all →</a></div>
  <?php if (!$gallery): ?>
    <p class="muted">Selected photos will appear here once admins accept submissions.</p>
  <?php else: ?>
    <div class="gallery">
      <?php foreach ($gallery as $g): ?>
        <figure class="tile">
          <a href="<?= e(upload_url($g['image_path'])) ?>" data-lightbox="<?= e($g['title'] . ' — ' . $g['photographer']) ?>">
            <img src="<?= e(upload_url($g['thumb_path'])) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
          </a>
          <figcaption><strong><?= e($g['title']) ?></strong><span><?= e($g['category']) ?> · <?= e($g['photographer']) ?></span></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<div class="grid grid-2">
  <section class="section">
    <div class="section-head"><h2>Notice board</h2><a href="<?= url('Views/notices.php') ?>">All notices →</a></div>
    <?php foreach ($notices as $n): ?>
      <article class="card card-tight"><h3><?= e($n['title']) ?></h3>
        <p class="small muted"><?= fmt_date($n['created_at']) ?></p><p><?= e(excerpt($n['body'], 140)) ?></p></article>
    <?php endforeach; if (!$notices) echo '<p class="muted">No notices yet.</p>'; ?>
  </section>
  <section class="section">
    <div class="section-head"><h2>From the blog</h2><a href="<?= url('Views/blog.php') ?>">All posts →</a></div>
    <?php foreach ($blogs as $b): ?>
      <article class="card card-tight"><h3><a href="<?= url('Views/blog_post.php?id=' . (int) $b['id']) ?>"><?= e($b['title']) ?></a></h3>
        <p class="small muted"><?= fmt_date($b['created_at']) ?></p><p><?= e(excerpt($b['content'], 140)) ?></p></article>
    <?php endforeach; if (!$blogs) echo '<p class="muted">No posts yet.</p>'; ?>
  </section>
</div>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
