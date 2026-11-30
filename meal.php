<?php
include 'inc/header.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM meals WHERE id = ?");
    $stmt->execute([$id]);
    $meal = $stmt->fetch();
    if (!$meal) {
        $_SESSION['error'] = "That meal doesn't exist!";
        header('location: ./');
        exit;
    } elseif ($meal['status'] == 'drafted') {
        $_SESSION['error'] = "That meal is not available right now!";
        header('location: ./');
        exit;
    }



    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $views = $pdo->prepare('UPDATE meals SET views = views + 1 , updated_at = updated_at WHERE id = ?');
        $views->execute([$id]);
        $meal['views']++;
    }

    $categories = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $categories->execute([$meal['category_id']]);
    $catname = $categories->fetch();
} else {
    $_SESSION['error'] = 'Select a meal to preview!';
    header('location: ./');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_SESSION['user_id'])) {
        $_SESSION['error'] = 'Please sign in or create an account before writing a review.';
        header("Location: auth/login.php");
        exit;
    }

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        $_SESSION['errors'] = ['Your form expired. Please try again.'];
        $_SESSION['open_modal'] = true;
        header("Location: meal.php?id={$id}#comments");
        exit;
    }

    $comment = trim($_POST['comment'] ?? '');

    $errors = [];

    if ($comment === '' || mb_strlen($comment) > 5000) {
        $errors[] = 'Please enter your comment!';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = compact('comment');
        $_SESSION['open_modal'] = true;
        header("Location: meal.php?id={$id}#comments");
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO comments (user_id, name, email, comment, meal_id) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $comment, $id]);

    $_SESSION['success'] = 'Your comment has been added successfully!<br><small>Waiting for Admin approval.</small>';
    header("Location: meal.php?id={$id}");
    exit;
}
?>

</header>

<main class="container py-5">

    <!-- Success Message -->
    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-check me-3 fs-5"></i>
                <div><?= $_SESSION['success'] ?></div>
            </div>
        </div>
    <?php unset($_SESSION['success']);
    } ?>

    <!-- Meal Card -->
    <div class="card border-0 shadow-sm overflow-hidden mb-5">
        <div class="card-body p-4 p-md-5">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h1 class="h4 mb-0 fw-bold text-primary">
                    <i class="fa-solid fa-file-lines me-2"></i>Meal #<?= htmlspecialchars($meal['id']) ?>
                </h1>
                <a href="./" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
            </div>

            <div class="row g-4 align-items-start">
                <!-- Image -->
                <div class="col-lg-5">
                    <div class="position-relative rounded-4 overflow-hidden shadow-sm">
                        <img src="uploads/<?= htmlspecialchars($meal['image']) ?>"
                            class="img-fluid w-100"
                            style="max-height: 340px; object-fit: cover;"
                            alt="<?= htmlspecialchars($meal['title']) ?>"
                            onerror="this.src='https://via.placeholder.com/500x340?text=No+Image'">
                    </div>
                </div>

                <!-- Content -->
                <div class="col-lg-7">
                    <h2 class="h3 fw-bold mb-3"><?= htmlspecialchars($meal['title']) ?></h2>

                    <p class="text-secondary mb-4" style="line-height: 1.8;">
                        "<?= nl2br(htmlspecialchars($meal['content'])) ?>".
                    </p>

                    <!-- Badges -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3 py-2">
                            <i class="fa-solid fa-tag me-1"></i>
                            <?= htmlspecialchars($catname['name'] ?? 'Uncategorized') ?>
                        </span>
                        <span class="badge bg-warning-subtle text-dark rounded-pill px-3 py-2">
                            <i class="fa-solid fa-eye me-1"></i>
                            <?= number_format($meal['views']) ?> views
                        </span>
                    </div>

                    <!-- Dates -->
                    <div class="text-muted small">
                        <div class="mb-1">
                            <i class="fa-regular fa-calendar-days me-1"></i>
                            Created: <strong><?= date('M d, Y  -  h:i A', strtotime($meal['created_at'])) ?></strong>
                        </div>
                        <div>
                            <i class="fa-regular fa-clock me-1"></i>
                            Updated: <strong><?= date('M d, Y  -  h:i A', strtotime($meal['updated_at'])) ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div id="comments" class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">

            <?php
            $stmt = $pdo->prepare("SELECT * FROM comments WHERE meal_id = ? AND status = ? ORDER BY created_at DESC");
            $stmt->execute([$id, 'approved']);
            $commentsCount = $stmt->rowCount();
            ?>

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 pb-3 border-bottom">
                <h2 class="h4 mb-0 fw-bold text-primary">
                    <i class="fa-solid fa-comments me-2"></i>
                    Reviews
                    <span class="badge bg-warning-subtle text-dark rounded-pill ms-1"><?= htmlspecialchars($commentsCount) ?></span>
                </h2>

                <?php if (!empty($_SESSION['user_id'])) { ?>
                    <button type="button" class="btn btn-outline-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#commentModal"><i class="fa-solid fa-plus-circle me-1"></i> Write a Review</button>
                <?php } else { ?>
                    <a class="btn btn-outline-primary rounded-pill px-4" href="auth/login.php?return=<?= urlencode('meal.php?id=' . $id . '#comments') ?>"><i class="fa-solid fa-right-to-bracket me-1"></i> Sign in to review</a>
                <?php } ?>
            </div>

            <!-- Reviews List -->
            <?php if ($commentsCount === 0) { ?>
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fa-regular fa-comments fa-3x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted">No comments yet</h5>
                    <p class="text-muted small mb-0">Be the first one to share your thoughts!</p>
                </div>
            <?php } else { ?>
                <div class="comments-list">
                    <?php while ($comment = $stmt->fetch()) { ?>
                        <div class="d-flex gap-3 py-4 border-bottom">
                            <!-- Avatar -->
                            <div class="flex-shrink-0">
                                <div class="rounded-circle bg-primary bg-gradient text-white fw-semibold d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px; font-size: 1.1rem;">
                                    <?= mb_strtoupper(mb_substr($comment['name'] ?? 'Uncategorized', 0, 1)) ?>
                                </div>
                            </div>

                            <!-- Comment Content -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div>
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($comment['name'] ?? 'Uncategorized') ?></span>
                                    </div>
                                </div>
                                <p class="lead text-secondary mb-0 text-break">
                                    "<?= htmlspecialchars($comment['comment']) ?>".
                                </p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>

        </div>
    </div>

    <!-- Comment Modal -->
    <?php if (!empty($_SESSION['user_id'])) { ?>
        <div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-primary text-white border-0">
                        <h5 class="modal-title fw-semibold" id="commentModalLabel">
                            <i class="fa-solid fa-pen-to-square me-2"></i>Add a Review
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">

                        <!-- Errors -->
                        <?php if (isset($_SESSION['errors'])) { ?>
                            <div class="alert alert-danger border-0 shadow-sm">
                                <div class="d-flex align-items-start">
                                    <ul class="mb-0 ps-3">
                                        <?php foreach ($_SESSION['errors'] as $error) { ?>
                                            <li><?= htmlspecialchars($error) ?></li>
                                        <?php }
                                        unset($_SESSION['errors']); ?>
                                    </ul>
                                </div>
                            </div>
                        <?php } ?>

                        <form method="post" action="meal.php?id=<?= $id ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <p class="text-muted">Posting as <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>

                            <div class="mb-4">
                                <label for="comment" class="form-label fw-medium">Comment</label>
                                <textarea class="form-control"
                                    name="comment"
                                    id="comment"
                                    rows="4"
                                    maxlength="5000" required
                                    placeholder="Write your comment here..."><?= htmlspecialchars($_SESSION['old']['comment'] ?? '') ?></textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fa-solid fa-paper-plane me-1"></i> Send
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

</main>

<?php
if (!empty($_SESSION['open_modal'])) {
?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = new bootstrap.Modal(document.getElementById('commentModal'));
            modal.show();
        });
    </script>
<?php
    unset($_SESSION['open_modal']);
}
unset($_SESSION['old']);
include 'inc/footer.php';
?>