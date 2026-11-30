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

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "There's no category to edit!";
    header('location: categories.php');
    exit;
}
$id = (int) $_GET['id'];

$product = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$product->execute([$id]);
$cat = $product->fetch();
if (!$cat) {
    $_SESSION['error'] = "This Category doesn't exist!";
    header('location: categories.php');
    exit;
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
    $duplicate = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND id <> ?');
    $duplicate->execute([$catname, $id]);
    if ($duplicate->fetchColumn()) $errors[] = 'A category with that name already exists.';
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
    } else {
        $stmt = $pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
        $stmt->execute([$catname, $catdesc, $id]);
        $_SESSION['success'] = "Category updated successfully.";
        header('location:categories.php');
        exit;
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <h1 class="h2 border-bottom border-2 pb-3 border-success">
        <i class="fa-solid fa-tags h3 text-success"></i> Editing Categories :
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
?>

<div class="card shadow mb-3">
    <h2 class="bg-success-subtle py-2 px-3">Edit Category "<?= htmlspecialchars($cat['id']) ?>" :</h2>

    <form method="post" class="p-3">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <div class="mb-3">
            <label class="mb-2" for="name">Category Name <span class="text-danger">*</span></label>
            <input value="<?= htmlspecialchars($_SESSION['old']['name'] ?? $cat['name']) ?>" type="text" class="form-control" name="name" id="name" placeholder="Enter Category Name">
        </div>
        <div class="mb-3">
            <label class="mb-2" for="description">Description <span class="text-danger">*</span></label>
            <input value="<?= htmlspecialchars($_SESSION['old']['description'] ?? $cat['description']) ?>" type="text" class="form-control" name="description" id="description" placeholder="Enter Category description">
        </div>
        <button type="submit" class="btn btn-outline-primary w-100">
            <i class="fa-classic fa-circle-plus"></i> Update Category
        </button>
    </form>
</div>

<?php unset($_SESSION['old']); include '../inc/footer.php'; ?>
