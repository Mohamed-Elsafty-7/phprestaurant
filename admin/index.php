<?php
require_once __DIR__ . '/../config/database.php';
require_admin('../auth/login.php');
$adminBase = '';
$activeAdminPage = 'dashboard';
$adminTitle = 'Overview';
$categoryCount = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$postCount = (int) $pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$publishedCount = (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$draftCount = (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn();
$latest = $pdo->query('SELECT p.id,p.title,p.status,p.created_at,c.name AS category_name FROM posts p INNER JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC,p.id DESC LIMIT 6')->fetchAll();
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="text-uppercase small fw-bold text-secondary mb-1" style="letter-spacing:.13em">Your kitchen, organized</div><h1 class="admin-heading h2 mb-1">Dashboard overview</h1><p class="text-secondary mb-0">Manage recipe content and keep your collection fresh.</p></div>
    <a href="recipes/add.php" class="btn btn-admin px-4"><i class="fa-solid fa-plus me-1"></i> Add recipe</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="admin-card p-3 h-100"><div class="d-flex justify-content-between align-items-center"><div><div class="small text-secondary">All recipes</div><div class="display-6 fw-bold"><?= $postCount ?></div></div><div class="stat-icon"><i class="fa-solid fa-book-open"></i></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="admin-card p-3 h-100"><div class="d-flex justify-content-between align-items-center"><div><div class="small text-secondary">Published</div><div class="display-6 fw-bold"><?= $publishedCount ?></div></div><div class="stat-icon" style="background:#e7f0e6;color:#47664c"><i class="fa-solid fa-circle-check"></i></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="admin-card p-3 h-100"><div class="d-flex justify-content-between align-items-center"><div><div class="small text-secondary">Drafts</div><div class="display-6 fw-bold"><?= $draftCount ?></div></div><div class="stat-icon" style="background:#fbf1d9;color:#9c741e"><i class="fa-solid fa-file-pen"></i></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="admin-card p-3 h-100"><div class="d-flex justify-content-between align-items-center"><div><div class="small text-secondary">Categories</div><div class="display-6 fw-bold"><?= $categoryCount ?></div></div><div class="stat-icon"><i class="fa-solid fa-layer-group"></i></div></div></div></div>
</div>
<div class="admin-card overflow-hidden">
    <div class="p-3 p-lg-4 d-flex justify-content-between align-items-center flex-wrap gap-2"><div><h2 class="h5 fw-bold mb-1" style="color:#2e4935">Recently added recipes</h2><p class="small text-secondary mb-0">A quick look at the latest content in your database.</p></div><a href="recipes/index.php" class="btn btn-outline-secondary btn-sm rounded-pill">Manage all recipes <i class="fa-solid fa-arrow-right ms-1"></i></a></div>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-4">Recipe</th><th>Category</th><th>Status</th><th>Added</th><th class="text-end pe-4">Action</th></tr></thead><tbody>
    <?php if (!$latest): ?><tr><td colspan="5" class="text-center py-5 text-secondary">No recipes yet. Add your first recipe to get started.</td></tr><?php else: foreach ($latest as $post): ?>
        <tr><td class="ps-4 fw-semibold"><?= e($post['title']) ?></td><td><?= e($post['category_name']) ?></td><td><span class="badge rounded-pill <?= $post['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e(ucfirst($post['status'])) ?></span></td><td class="text-secondary small"><?= e(date('M j, Y', strtotime($post['created_at']))) ?></td><td class="text-end pe-4"><a class="btn btn-sm btn-outline-secondary rounded-pill" href="recipes/view.php?id=<?= (int) $post['id'] ?>">View</a></td></tr>
    <?php endforeach; endif; ?>
    </tbody></table></div>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
