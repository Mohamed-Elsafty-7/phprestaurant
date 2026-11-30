<?php
require_once __DIR__ . '/../../config/database.php';
$adminBase = '../';
require_admin($adminBase . '../auth/login.php');
$activeAdminPage = 'recipes';
$adminTitle = 'Manage recipes';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!csrf_is_valid()) {
        set_flash('danger', 'Your session expired. Please try again.');
        header('Location: index.php');
        exit;
    }
    $id = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT);
    if ($id) {
        $find = $pdo->prepare('SELECT image FROM posts WHERE id = ?');
        $find->execute([$id]);
        $existing = $find->fetch();
        if ($existing) {
            $delete = $pdo->prepare('DELETE FROM posts WHERE id = ?');
            $delete->execute([$id]);
            if ($delete->rowCount()) {
                remove_recipe_image($existing['image'], __DIR__ . '/../../uploads');
                set_flash('success', 'Recipe deleted successfully.');
            }
        } else {
            set_flash('warning', 'That recipe was not found.');
        }
    }
    header('Location: index.php');
    exit;
}

$recipes = $pdo->query('SELECT p.id,p.title,p.image,p.status,p.created_at,p.views,c.name AS category_name FROM posts p INNER JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC,p.id DESC')->fetchAll();
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="text-uppercase small fw-bold text-secondary mb-1" style="letter-spacing:.12em">Content library</div><h1 class="admin-heading h2 mb-1">Manage recipes</h1><p class="text-secondary mb-0">View, edit, publish, or remove recipe posts.</p></div><a href="add.php" class="btn btn-admin px-4"><i class="fa-solid fa-plus me-1"></i>Add recipe</a></div>
<section class="admin-card overflow-hidden">
    <div class="p-3 p-lg-4 border-bottom d-flex justify-content-between align-items-center"><div><h2 class="h5 fw-bold mb-1" style="color:#2e4935">All recipes</h2><p class="small text-secondary mb-0"><?= count($recipes) ?> recipes, including drafts</p></div><span class="badge rounded-pill text-bg-success px-3 py-2"><?= count($recipes) ?></span></div>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-3">Recipe</th><th>Category</th><th>Status</th><th>Views</th><th>Added</th><th class="text-end pe-3">Actions</th></tr></thead><tbody>
    <?php if (!$recipes): ?><tr><td colspan="6" class="text-center py-5 text-secondary">Your recipe list is empty. Add the first recipe.</td></tr><?php else: foreach ($recipes as $recipe): ?>
        <tr><td class="ps-3"><div class="d-flex align-items-center gap-3"><?php if ($recipe['image']): ?><img class="thumb" src="../../uploads/<?= e($recipe['image']) ?>" alt=""><?php else: ?><div class="thumb d-grid place-items-center text-secondary" style="display:grid;place-items:center"><i class="fa-solid fa-bowl-food"></i></div><?php endif; ?><span class="fw-bold"><?= e($recipe['title']) ?></span></div></td><td><?= e($recipe['category_name']) ?></td><td><span class="badge rounded-pill <?= $recipe['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e(ucfirst($recipe['status'])) ?></span></td><td class="small text-secondary"><?= number_format((int) $recipe['views']) ?></td><td class="small text-secondary"><?= e(date('M j, Y', strtotime($recipe['created_at']))) ?></td><td class="text-end pe-3"><div class="d-inline-flex gap-1"><a class="btn btn-sm btn-outline-secondary rounded-pill" href="view.php?id=<?= (int) $recipe['id'] ?>" title="View"><i class="fa-regular fa-eye"></i></a><a class="btn btn-sm btn-outline-secondary rounded-pill" href="edit.php?id=<?= (int) $recipe['id'] ?>" title="Edit"><i class="fa-solid fa-pen"></i></a><form method="post" onsubmit="return confirm('Delete this recipe permanently?');"><?= csrf_input() ?><input type="hidden" name="delete_id" value="<?= (int) $recipe['id'] ?>"><button class="btn btn-sm btn-outline-danger rounded-pill" type="submit" title="Delete"><i class="fa-solid fa-trash"></i></button></form></div></td></tr>
    <?php endforeach; endif; ?>
    </tbody></table></div>
</section>
<?php include __DIR__ . '/../inc/footer.php'; ?>
