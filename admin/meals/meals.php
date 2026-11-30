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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = 'Your session expired. Please try again.';
        header('Location: meals.php');
        exit;
    }
    $id = (int) $_POST['delete_id'];
    $image = $pdo->prepare('SELECT * FROM meals WHERE id = ?');
    $image->execute([$id]);
    $e = $image->fetch();

    if (!empty($e['image'])) {
        $imagePath = '../../uploads/' . basename($e['image']);
        if (is_file($imagePath)) unlink($imagePath);
    }

    $stmt = $pdo->prepare('DELETE FROM meals WHERE id = ?');
    $stmt->execute([$id]);
    $_SESSION['success'] = "Meal deleted successfully!";
    header('Location: meals.php');
    exit;
}

if (isset($_SESSION['success'])) {
    echo "<div class='alert shadow alert-success alert-dismissible fade show' role='alert'>
            {$_SESSION['success']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo "<div class='alert shadow alert-danger alert-dismissible fade show' role='alert'>
            {$_SESSION['error']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['error']);
}
$meal = $pdo->query('SELECT * FROM meals');
?>
<div class="d-flex justify-content-between flex-wrap align-items-center mb-3">
    <h1 class="h2 border-bottom border-2 border-success pb-3">
        <i class="fa-regular fa-file-lines h3 text-success"></i> Meals Management :
    </h1>
    <div>
        <a href="addmeal.php" class="btn btn-outline-success rounded-pill">
            <i class="fa-classic fa-circle-plus"></i> Add Meals
        </a>
    </div>
</div>

<div class="card shadow mb-3">
    <h2 class="bg-success-subtle py-2 px-3">All Meals: <span class="badge bg-success text-white p-2"><?= htmlspecialchars($meal->rowCount()) ?></span></h2>

    <div class="table-responsive p-3">

        <table class="table border shadow-sm table-hover align-middle text-center">

            <thead class="table-light">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Status</th>
                    <th scope="col">Views</th>
                    <th scope="col">Created at</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if ($meal->rowCount() == 0) {
                ?>
                    <tr>
                        <td colspan="7" class="text-danger fs-2">No Meals Found!</td>
                    </tr>

                    <?php
                } else {
                    while ($row = $meal->fetch()) {
                        $categories = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
                        $categories->execute([$row['category_id']]);
                        $catname = $categories->fetch();
                    ?>
                        <tr>
                            <td scope="row"><?= htmlspecialchars($row['id']) ?></td>
                            <td class="text-truncate" title="<?= htmlspecialchars($row['title']) ?>" style="max-width: 100px;"><?= htmlspecialchars($row['title']) ?></td>
                            <td class="text-truncate" title="<?= htmlspecialchars($catname['name'] ?? 'Uncategorized') ?>" style="max-width: 100px;"><?= htmlspecialchars($catname['name'] ?? 'Uncategorized') ?></td>
                            <td><span class="text-capitalize badge py-3 px-2 bg-<?php if ($row['status'] == 'published') {
                                                                                    echo 'success';
                                                                                } else {
                                                                                    echo 'secondary';
                                                                                } ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                            <td><?= htmlspecialchars($row['views']) ?></td>
                            <td><?= date('d/M/Y  -  h:i:s A', strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="viewmeal.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn mb-1 btn-outline-info">View <i class="fa-solid fa-eye"></i></a>
                                <a href="editmeal.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-outline-secondary mb-1">Edit <i class="fa-solid fa-pen-to-square"></i></a>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this meal?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="delete_id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger mb-1">Delete <i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                <?php
                    }
                } ?>
            </tbody>
        </table>
    </div>
</div>


<?php include '../inc/footer.php'; ?>



