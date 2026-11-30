<?php
include '../config/database.php';
$index = 'index';
include 'inc/header.php';
include 'inc/sidebar.php';

if (!isset($_SESSION['admin'])) {
    $_SESSION['error'] = 'Login First!';
    header('location:../auth/login.php');
    exit;
}
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <h1 class="h2 border-bottom border-success border-2 pb-3">
        <i class="fa-solid fa-gauge-high h3 text-success"></i> Dashboard Overview :
    </h1>
</div>

<?php
if (isset($_SESSION['success'])) {
    echo "<div class='alert shadow mb-3 fs-4 alert-success alert-dismissible fade show' role='alert'>
        {$_SESSION['success']}
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
    unset($_SESSION['success']);
}
?>

<div class="card mb-3 shadow">

    <?php
    $categories = $pdo->query('SELECT * FROM categories');
    ?>
    <h2 class="bg-success-subtle py-2 px-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <span>
            All Categories: <span class="badge bg-success text-white p-2"><?= htmlspecialchars($categories->rowCount()) ?></span>
        </span>
        <a href="categories/categories.php" class="btn btn-outline-success">
            <i class="fa-solid fa-arrow-right"></i> Edit Categories
        </a>
    </h2>

    <div class="table-responsive mb-1 p-3">

        <table class="table table-hover border shadow-sm align-middle text-center mb-0" data-show-more>

            <thead class="table-light">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Created at</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if ($categories->rowCount() == 0) {
                ?>
                    <tr>
                        <td colspan="4" class="text-danger fs-2">No Categories Found!</td>
                    </tr>
                    <?php
                } else {
                    while ($category = $categories->fetch()) {
                    ?>
                        <tr>
                            <td scope="row"><?= htmlspecialchars($category['id']) ?></td>
                            <td><?= htmlspecialchars($category['name']) ?></td>
                            <td><?= htmlspecialchars($category['description']) ?></td>
                            <td><?= date('d/M/Y  -  h:i:s A', strtotime($category['created_at'])) ?></td>
                        </tr>
                <?php
                    }
                } ?>
            </tbody>
        </table>
    </div>
    <div class="text-center mb-3">
        <button class="btn btn-outline-success" data-show-more-btn>
            Show More <i class="fa-solid fa-arrow-turn-down"></i>
        </button>
    </div>
</div>

<div class="card shadow mb-3">
    <?php
    $meals = $pdo->query('SELECT * FROM meals');
    ?>
    <h2 class="bg-success-subtle py-2 px-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <span>
            All Meals: <span class="badge bg-success text-white p-2"><?= htmlspecialchars($meals->rowCount()) ?></span>
        </span>
        <a href="meals/meals.php" class="btn btn-outline-success"><i class="fa-solid fa-arrow-right"></i> Edit Meals</a>
    </h2>

    <div class="table-responsive mb-1 p-3">

        <table class="table  border shadow-sm table-hover align-middle text-center mb-0" data-show-more>

            <thead class="table-light">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Image</th>
                    <th scope="col">Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Status</th>
                    <th scope="col">Views</th>
                    <th scope="col">Created at</th>
                    <th scope="col">Last Update</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if ($meals->rowCount() == 0) {
                ?>
                    <tr>
                        <td colspan="8" class="text-danger fs-2">No Meals Found!</td>
                    </tr>

                    <?php
                } else {
                    while ($meal = $meals->fetch()) {
                        $categories = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
                        $categories->execute([$meal['category_id']]);
                        $catname = $categories->fetch();
                    ?>
                        <tr>
                            <td scope="row"><?= htmlspecialchars($meal['id']) ?></td>
                            <td><img src="../uploads/<?= htmlspecialchars($meal['image']) ?>" width="100" height="60" class="rounded object-fit-cover" alt="<?= htmlspecialchars($meal['title']) ?>"></td>
                            <td><?= htmlspecialchars($meal['title']) ?></td>
                            <td><?= htmlspecialchars($catname['name'] ?? 'Uncategorized') ?></td>
                            <td><span class="text-capitalize badge py-3 px-2 bg-<?php if ($meal['status'] == 'published') {
                                                                                    echo 'success';
                                                                                } else {
                                                                                    echo 'secondary';
                                                                                } ?>"><?= htmlspecialchars($meal['status']) ?></span></td>
                            <td><?= htmlspecialchars($meal['views']) ?></td>
                            <td><?= date('d/M/Y  -  h:i:s A', strtotime($meal['created_at'])) ?></td>
                            <td><?= date('d/M/Y  -  h:i:s A', strtotime($meal['updated_at'])) ?></td>
                        </tr>
                <?php
                    }
                } ?>
            </tbody>
        </table>
    </div>
    <div class="text-center mb-3">
        <button class="btn btn-outline-success" data-show-more-btn>
            Show More <i class="fa-solid fa-arrow-turn-down"></i>
        </button>
    </div>
</div>
<script>
    document.querySelectorAll('[data-show-more]').forEach(table => {
        const rows = [...table.querySelectorAll('tbody tr')];
        const btn = table.closest('.card').querySelector('[data-show-more-btn]');
        const step = 3;
        let shown = step;

        rows.forEach((row, i) => {
            if (i >= step) row.classList.add('d-none');
        });

        if (rows.length == 0) btn.classList.add('d-none');
        if (rows.length <= step) btn.classList.add('d-none');

        btn.addEventListener('click', () => {
            const next = Math.min(shown + step, rows.length);

            for (let i = shown; i < next; i++) {
                rows[i].classList.remove('d-none');
            }

            shown = next;

            if (shown >= rows.length) btn.classList.add('d-none');
        });
    });
</script>
<?php include 'inc/footer.php'; ?>