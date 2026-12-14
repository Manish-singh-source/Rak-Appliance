<?php if ($page === 'manufacturing'): ?>
<header class="header">
    <div class="container">
        <?php require __DIR__ . '/navbar.php'; ?>
    </div>
</header>
<?php else: ?>
<header class="header">
    <?php require __DIR__ . '/navbar.php'; ?>
</header>
<?php endif; ?>
