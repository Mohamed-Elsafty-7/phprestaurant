<?php
include '../../config/database.php';
$category = 'category';
include '../inc/header.php';
include '../inc/sidebar.php';

if (!isset($_SESSION['admin'])) {
    $_SESSION['error'] = 'Login First!';
    header('location:../../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    $_SESSION['errors'] = ['Your session expired. Please try again.'];
    header('Location: categories.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $_SESSION['success'] = "Category deleted successfully!";
    header('Location: categories.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $catname = trim($_POST['name']);
    $catdesc = trim($_POST['description']);
    $errors = [];
    if (empty($catname)) {
        $errors[] = "Empty Category Name!";
    }
    if (empty($catdesc)) {
        $errors[] = "Empty Category Description!";
    }
    $duplicate = $pdo->prepare('SELECT id FROM categories WHERE name = ?');
    $duplicate->execute([$catname]);
    if ($duplicate->fetchColumn()) $errors[] = 'A category with that name already exists.';
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
    } else {
        $stmt = $pdo->prepare('INSERT INTO categories (name,description) VALUES (?,?)');
        $stmt->execute([$catname, $catdesc]);
        $_SESSION['success'] = "Category added successfully.";
        header('location:categories.php');
        exit();
    }
}
$product = $pdo->query('SELECT * FROM categories');
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <h1 class="h2 border-bottom border-2 border-success pb-3">
        <i class="fa-solid fa-tags h3 text-success"></i> Categories Management :
    </h1>
</div>

<?php
if (isset($_SESSION['errors'])) {
    echo "<div class='alert shadow alert-danger alert-dismissible fade show' role='alert'>
            <ul class='mb-0'>";
    foreach ($_SESSION['errors'] as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul></div>";
    unset($_SESSION['errors']);
}

if (isset($_SESSION['success'])) {
    echo "<div class='alert mb-3 shadow alert-success alert-dismissible fade show' role='alert'>
        {$_SESSION['success']}
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['success']);
}
?>

<div class="card shadow mb-3">
    <h2 class="bg-success-subtle py-2 px-3">Add New Category</h2>

    <form method="post" class="row p-3 g-2">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <div class="mb-3 mb-md-0 col-md-4">
            <label class="mb-2" for="name">Category Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" value="<?= htmlspecialchars($_SESSION['old']['name'] ?? '') ?>" placeholder="Enter Category Name">
        </div>
        <div class="mb-3 mb-md-0 col-md-6">
            <label class="mb-2" for="description">Description <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="description" id="description" value="<?= htmlspecialchars($_SESSION['old']['description'] ?? '') ?>" placeholder="Enter Category description">
        </div>
        <div class="col-md-2 d-flex flex-column justify-content-end">
            <button type="submit" class="btn btn-outline-primary" style="height: 38px;">
                <i class="fa-classic fa-circle-plus"></i> add
            </button>
        </div>
    </form>

</div>

<div class="card mb-3 shadow">
    <h2 class="bg-success-subtle py-2 px-3">All Categories: <span class="badge bg-success text-white p-2"><?= htmlspecialchars($product->rowCount()) ?></span></h2>

    <div class="table-responsive p-3">

        <table class="table  border shadow-sm table-hover align-middle text-center">

            <thead class="table-light">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Created at</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if ($product->rowCount() == 0) {
                ?>
                    <tr>
                    <td colspan="5" class="text-danger fs-2">No Categories Found!</td>
                    </tr>

                    <?php
                } else {
                    while ($row = $product->fetch()) {
                    ?>
                        <tr>
                            <td scope="row"><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= date('d/M/Y  -  h:i:s A', strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="editcategories.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-outline-success">Edit <i class="fa-solid fa-pen-to-square"></i></a>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this category? Meals in it will become uncategorized.')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="delete_id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger">Delete <i class="fa-solid fa-trash"></i></button>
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

<?php unset($_SESSION['old']); include '../inc/footer.php'; ?>
