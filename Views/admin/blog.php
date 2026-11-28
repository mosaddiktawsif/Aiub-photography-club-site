<?php
require_once __DIR__ . '/../../Controllers/bootstrap.php';
require_admin();
$pageTitle = 'Manage blog'; $nav = 'admin'; $adminArea = 'blog';
$editing = isset($_GET['edit']) ? blog_find((int) $_GET['edit']) : null;
$posts   = blogs_page(1, 100);
$extraScripts = ['editor.js'];
$valTitle   = old('title', $editing ? $editing['title'] : '');
$valContent = old('content', $editing ? $editing['content'] : '');
include VIEW_PATH . '/partials/header.php';
?>
<h1>Blog</h1>
<section class="card">
  <h2><?= $editing ? 'Edit post' : 'Write a new post' ?></h2>
  <form method="post" action="<?= url('Controllers/AdminController.php') ?>" enctype="multipart/form-data" data-editor-form>
    <?= csrf_field() ?><input type="hidden" name="action" value="blog_save">
    <input type="hidden" name="id" value="<?= $editing ? (int) $editing['id'] : 0 ?>">
    <label>Title <input type="text" name="title" value="<?= e($valTitle) ?>" maxlength="160" required></label>
    <label>Cover image <small>(optional, JPG/PNG)</small> <input type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"></label>
    <?php if ($editing && $editing['image_path']): ?>
      <p class="small"><img class="thumb" src="<?= e(upload_url($editing['image_path'])) ?>" alt="">
        <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove current cover image</label></p>
    <?php endif; ?>
    <label>Content
      <div class="editor-toolbar" data-editor-toolbar hidden>
        <button type="button" data-cmd="bold"><b>B</b></button>
        <button type="button" data-cmd="italic"><i>I</i></button>
        <button type="button" data-cmd="underline"><u>U</u></button>
        <button type="button" data-cmd="formatBlock" data-arg="h2">H2</button>
        <button type="button" data-cmd="formatBlock" data-arg="p">¶</button>
        <button type="button" data-cmd="insertUnorderedList">• List</button>
        <button type="button" data-cmd="insertOrderedList">1. List</button>
        <button type="button" data-cmd="formatBlock" data-arg="blockquote">❝</button>
        <button type="button" data-cmd="createLink">Link</button>
        <button type="button" data-cmd="removeFormat">Clear</button>
      </div>
      <div class="editor-area prose" contenteditable="true" data-editor-area hidden></div>
      <textarea name="content" rows="10" data-editor-source required><?= e($valContent) ?></textarea>
    </label>
    <button class="btn" type="submit"><?= $editing ? 'Save changes' : 'Publish post' ?></button>
    <?php if ($editing): ?><a class="btn btn-ghost" href="<?= url('Views/admin/blog.php') ?>">Cancel</a><?php endif; ?>
  </form>
</section>

<h2 class="section">Published posts</h2>
<?php if (!$posts): ?><p class="empty">No posts yet.</p><?php else: ?>
<div class="table-wrap"><table class="table">
  <thead><tr><th>Title</th><th>Author</th><th>Published</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($posts as $p): ?>
    <tr>
      <td><a href="<?= url('Views/blog_post.php?id=' . (int) $p['id']) ?>"><?= e($p['title']) ?></a></td>
      <td><?= e($p['author'] ?: '—') ?></td><td><?= fmt_date($p['created_at']) ?></td>
      <td class="actions">
        <a class="btn btn-small btn-ghost" href="?edit=<?= (int) $p['id'] ?>">Edit</a>
        <form method="post" action="<?= url('Controllers/AdminController.php') ?>" class="inline-form" data-confirm="Delete this blog post?">
          <?= csrf_field() ?><input type="hidden" name="action" value="blog_delete"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <button class="btn btn-small btn-danger" type="submit">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
<?php old_clear(); include VIEW_PATH . '/partials/footer.php'; ?>
