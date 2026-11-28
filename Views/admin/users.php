<?php
require_once __DIR__ . '/../../Controllers/bootstrap.php';
$me = require_admin();
$pageTitle = 'Users'; $nav = 'admin'; $adminArea = 'users';
$q = mb_substr(trim((string) (isset($_GET['q']) ? $_GET['q'] : '')), 0, 100);
$users = users_all($q);
$edit  = isset($_GET['edit']) ? user_find((int) $_GET['edit']) : null;
include VIEW_PATH . '/partials/header.php';
?>
<h1>User management</h1>

<?php if ($edit): ?>
<section class="card">
  <h2>Edit user #<?= (int) $edit['id'] ?></h2>
  <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="form-grid">
    <?= csrf_field() ?><input type="hidden" name="action" value="user_update"><input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
    <label>Name <input type="text" name="name" value="<?= e($edit['name']) ?>" required maxlength="100"></label>
    <label>Email <input type="email" name="email" value="<?= e($edit['email']) ?>" required maxlength="150"></label>
    <label>System role
      <select name="role">
        <option value="member" <?= $edit['role'] === 'member' ? 'selected' : '' ?>>member</option>
        <option value="admin" <?= $edit['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
      </select></label>
    <label>Photography category
      <select name="photo_role">
        <?php foreach (PHOTO_ROLES as $r): ?><option <?= $edit['photo_role'] === $r ? 'selected' : '' ?>><?= e($r) ?></option><?php endforeach; ?>
      </select></label>
    <div class="span-2"><button class="btn" type="submit">Save changes</button>
      <a class="btn btn-ghost" href="<?= url('Views/admin/users.php') ?>">Cancel</a></div>
  </form>
</section>
<?php endif; ?>

<form method="get" class="search-bar">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search users by name or email…">
  <button class="btn" type="submit">Search</button>
  <?php if ($q !== ''): ?><a class="btn btn-ghost" href="<?= url('Views/admin/users.php') ?>">Clear</a><?php endif; ?>
</form>

<div class="table-wrap"><table class="table">
  <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Category</th><th>Verified</th><th>Last login</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): $self = (int) $u['id'] === (int) $me['id']; ?>
    <tr>
      <td><strong><?= e($u['name']) ?></strong><?= $self ? ' <span class="small muted">(you)</span>' : '' ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['role']) ?></td>
      <td><?= e($u['photo_role']) ?></td>
      <td><?= $u['email_verified'] ? '✔' : '—' ?></td>
      <td><?= $u['last_login'] ? fmt_date($u['last_login'], true) : '—' ?></td>
      <td><?= status_badge($u['status']) ?></td>
      <td class="actions">
        <a class="btn btn-small btn-ghost" href="?edit=<?= (int) $u['id'] ?>">Edit</a>
        <?php if (!$self): ?>
          <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="inline-form">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
            <?php if ($u['status'] === 'active'): ?>
              <input type="hidden" name="action" value="user_block"><button class="btn btn-small btn-danger" type="submit">Block</button>
            <?php else: ?>
              <input type="hidden" name="action" value="user_unblock"><button class="btn btn-small btn-ok" type="submit">Unblock</button>
            <?php endif; ?>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$users): ?><tr><td colspan="8" class="muted">No users found.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php include VIEW_PATH . '/partials/footer.php'; ?>
