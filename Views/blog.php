<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$pageTitle = 'Blog'; $nav = 'blog';
$perPage = 6;
$total = blogs_count();
$pages = max(1, (int) ceil($total / $perPage));
$page  = min($pages, max(1, (int) (isset($_GET['page']) ? $_GET['page'] : 1)));
$posts = blogs_page($page, $perPage);
include VIEW_PATH . '/partials/header.php';
?>
<h1>Club blog</h1>
<p class="muted">Weekly tips, spotlights and stories from the AIUB Photography Club.</p>
<?php if (!$posts): ?>
  <p class="empty">No blog posts yet. Check back soon!</p>
<?php else: ?>
  <div class="grid grid-3">
    <?php foreach ($posts as $b): ?>
      <article class="card blog-card">
        <?php if ($b['image_path']): ?>
          <a href="<?= url('Views/blog_post.php?id=' . (int) $b['id']) ?>"><img class="cover" src="<?= e(upload_url($b['image_path'])) ?>" alt="" loading="lazy"></a>
        <?php endif; ?>
        <h3><a href="<?= url('Views/blog_post.php?id=' . (int) $b['id']) ?>"><?= e($b['title']) ?></a></h3>
        <p class="small muted"><?= fmt_date($b['created_at']) ?><?= $b['author'] ? ' · ' . e($b['author']) : '' ?></p>
        <p><?= e(excerpt($b['content'], 150)) ?></p>
        <a class="read-more" href="<?= url('Views/blog_post.php?id=' . (int) $b['id']) ?>">Read more →</a>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if ($pages > 1): ?>
    <nav class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
