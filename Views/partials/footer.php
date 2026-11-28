</main>
<footer class="site-footer">
  <div class="container">
    <p>© <?= date('Y') ?> <?= e(APP_NAME) ?> · American International University-Bangladesh</p>
  </div>
</footer>
<script src="<?= asset('js/app.js') ?>"></script>
<?php if (!empty($extraScripts)) foreach ($extraScripts as $s): ?>
<script src="<?= asset('js/' . $s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
