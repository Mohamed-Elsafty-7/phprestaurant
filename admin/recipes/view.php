<?php
require_once __DIR__ . '/../../config/database.php';
$adminBase = '../';
require_admin($adminBase . '../auth/login.php');
$activeAdminPage = 'recipes';
$adminTitle = 'Recipe details';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('warning', 'Choose a recipe to view.'); header('Location: index.php'); exit; }
$find = $pdo->prepare('SELECT p.*,c.name AS category_name FROM posts p INNER JOIN categories c ON c.id=p.category_id WHERE p.id=?');
$find->execute([$id]);
$recipe = $find->fetch();
if (!$recipe) { set_flash('danger', 'That recipe could not be found.'); header('Location: index.php'); exit; }
$ingredients = preg_split('/\r\n|\r|\n/', trim((string) $recipe['ingredients']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
$instructions = preg_split('/\r\n|\r|\n/', trim((string) $recipe['instructions']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="text-uppercase small fw-bold text-secondary mb-1" style="letter-spacing:.12em">Content preview</div><h1 class="admin-heading h2 mb-1">Recipe details</h1><p class="text-secondary mb-0">Review the complete post before publishing.</p></div><div class="d-flex gap-2"><a href="index.php" class="btn btn-outline-secondary rounded-pill">Back</a><a href="edit.php?id=<?= (int) $recipe['id'] ?>" class="btn btn-admin"><i class="fa-solid fa-pen me-1"></i>Edit recipe</a></div></div>
<section class="admin-card p-3 p-lg-4">
    <div class="row g-4 align-items-start">
        <div class="col-lg-5"><?php if ($recipe['image']): ?><img src="../../uploads/<?= e($recipe['image']) ?>" class="img-fluid rounded-4 w-100" style="max-height:380px;object-fit:cover" alt="<?= e($recipe['title']) ?>"><?php else: ?><div class="rounded-4 d-grid" style="height:300px;place-items:center;background:#f8f1e7;color:#ad9b82;font-size:3rem"><i class="fa-solid fa-bowl-food"></i></div><?php endif; ?></div>
        <div class="col-lg-7"><div class="d-flex gap-2 mb-3"><span class="badge text-bg-light"><?= e($recipe['category_name']) ?></span><span class="badge rounded-pill <?= $recipe['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e(ucfirst($recipe['status'])) ?></span></div><h2 class="h2 fw-bold" style="color:#2e4935"><?= e($recipe['title']) ?></h2><p class="text-secondary" style="line-height:1.8"><?= nl2br(e($recipe['content'])) ?></p><div class="d-flex flex-wrap gap-2 mb-3"><span class="badge text-bg-light">Prep: <?= (int) $recipe['prep_time'] ?> min</span><span class="badge text-bg-light">Cook: <?= (int) $recipe['cook_time'] ?> min</span><span class="badge text-bg-light">Serves: <?= (int) $recipe['servings'] ?></span><span class="badge text-bg-light">Difficulty: <?= e(ucfirst($recipe['difficulty'])) ?></span><span class="badge text-bg-light">Views: <?= number_format((int) $recipe['views']) ?></span></div><div class="small text-secondary">Created <?= e(date('M j, Y g:i A', strtotime($recipe['created_at']))) ?> · Updated <?= e(date('M j, Y g:i A', strtotime($recipe['updated_at']))) ?></div></div>
    </div>
    <hr class="my-4">
    <div class="row g-4"><div class="col-md-5"><h3 class="h5 fw-bold mb-3" style="color:#2e4935">Ingredients</h3><ul class="ps-3 mb-0"><?php foreach ($ingredients as $ingredient): ?><li class="mb-2 text-secondary"><?= e(ltrim($ingredient, "-• ")) ?></li><?php endforeach; ?></ul></div><div class="col-md-7"><h3 class="h5 fw-bold mb-3" style="color:#2e4935">Cooking instructions</h3><ol class="ps-3 mb-0"><?php foreach ($instructions as $step): ?><li class="mb-3 text-secondary"><?= e(preg_replace('/^\s*(?:\d+[.)]|[-•])\s*/', '', $step)) ?></li><?php endforeach; ?></ol></div></div>
</section>
<?php include __DIR__ . '/../inc/footer.php'; ?>
