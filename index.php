<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Discover delicious recipes';

$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$search = trim((string) ($_GET['q'] ?? ''));
$categoryStatement = $pdo->query('SELECT id, name, description FROM categories ORDER BY name');
$categories = $categoryStatement->fetchAll();

$sql = "SELECT p.id, p.title, p.content, p.image, p.prep_time, p.cook_time, p.servings, p.difficulty, p.created_at,
               c.name AS category_name
        FROM posts p INNER JOIN categories c ON c.id = p.category_id
        WHERE p.status = 'published'";
$params = [];
if ($categoryId) {
    $sql .= ' AND p.category_id = :category_id';
    $params['category_id'] = $categoryId;
}
if ($search !== '') {
    $sql .= ' AND (p.title LIKE :search OR p.content LIKE :search OR p.ingredients LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
$sql .= ' ORDER BY p.created_at DESC, p.id DESC';
$recipeStatement = $pdo->prepare($sql);
$recipeStatement->execute($params);
$recipes = $recipeStatement->fetchAll();

include __DIR__ . '/inc/header.php';
?>
<section class="hero">
    <div class="container hero-inner">
        <div class="eyebrow mb-3"><i class="fa-solid fa-leaf me-2"></i>Fresh ideas for your kitchen</div>
        <h1>Make something <span style="color:#f3cd82">delicious</span> today.</h1>
        <p class="mt-4 mb-4">Find recipes worth sharing, explore new flavors, and follow simple steps to bring your next favorite meal to life.</p>
        <a href="#recipes" class="btn btn-food">Explore the recipes <i class="fa-solid fa-arrow-down ms-2"></i></a>
    </div>
</section>

<main>
    <section class="container page-section" id="recipes">
        <?php show_flash(); ?>
        <div class="row align-items-end g-3 mb-4">
            <div class="col-lg-7">
                <div class="section-kicker mb-2">From our kitchen</div>
                <h2 class="section-title display-6 mb-2">Recipes to bring people together</h2>
                <p class="text-secondary mb-0">Browse the collection and find the right dish for your next meal.</p>
            </div>
            <div class="col-lg-5">
                <form method="get" action="index.php" class="search-box d-flex align-items-center">
                    <?php if ($categoryId): ?><input type="hidden" name="category" value="<?= (int) $categoryId ?>"><?php endif; ?>
                    <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                    <input class="form-control" type="search" name="q" value="<?= e($search) ?>" placeholder="Search recipes or ingredients..." aria-label="Search recipes">
                    <button class="btn btn-food btn-sm" type="submit">Search</button>
                </form>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a class="category-chip <?= !$categoryId ? 'active' : '' ?>" href="index.php<?= $search !== '' ? '?q=' . urlencode($search) : '' ?>">All recipes</a>
            <?php foreach ($categories as $category): ?>
                <a class="category-chip <?= $categoryId === (int) $category['id'] ? 'active' : '' ?>" href="index.php?category=<?= (int) $category['id'] ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>"><?= e($category['name']) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (!$recipes): ?>
            <div class="detail-panel text-center py-5">
                <div class="display-4 mb-3" style="color:#d7c5ab"><i class="fa-solid fa-bowl-food"></i></div>
                <h3 class="section-title h4">No recipes found</h3>
                <p class="text-secondary mb-3">Try another search or choose a different category.</p>
                <a href="index.php#recipes" class="btn btn-outline-food">View all recipes</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($recipes as $recipe): ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="recipe-card">
                            <?php if (!empty($recipe['image'])): ?>
                                <img class="recipe-image" src="uploads/<?= e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="recipe-placeholder"><i class="fa-solid fa-bowl-food"></i></div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-3"><span class="section-kicker"><?= e($recipe['category_name']) ?></span><span class="recipe-meta"><i class="fa-regular fa-clock me-1"></i><?= (int) $recipe['prep_time'] + (int) $recipe['cook_time'] ?> min</span></div>
                                <h3 class="recipe-title mb-2"><?= e($recipe['title']) ?></h3>
                                <p class="recipe-excerpt mb-3"><?= e($recipe['content']) ?></p>
                                <div class="d-flex flex-wrap gap-2 mb-4">
                                    <span class="meta-pill"><i class="fa-solid fa-signal"></i><?= e(ucfirst($recipe['difficulty'])) ?></span>
                                    <span class="meta-pill"><i class="fa-solid fa-users"></i><?= (int) $recipe['servings'] ?> servings</span>
                                </div>
                                <a class="btn btn-outline-food w-100 mt-auto" href="recipe.php?id=<?= (int) $recipe['id'] ?>">View recipe <i class="fa-solid fa-arrow-right ms-2"></i></a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
