<?php
require_once __DIR__ . '/../../config/database.php';
$adminBase = '../';
require_admin($adminBase . '../auth/login.php');
$activeAdminPage = 'categories';
$adminTitle = 'Edit category';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('warning', 'Choose a category to edit.'); header('Location: categories.php'); exit; }

$find = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$find->execute([$id]);
$category = $find->fetch();
if (!$category) { set_flash('danger', 'That category could not be found.'); header('Location: categories.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        $errors[] = 'Your session expired. Please refresh and try again.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if ($name === '' || mb_strlen($name) > 80) $errors[] = 'Enter a category name (up to 80 characters).';
        if ($description === '' || mb_strlen($description) > 500) $errors[] = 'Enter a description (up to 500 characters).';
        if (!$errors) {
            $duplicate = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND id <> ?');
            $duplicate->execute([$name, $id]);
            if ($duplicate->fetchColumn()) $errors[] = 'Another category already uses this name.';
        }
        if (!$errors) {
            $update = $pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
            $update->execute([$name, $description, $id]);
            set_flash('success', 'Category updated successfully.');
            header('Location: categories.php');
            exit;
        }
        $category['name'] = $name;
        $category['description'] = $description;
    }
}
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="text-uppercase small fw-bold text-secondary mb-1" style="letter-spacing:.12em">Category settings</div><h1 class="admin-heading h2 mb-1">Edit category</h1><p class="text-secondary mb-0">Update the name or description shown around your recipe collection.</p></div><a href="categories.php" class="btn btn-outline-secondary rounded-pill">Back to categories</a></div>
<section class="admin-card p-3 p-lg-4" style="max-width:760px">
    <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post"><?= csrf_input() ?>
        <div class="mb-3"><label class="form-label fw-semibold" for="name">Category name</label><input class="form-control" id="name" name="name" maxlength="80" required value="<?= e($category['name']) ?>"></div>
        <div class="mb-4"><label class="form-label fw-semibold" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="5" maxlength="500" required><?= e($category['description']) ?></textarea></div>
        <button class="btn btn-admin px-4" type="submit"><i class="fa-solid fa-floppy-disk me-1"></i>Save changes</button>
    </form>
</section>
<?php include __DIR__ . '/../inc/footer.php'; ?>
