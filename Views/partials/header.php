<?php
$u = current_user();
$pageTitle = isset($pageTitle) ? $pageTitle : APP_NAME;
$nav = isset($nav) ? $nav : '';
$links = [
    'home'    => ['index.php', 'Home'],
    'blog'    => ['Views/blog.php', 'Blog'],
    'notices' => ['Views/notices.php', 'Notices'],
    'results' => ['Views/results.php', 'Results'],
    'gallery' => ['Views/gallery.php', 'Gallery'],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="<?= url('index.php') ?>"><span class="brand-mark">◎</span> <?= e(APP_NAME) ?></a>
    <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" data-nav-toggle>☰</button>
    <nav class="main-nav" data-nav>
      <?php foreach ($links as $key => $l): ?>
        <a href="<?= url($l[0]) ?>" class="<?= $nav === $key ? 'active' : '' ?>"><?= e($l[1]) ?></a>
      <?php endforeach; ?>
      <?php if ($u): ?>
        <span class="nav-sep"></span>
        <a href="<?= url('Views/dashboard.php') ?>" class="<?= $nav === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= url('Views/submit_photo.php') ?>" class="<?= $nav === 'submit' ? 'active' : '' ?>">Submit</a>
        <a href="<?= url('Views/history.php') ?>" class="<?= $nav === 'history' ? 'active' : '' ?>">My History</a>
        <?php if ($u['role'] === 'admin'): ?>
          <a href="<?= url('Views/admin/analytics.php') ?>" class="<?= $nav === 'admin' ? 'active' : '' ?>">Admin</a>
        <?php endif; ?>
        <form method="post" action="<?= url('Controllers/AuthController.php') ?>" class="inline-form">
          <?= csrf_field() ?><input type="hidden" name="action" value="logout">
          <button type="submit" class="btn btn-small btn-ghost">Log out (<?= e(strtok($u['name'], ' ')) ?>)</button>
        </form>
      <?php else: ?>
        <span class="nav-sep"></span>
        <a href="<?= url('Views/login.php') ?>" class="<?= $nav === 'login' ? 'active' : '' ?>">Login</a>
        <a href="<?= url('Views/register.php') ?>" class="btn btn-small">Join the club</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container page">
<?php foreach (flash_pull() as $f): ?>
  <div class="flash flash-<?= e($f['type']) ?>" role="alert"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
<?php if (!empty($adminArea)): ?>
  <div class="admin-bar">
    <?php
    $adminLinks = ['analytics' => 'Analytics', 'exhibitions' => 'Exhibitions', 'review' => 'Review', 'users' => 'Users',
                   'blog' => 'Blog', 'notices' => 'Notices', 'results' => 'Results'];
    foreach ($adminLinks as $k => $label): ?>
      <a href="<?= url('Views/admin/' . $k . '.php') ?>" class="<?= $adminArea === $k ? 'active' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
