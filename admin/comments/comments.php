<?php
include '../../config/database.php';
$comment = 'comment';
include '../inc/header.php';
include '../inc/sidebar.php';

if (!isset($_SESSION['admin'])) {
    $_SESSION['error'] = 'Login First!';
    header('location:../../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['comment_id'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = 'Your session expired. Please try again.';
        header('Location: comments.php');
        exit;
    }

    $id = (int) $_POST['comment_id'];
    if ($_POST['action'] === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM comments WHERE id = ?');
        $stmt->execute([$id]);
        $_SESSION['success'] = 'Comment deleted successfully!';
    } elseif ($_POST['action'] === 'approve' || $_POST['action'] === 'reject') {
        $status = $_POST['action'] === 'approve' ? 'approved' : 'rejected';
        $stmt = $pdo->prepare('UPDATE comments SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        $_SESSION[$status === 'approved' ? 'success' : 'warning'] = 'Comment ' . $status . '!';
    }
    header('Location: comments.php');
    exit;
}

if (isset($_SESSION['success'])) {
    echo "<div class='alert shadow alert-success alert-dismissible fade show' role='alert'>
            {$_SESSION['success']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['success']);
}

if (isset($_SESSION['warning'])) {
    echo "<div class='alert shadow alert-warning alert-dismissible fade show' role='alert'>
            {$_SESSION['warning']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['warning']);
}

if (isset($_SESSION['error'])) {
    echo "<div class='alert shadow alert-danger alert-dismissible fade show' role='alert'>
            {$_SESSION['error']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['error']);
}
$comment = $pdo->query('SELECT * FROM comments');
?>

<style>
    .cards-shadow-primary:hover {
        box-shadow: 0px 0px 16px 1px rgba(154, 104, 32, .28);
        transition: all .3s ease;
    }

    .cards-shadow-secondary:hover {
        box-shadow: 0px 0px 16px 1px rgb(108, 117, 125);
        transition: all .3s ease;
    }

    .cards-shadow-warning:hover {
        box-shadow: 0px 0px 16px 1px rgba(212, 166, 74, .35);
        transition: all .25s;
    }

    .cards-shadow-success:hover {
        box-shadow: 0px 0px 16px 1px rgb(25, 135, 84);
        transition: all .25s;
    }

    .stat-gold {
        background: #e8d19b;
        color: #3a3020;
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <h1 class="h2 border-bottom border-2 pb-3 border-success">
        <i class="fa-solid fa-tags h3 text-success"></i> Comments Management :
    </h1>
</div>

<div class="card shadow mb-3">
    <h2 class="bg-success-subtle py-2 px-3">All Comments: <span class="badge bg-success text-white p-2"><?= htmlspecialchars($comment->rowCount()) ?></span></h2>
    <div class="table-responsive p-3">

        <table class="table  border shadow-sm table-hover align-middle text-center">

            <thead class="table-light">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Comment</th>
                    <th scope="col">Meal</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if ($comment->rowCount() == 0) {
                ?>
                    <tr>
                        <td colspan="6" class="text-danger fs-2">No Comments Found!</td>
                    </tr>

                    <?php
                } else {
                    while ($row = $comment->fetch()) {
                        $meal = $pdo->prepare('SELECT * FROM meals WHERE id = ?');
                        $meal->execute([$row['meal_id']]);
                        $mealname = $meal->fetch();
                    ?>
                        <tr>
                            <td scope="row"><?= htmlspecialchars($row['id']) ?></td>
                            <td class="text-truncate" title="<?= htmlspecialchars($row['name']) ?>" style="max-width: 100px;"><?= htmlspecialchars($row['name']) ?></td>
                            <td class="text-truncate" title="<?= htmlspecialchars($row['comment']) ?>" style="max-width: 150px;"><?= htmlspecialchars($row['comment']) ?></td>
                            <td><?= htmlspecialchars($mealname['title'] ?? 'Meal removed') ?></td>
                            <td>
                                <span class="text-capitalize badge py-3 px-2 bg-<?php if ($row['status'] == 'approved') {
                                                                                    echo 'success';
                                                                                } elseif ($row['status'] == 'pending') {
                                                                                    echo 'secondary';
                                                                                } else {
                                                                                    echo 'warning';
                                                                                } ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn  btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#commentModal<?= (int) $row['id'] ?>">
                                    View <i class="fa-solid fa-eye"></i>
                                </button>
                                <form method="post" class="d-inline-flex flex-wrap gap-1 justify-content-center">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="comment_id" value="<?= (int) $row['id'] ?>">
                                    <?php if ($row['status'] !== 'approved'): ?>
                                        <button name="action" value="approve" class="btn  btn-sm btn-outline-success">
                                            Approve <i class="fa-solid fa-check"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($row['status'] !== 'rejected'): ?>
                                        <button name="action" value="reject" class="btn  btn-sm btn-outline-warning">
                                            Reject <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button name="action" value="delete" class="btn  btn-sm btn-outline-danger" onclick="return confirm('Delete this comment?')">Delete <i class="fa-solid fa-trash-can"></i></button>
                                </form>
                                <!-- Comment Details Modal -->
                                <div class="modal fade" id="commentModal<?= (int) $row['id'] ?>" tabindex="-1" aria-labelledby="commentModalLabel<?= (int) $row['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content border-0 shadow">

                                            <!-- Header -->
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title fw-semibold" id="commentModalLabel<?= (int) $row['id'] ?>">
                                                    <i class="fa-regular fa-comment-dots"></i> User Comment Details
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>

                                            <!-- Body -->
                                            <div class="modal-body p-4">
                                                <div class="row g-3">

                                                    <!-- Username -->
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="d-flex align-items-center justify-content-center">
                                                                <i class="fa-regular fa-circle-user text-primary fs-3"></i>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted d-block">Username</small>
                                                                <span class="fw-semibold"><?= htmlspecialchars($row['name']) ?></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Email -->
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="d-flex align-items-center justify-content-center">
                                                                <i class="fa-regular fa-envelope text-primary fs-3"></i>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted d-block">Email Address</small>
                                                                <span class="fw-semibold"><?= htmlspecialchars($row['email']) ?></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Status -->
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="d-flex align-items-center justify-content-center">
                                                                <i class="fa-solid fa-circle-info text-primary fs-3"></i>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted d-block">Status</small>
                                                                <span class="text-capitalize badge p-2 bg-<?php if ($row['status'] == 'approved') {
                                                                                                                echo 'success';
                                                                                                            } elseif ($row['status'] == 'pending') {
                                                                                                                echo 'secondary';
                                                                                                            } else {
                                                                                                                echo 'warning';
                                                                                                            } ?>"><?= htmlspecialchars($row['status']) ?></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Created At -->
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="d-flex align-items-center justify-content-center">
                                                                <i class="fa-regular fa-calendar-days text-primary fs-3"></i>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted d-block">Created At</small>
                                                                <span class="fw-semibold"><?= date('d/M/Y  -  h:i:s A', strtotime($row['created_at'])) ?></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- On Meal -->
                                                    <div class="col-12">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="d-flex align-items-center justify-content-center">
                                                                <i class="fa-regular fa-file-lines text-primary fs-3"></i>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted d-block">On Meal</small>
                                                                <span class="fw-semibold"><?= htmlspecialchars($mealname['title'] ?? 'Meal removed') ?></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Comment -->
                                                    <div class="col-12 mt-3">
                                                        <small class="d-block mb-2 fs-5"><i class="fa-regular fa-comment-dots text-primary"></i> <span class="text-muted">Comment :</span></small>
                                                        <div class="card bg-light border-0 p-3">
                                                            <p class="mb-0 fs-6">"<?= htmlspecialchars($row['comment']) ?>".</p>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                <?php
                    }
                } ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-2">
    <!-- all comments -->
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="bg-success text-white rounded p-3 d-flex justify-content-between align-items-center cards-shadow-primary" style="min-height: 129px;">
            <div>
                <h3><?= htmlspecialchars($comment->rowCount()) ?></h3>
                <h5>Total Comments</h5>
            </div>
            <div>
                <i class="fa-regular fa-comment-dots fs-1"></i>
            </div>
        </div>
    </div>

    <!-- peding comments -->
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="bg-secondary text-white rounded p-3 d-flex justify-content-between align-items-center cards-shadow-secondary" style="min-height: 129px;">
            <div>
                <h3><?php $pending = $pdo->prepare("SELECT * FROM comments WHERE status = ?");
                    $pending->execute(['pending']);
                    echo $pending->rowCount(); ?></h3>
                <h5>Pending Comments</h5>
            </div>
            <div>
                <i class="fa-regular fa-clock fs-1"></i>
            </div>
        </div>
    </div>

    <!-- approved comments -->
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="bg-success text-white rounded p-3 d-flex justify-content-between align-items-center cards-shadow-success" style="min-height: 129px;">
            <div>
                <h3><?php $approved = $pdo->prepare("SELECT * FROM comments WHERE status = ?");
                    $approved->execute(['approved']);
                    echo $approved->rowCount(); ?></h3>
                <h5>Approved Comments</h5>
            </div>
            <div>
                <i class="fa-regular fa-circle-check fs-1"></i>
            </div>
        </div>
    </div>

    <!-- rejected comments -->
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="stat-gold rounded p-3 d-flex justify-content-between align-items-center cards-shadow-warning" style="min-height: 129px;">
            <div>
                <h3><?php $rejected = $pdo->prepare("SELECT * FROM comments WHERE status = ?");
                    $rejected->execute(['rejected']);
                    echo $rejected->rowCount(); ?></h3>
                <h5>Rejected Comments</h5>
            </div>
            <div>
                <i class="fa-regular fa-circle-xmark fs-1"></i>
            </div>
        </div>
    </div>
</div>


<?php include '../inc/footer.php'; ?>