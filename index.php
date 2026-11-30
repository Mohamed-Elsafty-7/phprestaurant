<?php
include 'inc/header.php';

$activeCategory = isset($_GET['category']) ? (string) $_GET['category'] : 'all';

$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

if ($activeCategory === 'all') {
    $stmt = $pdo->query("SELECT * FROM meals");
} else {
    $stmt = $pdo->prepare("SELECT * FROM meals WHERE category_id = ?");
    $stmt->execute([$activeCategory]);
}
?>

<!-- Hero -->
<div class="text-white py-5 mb-4" style="background:radial-gradient(ellipse at 50% 0%,#52634a 0%,#304b3d 48%,#20372e 100%);">
    <div class="container text-center py-4 py-md-5">
        <span class="text-uppercase small fw-semibold" style="color:#e5bd68;letter-spacing:.2em">Made fresh, served with care</span>
        <h1 class="display-4 fw-bold mb-2">Fresh Flavors, Unforgettable Moments</h1>
        <p class="lead mb-0">Discover comforting favorites and seasonal dishes, prepared with care and ready to enjoy.</p>
    </div>
</div>
</header>
<!-- Alert -->
<?php if (isset($_SESSION['error'])): ?>
    <div class="container">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<main class="container py-4">
    <div class="d-flex justify-content-between align-content-center flex-wrap gap-4 mb-4">
        <h2 class="mb-0 fw-bold">
            <span class="border-bottom border-warning border-4 pb-1">Our Menu</span>
        </h2>

        <!-- Categories Filter -->
        <form method="get" action="./" class="d-flex align-items-center gap-2">
            <label for="categories" class="form-label mb-0 text-muted small fw-medium">Filter by:</label>
            <select class="form-select shadow-sm" id="categories" name="category" style="max-width: 300px;" onchange="this.form.submit()">
                <option value="all" <?= $activeCategory === 'all' ? 'selected' : '' ?>>
                    Show All
                </option>
                <?php foreach ($categories as $category) { ?>
                    <option value="<?= htmlspecialchars($category['id']) ?>" <?= $activeCategory == $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php } ?>
            </select>
        </form>
    </div>

    <?php if ($stmt->rowCount() === 0) { ?>
        <!-- Empty State -->
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="fa-solid fa-inbox display-1 text-muted opacity-50"></i>
                <h3 class="fw-bold text-muted mt-3">No Meals Found</h3>
                <p class="text-muted mb-0">
                    <?= $activeCategory === 'all'
                        ? 'Check back later for new content.'
                        : 'No meals in this category yet.' ?>
                </p>
                <?php if ($activeCategory !== 'all') { ?>
                    <a href="./" class="btn btn-outline-primary mt-3">Show All Meals</a>
                <?php } ?>
            </div>
        </div>
    <?php } else { ?>
        <!-- meals Grid -->
        <div class="row g-4">
            <?php while ($meal = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card meal-card border-0 shadow-sm rounded-4 overflow-hidden h-100 transition-hover">

                        <!-- صورة الوجبة -->
                        <div class="position-relative">
                            <img src="uploads/<?= htmlspecialchars($meal['image']) ?>"
                                class="card-img-top object-fit-cover"
                                style="height: 230px;"
                                alt="<?= htmlspecialchars($meal['title']) ?>"
                                onerror="this.src='https://via.placeholder.com/400x230?text=No+Image'">

                            <?php if (($meal['status'] ?? '') === 'published'): ?>
                                <span class="badge bg-success position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2">
                                    <i class="fa-solid fa-check me-1"></i> Available
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2">
                                    <i class="fa-solid fa-xmark me-1"></i> Not available
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- محتوى الكارد -->
                        <div class="card-body d-flex flex-column p-4">

                            <!-- العنوان -->
                            <h5 class="card-title fw-bold mb-2 text-dark lh-sm">
                                <?= htmlspecialchars($meal['title']) ?>
                            </h5>

                            <!-- الوصف المختصر -->
                            <p class="card-text text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= htmlspecialchars($meal['content']) ?>
                            </p>

                            <!-- معلومات إضافية -->
                            <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                                <span>
                                    <i class="fa-regular fa-calendar-days me-1"></i>
                                    <?= date('d M Y', strtotime($meal['created_at'])) ?>
                                </span>
                                <span>
                                    <i class="fa-regular fa-eye me-1"></i>
                                    <?= number_format($meal['views'] ?? 0) ?> views
                                </span>
                            </div>

                            <!-- زر القراءة -->
                            <a href="meal.php?id=<?= (int)$meal['id'] ?>"
                                class="btn btn-primary rounded-pill w-100 py-2 fw-medium">
                                View meal
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</main>

<style>
    .meal-card {
        transition: all 0.3s ease;
    }

    .meal-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12) !important;
    }

    .meal-card .card-img-top {
        transition: transform 0.4s ease;
    }

    .meal-card:hover .card-img-top {
        transform: scale(1.04);
    }
</style>

<?php include 'inc/footer.php'; ?>