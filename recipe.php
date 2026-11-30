<?php
require_once __DIR__ . '/config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('warning', 'Choose a recipe to see its details.');
    header('Location: index.php');
    exit;
}

$statement = $pdo->prepare("SELECT p.*, c.name AS category_name
    FROM posts p INNER JOIN categories c ON c.id = p.category_id
    WHERE p.id = :id AND p.status = 'published' LIMIT 1");
$statement->execute(['id' => $id]);
$recipe = $statement->fetch();
if (!$recipe) {
    http_response_code(404);
    $pageTitle = 'Recipe not found';
    include __DIR__ . '/inc/header.php';
    echo '<main class="container page-section text-center"><h1 class="section-title">Recipe not found</h1><p class="text-secondary">This recipe may have been removed or is not published.</p><a class="btn btn-food" href="index.php">Back to recipes</a></main>';
    include __DIR__ . '/inc/footer.php';
    exit;
}

$viewUpdate = $pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = ?');
$viewUpdate->execute([$id]);
$recipe['views'] = (int) $recipe['views'] + 1;
$pageTitle = $recipe['title'];
include __DIR__ . '/inc/header.php';

$ingredients = preg_split('/\r\n|\r|\n/', trim((string) $recipe['ingredients']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
$instructions = preg_split('/\r\n|\r|\n/', trim((string) $recipe['instructions']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
?>
<main class="container page-section">
    <div class="mb-4"><a href="index.php#recipes" class="text-decoration-none fw-bold" style="color:var(--food-orange-dark)"><i class="fa-solid fa-arrow-left me-2"></i>Back to all recipes</a></div>
    <div class="row g-4 g-xl-5 align-items-start mb-5">
        <div class="col-lg-6">
            <?php if (!empty($recipe['image'])): ?>
                <img class="recipe-detail-image shadow-sm" src="uploads/<?= e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>">
            <?php else: ?>
                <div class="recipe-placeholder rounded-4" style="height:390px"><i class="fa-solid fa-bowl-food"></i></div>
            <?php endif; ?>
        </div>
        <div class="col-lg-6">
            <div class="section-kicker mb-2"><?= e($recipe['category_name']) ?></div>
            <h1 class="section-title display-5 mb-3"><?= e($recipe['title']) ?></h1>
            <p class="text-secondary fs-5" style="line-height:1.8"><?= nl2br(e($recipe['content'])) ?></p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <span class="meta-pill"><i class="fa-regular fa-clock"></i> Prep <?= (int) $recipe['prep_time'] ?> min</span>
                <span class="meta-pill"><i class="fa-solid fa-fire-burner"></i> Cook <?= (int) $recipe['cook_time'] ?> min</span>
                <span class="meta-pill"><i class="fa-solid fa-users"></i> <?= (int) $recipe['servings'] ?> servings</span>
                <span class="meta-pill"><i class="fa-solid fa-signal"></i> <?= e(ucfirst($recipe['difficulty'])) ?></span>
            </div>
            <div class="text-muted small mt-4"><i class="fa-regular fa-eye me-1"></i><?= number_format((int) $recipe['views']) ?> views</div>
        </div>
    </div>

    <div class="row g-4">
        <section class="col-lg-5">
            <div class="detail-panel h-100">
                <div class="section-kicker mb-2">Get everything ready</div>
                <h2 class="section-title h3 mb-4">Ingredients</h2>
                <?php if ($ingredients): ?>
                    <ul class="ingredient-list ps-3 mb-0">
                        <?php foreach ($ingredients as $ingredient): ?><li><?= e(ltrim($ingredient, "-• ")) ?></li><?php endforeach; ?>
                    </ul>
                <?php else: ?><p class="text-secondary mb-0">Ingredients have not been added yet.</p><?php endif; ?>
            </div>
        </section>
        <section class="col-lg-7">
            <div class="detail-panel h-100">
                <div class="section-kicker mb-2">Let's start cooking</div>
                <h2 class="section-title h3 mb-4">Step-by-step instructions</h2>
                <?php if ($instructions): ?>
                    <ol class="instruction-list mb-0">
                        <?php foreach ($instructions as $step): ?><li><?= e(preg_replace('/^\s*(?:\d+[.)]|[-•])\s*/', '', $step)) ?></li><?php endforeach; ?>
                    </ol>
                <?php else: ?><p class="text-secondary mb-0">Cooking instructions have not been added yet.</p><?php endif; ?>
            </div>
        </section>
    </div>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
