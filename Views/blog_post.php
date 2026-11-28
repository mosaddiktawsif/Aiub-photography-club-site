<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$post = blog_find((int) (isset($_GET['id']) ? $_GET['id'] : 0));
if (!$post) { http_response_code(404); }
$pageTitle = $post ? $post['title'] : 'Not found'; $nav = 'blog';
include VIEW_PATH . '/partials/header.php';
?>
<?php if (!$post): ?>
  <p class="empty">That blog post could not be found. <a href="<?= url('Views/blog.php') ?>">Back to the blog</a></p>
<?php else: ?>
  <article class="article">
    <p><a href="<?= url('Views/blog.php') ?>">← All posts</a></p>
    <h1><?= e($post['title']) ?></h1>
    <p class="small muted"><?= fmt_date($post['created_at']) ?><?= $post['author'] ? ' · by ' . e($post['author']) : '' ?></p>
    <?php if ($post['image_path']): ?><img class="cover cover-lg" src="<?= e(upload_url($post['image_path'])) ?>" alt=""><?php endif; ?>
    <div class="prose"><?= $post['content'] /* sanitised on save */ ?></div>
  </article>
<?php endif; ?>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
