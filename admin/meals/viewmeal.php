<?php
include '../../config/database.php';
$meal = 'meal';
include '../inc/header.php';
include '../inc/sidebar.php';

if (!isset($_SESSION['admin'])) {
    $_SESSION['error'] = 'Login First!';
    header('location:../../auth/login.php');
    exit;
}

if (!isset($_GET['id'])) {
    $_SESSION['error'] = 'Please, Select a meal to edit!';
    header('location:meals.php');
    exit;
}
$id = (int) $_GET['id'];

$stmt = $pdo->prepare('SELECT * FROM meals WHERE id = ?');
$stmt->execute([$id]);
$meal = $stmt->fetch();
if (!$meal) {
    $_SESSION['error'] = "This meal doesn't exist!";
    header('location: meals.php');
    exit;
}
$category = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$category->execute([$meal['category_id']]);
$catname = $category->fetch();
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <div class="d-flex justify-content-between w-100">
        <h1 class="h2 border-bottom border-2 pb-3">
            <i class="fa-regular fa-file-lines h3"></i> View Meals :
        </h1>
        <div>
            <a href="meals.php" class="btn btn-outline-secondary rounded-pill">
                <i class="fa-classic fa-arrow-left"></i> Back to Meals
            </a>
        </div>
    </div>
</div>

<!-- meal -->
<div class="card shadow border-0 p-4 p-md-5 my-4">

    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <!-- meal_id     -->
        <h1 class="h3 mb-0 fw-bold text-primary">
            <i class="fa-solid fa-file-lines"></i> Meal #<?= htmlspecialchars($meal['id']) ?> <span class="ms-2 fs-6 small text-capitalize badge p-2 bg-<?php if ($meal['status'] == 'published') {
                                                                                                                                                            echo 'success';
                                                                                                                                                        } else {
                                                                                                                                                            echo 'secondary';
                                                                                                                                                        } ?>"><?= htmlspecialchars($meal['status']) ?></span>
        </h1>
        <a href="editmeal.php?id=<?= htmlspecialchars($meal['id']) ?>" class="btn btn-outline-secondary rounded-pill">Edit <i class="fa-solid fa-pen-to-square"></i></a>
    </div>
    <!-- meal content -->
    <div class="row g-4">

        <div class="col-md-5">
            <img src="../../uploads/<?= htmlspecialchars($meal['image']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($meal['title']) ?>">
        </div>

        <div class="col-md-7 d-flex flex-column">
            <h2 class="h3 fw-bold mb-3 text-dark">
                <?= htmlspecialchars($meal['title']) ?>
            </h2>

            <div class="mb-4">
                <p class="lead text-secondary mb-0">
                    "<?= htmlspecialchars($meal['content']) ?>".
                </p>
            </div>

            <div class="d-flex flex-wrap gap-3 mb-3">

                <span class="badge bg-success-subtle text-success-emphasis px-3 py-2 rounded-pill text-truncate" title="<?= htmlspecialchars($catname['name'] ?? 'Uncategorized') ?>" style="max-width: 200px;">
                    <i class="fa-solid fa-tag"></i>
                    <?= htmlspecialchars($catname['name'] ?? 'Uncategorized') ?>
                </span>

                <span class="badge bg-warning-subtle text-dark rounded-pill px-3 py-2">
                    <i class="fa-solid fa-eye me-1"></i>
                    <?= htmlspecialchars($meal['views']) ?> views
                </span>
            </div>

            <div class="text-muted small">

                <div class="mb-1">
                    <i class="fa-regular fa-calendar-days me-1"></i>
                    Created:
                    <strong><?= date('M d, Y  -  h:i A', strtotime($meal['created_at'])) ?></strong>
                </div>

                <div>
                    <i class="fa-regular fa-clock me-1"></i>
                    Updated:
                    <strong><?= date('M d, Y  -  h:i A', strtotime($meal['updated_at'])) ?></strong>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- comments -->
<div class="card shadow border-0 p-4 p-md-5 my-4">
    <?php
    $stmt = $pdo->prepare("SELECT * FROM comments WHERE meal_id = ? AND status = ?");
    $stmt->execute([$id, 'approved']);
    ?>
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <h1 class="h3 mb-0 fw-bold text-primary">
            <i class="fa-solid fa-comments"></i> Comments: <span class="badge bg-warning-subtle text-dark rounded-pill"><?= htmlspecialchars($stmt->rowCount()) ?></span>
        </h1>
    </div>

    <!-- if no comments -->
    <?php
    if ($stmt->rowCount() == 0) {
    ?>
        <div class="text-center py-3">
            <div class="mb-3">
                <i class="fa-regular fa-comments fa-3x text-muted opacity-50"></i>
            </div>
            <h5 class="text-muted mb-0">There's no comments yet on this meal!</h5>
        </div>
        <?php
    } else {
        while ($comment = $stmt->fetch()) {
        ?>

            <!-- comment -->
            <div class="p-4 border-bottom d-flex gap-3">

                <!-- avatar -->
                <div class="flex-shrink-0">
                    <div class="rounded-circle bg-primary bg-gradient text-white fw-semibold d-flex align-items-center justify-content-center text-capitalize"
                        style="width: 42px; height: 42px;">
                        <?= mb_substr($comment['name'], 0, 1) ?>
                    </div>
                </div>

                <!-- content -->
                <div class="text-wrap">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div>
                            <span class="fw-semibold text-dark">
                                <?= htmlspecialchars($comment['name']) ?>
                            </span>
                            <span class="text-muted small ms-3">
                                <?= htmlspecialchars($comment['email']) ?>
                            </span>
                        </div>
                    </div>
                    <p class="lead text-muted text-break">
                        "<?= htmlspecialchars($comment['comment']) ?>".
                    </p>
                </div>
            </div>
    <?php
        }
    }
    ?>

</div>

<?php include '../inc/footer.php' ?>