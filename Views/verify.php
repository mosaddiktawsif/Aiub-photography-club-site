<?php
require_once __DIR__ . '/../Controllers/bootstrap.php';
$pageTitle = 'Verify email'; $nav = 'login';
$state = 'info';   // info | ok | bad
if (isset($_GET['token'])) {
    $token = (string) $_GET['token'];
    $state = (preg_match('/^[a-f0-9]{64}$/', $token) && user_verify_token($token)) ? 'ok' : 'bad';
}
$devLink = (DEV_SHOW_VERIFY_LINK && !empty($_SESSION['dev_verify_link'])) ? $_SESSION['dev_verify_link'] : '';
if ($state === 'ok') unset($_SESSION['dev_verify_link']);
include VIEW_PATH . '/partials/header.php';
?>
<div class="form-card center">
  <?php if ($state === 'ok'): ?>
    <h1>Email verified ✔</h1>
    <p>Thanks! Your account is ready. You can now log in and submit photos.</p>
    <a class="btn" href="<?= url('Views/login.php') ?>">Log in</a>
  <?php elseif ($state === 'bad'): ?>
    <h1>Link not valid</h1>
    <p>This verification link is invalid or was already used. Log in and use “Resend verification” on your dashboard to get a new one.</p>
    <a class="btn" href="<?= url('Views/login.php') ?>">Log in</a>
  <?php else: ?>
    <h1>Check your inbox</h1>
    <p>We sent a verification link to your email address. Open it to activate your account.</p>
    <?php if ($devLink): ?>
      <div class="flash flash-info left">
        <strong>Developer mode:</strong> no mail server is configured, so here is your link:<br>
        <a href="<?= e($devLink) ?>"><?= e($devLink) ?></a>
      </div>
    <?php endif; ?>
    <a class="btn btn-ghost" href="<?= url('Views/login.php') ?>">Go to login</a>
  <?php endif; ?>
</div>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
