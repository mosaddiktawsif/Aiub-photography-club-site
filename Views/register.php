<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
if (current_user()) redirect('Views/dashboard.php');
$pageTitle = 'Register'; $nav = 'login';
$extraScripts = ['validation.js'];
include VIEW_PATH . '/partials/header.php';
?>
<div class="form-card">
  <h1>Join the club</h1>
  <p class="muted">Create your account to submit photos and join exhibitions.</p>
  <form method="post" action="<?= url('Controllers/AuthController.php') ?>" data-validate="register" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="register">
    <div class="js-errors" hidden></div>
    <label>Full name
      <input type="text" name="name" value="<?= e(old('name')) ?>" maxlength="100" required autocomplete="name">
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e(old('email')) ?>" maxlength="150" required autocomplete="email">
    </label>
    <label>Password <small>(min <?= MIN_PASSWORD ?> characters)</small>
      <input type="password" name="password" minlength="<?= MIN_PASSWORD ?>" required autocomplete="new-password">
    </label>
    <label>Confirm password
      <input type="password" name="password_confirm" required autocomplete="new-password">
    </label>
    <label>Your photography category
      <select name="photo_role" required>
        <?php foreach (PHOTO_ROLES as $r): ?>
          <option value="<?= e($r) ?>" <?= old('photo_role', 'General') === $r ? 'selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <button class="btn btn-block" type="submit">Create account</button>
  </form>
  <p class="small center">Already a member? <a href="<?= url('Views/login.php') ?>">Log in</a></p>
</div>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
