<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
if (current_user()) redirect('Views/dashboard.php');
$pageTitle = 'Log in'; $nav = 'login';
$extraScripts = ['validation.js'];
include VIEW_PATH . '/partials/header.php';
?>
<div class="form-card">
  <h1>Welcome back</h1>
  <form method="post" action="<?= url('Controllers/AuthController.php') ?>" data-validate="login" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="login">
    <div class="js-errors" hidden></div>
    <label>Email
      <input type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" autofocus>
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="btn btn-block" type="submit">Log in</button>
  </form>
  <p class="small center">New here? <a href="<?= url('Views/register.php') ?>">Create an account</a></p>
</div>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
