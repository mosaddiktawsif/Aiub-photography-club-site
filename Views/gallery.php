<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$pageTitle = 'Gallery'; $nav = 'gallery';
$cat = isset($_GET['category']) ? (string) $_GET['category'] : '';
if ($cat !== '' && !in_array($cat, CATEGORIES, true)) $cat = '';
$items = gallery_items($cat);
include VIEW_PATH . '/partials/header.php';
?>
<h1>Public gallery</h1>
<p class="muted">Photos selected by the club's admins.</p>
<div class="filters">
  <a href="<?= url('Views/gallery.php') ?>" class="<?= $cat === '' ? 'active' : '' ?>">All</a>
  <?php foreach (CATEGORIES as $c): ?>
    <a href="?category=<?= urlencode($c) ?>" class="<?= $cat === $c ? 'active' : '' ?>"><?= e($c) ?></a>
  <?php endforeach; ?>
</div>
<?php if (!$items): ?>
  <p class="empty">No photos to show yet<?= $cat ? ' in ' . e($cat) : '' ?>.</p>
<?php else: ?>
  <div class="gallery">
    <?php foreach ($items as $g): ?>
      <figure class="tile">
        <a href="<?= e(upload_url($g['image_path'])) ?>" data-lightbox="<?= e($g['title'] . ' — ' . $g['photographer']) ?>">
          <img src="<?= e(upload_url($g['thumb_path'])) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
        </a>
        <figcaption><strong><?= e($g['title']) ?></strong><span><?= e($g['category']) ?> · <?= e($g['photographer']) ?></span></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
