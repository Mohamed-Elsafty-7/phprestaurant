<aside class="col-md-3 col-lg-2 admin-sidebar">
    <div class="small text-uppercase fw-bold text-secondary px-3 mb-2" style="letter-spacing:.12em">Workspace</div>
    <nav class="nav flex-column">
        <a class="nav-link <?= ($activeAdminPage ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= e($adminBase . 'index.php') ?>"><i class="fa-solid fa-chart-pie"></i> Overview</a>
        <a class="nav-link <?= ($activeAdminPage ?? '') === 'categories' ? 'active' : '' ?>" href="<?= e($adminBase . 'categories/categories.php') ?>"><i class="fa-solid fa-layer-group"></i> Categories</a>
        <a class="nav-link <?= ($activeAdminPage ?? '') === 'recipes' ? 'active' : '' ?>" href="<?= e($adminBase . 'recipes/index.php') ?>"><i class="fa-solid fa-book-open"></i> Recipes</a>
        <a class="nav-link" href="<?= e($adminBase . '../index.php') ?>" target="_blank"><i class="fa-solid fa-globe"></i> Public website</a>
    </nav>
    <div class="mt-4 p-3 rounded-4" style="background:#f8f1e7">
        <div class="fw-bold mb-1" style="color:#2e4935"><i class="fa-solid fa-lightbulb me-1" style="color:#d96b32"></i>Kitchen note</div>
        <p class="small text-secondary mb-0">Keep recipe titles clear, ingredients complete, and cooking steps easy to follow.</p>
    </div>
</aside>
<main class="col-md-9 col-lg-10 admin-main">
    <?php show_flash(); ?>
