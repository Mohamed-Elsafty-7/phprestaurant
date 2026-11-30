<?php
require_once __DIR__ . '/../../config/database.php';
$adminBase = '../';
require_admin($adminBase . '../auth/login.php');
$activeAdminPage = 'categories';
$adminTitle = 'Manage categories';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        set_flash('danger', 'Your session expired. Please try again.');
        header('Location: categories.php');
        exit;
    }

    if (isset($_POST['delete_id'])) {
        $id = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT);
        if ($id) {
            $usage = $pdo->prepare('SELECT COUNT(*) FROM posts WHERE category_id = ?');
            $usage->execute([$id]);
            if ((int) $usage->fetchColumn() > 0) {
                set_flash('warning', 'This category still contains recipes. Move or delete those recipes before deleting the category.');
            } else {
                $delete = $pdo->prepare('DELETE FROM categories WHERE id = ?');
                $delete->execute([$id]);
                set_flash($delete->rowCount() ? 'success' : 'warning', $delete->rowCount() ? 'Category deleted.' : 'Category was not found.');
            }
        }
        header('Location: categories.php');
        exit;
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $errors = [];
    if ($name === '' || mb_strlen($name) > 80) $errors[] = 'Enter a category name (up to 80 characters).';
    if ($description === '' || mb_strlen($description) > 500) $errors[] = 'Enter a short description (up to 500 characters).';
    if (!$errors) {
        $duplicate = $pdo->prepare('SELECT id FROM categories WHERE name = ?');
        $duplicate->execute([$name]);
        if ($duplicate->fetchColumn()) $errors[] = 'A category with this name already exists.';
    }
    if ($errors) {
        set_flash('danger', implode(' ', $errors));
        $_SESSION['category_old'] = ['name' => $name, 'description' => $description];
    } else {
        $insert = $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
        $insert->execute([$name, $description]);
        set_flash('success', 'Category added successfully.');
    }
    header('Location: categories.php');
    exit;
}

$old = $_SESSION['category_old'] ?? ['name' => '', 'description' => ''];
unset($_SESSION['category_old']);
$categories = $pdo->query('SELECT c.id,c.name,c.description,c.created_at,COUNT(p.id) AS recipe_count FROM categories c LEFT JOIN posts p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name')->fetchAll();
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="text-uppercase small fw-bold text-secondary mb-1" style="letter-spacing:.12em">Organize your collection</div><h1 class="admin-heading h2 mb-1">Recipe categories</h1><p class="text-secondary mb-0">Add and manage the categories visitors use to explore recipes.</p></div></div>
<div class="row g-4">
    <div class="col-xl-4">
        <section class="admin-card p-3 p-lg-4">
            <div class="stat-icon mb-3"><i class="fa-solid fa-folder-plus"></i></div>
            <h2 class="h5 fw-bold" style="color:#2e4935">Add a category</h2>
            <p class="text-secondary small">Choose a clear name and a short description.</p>
            <form method="post">
                <?= csrf_input() ?>
                <div class="mb-3"><label class="form-label fw-semibold" for="name">Category name</label><input class="form-control" id="name" name="name" maxlength="80" value="<?= e($old['name']) ?>" placeholder="e.g. Breakfast" required></div>
                <div class="mb-3"><label class="form-label fw-semibold" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4" maxlength="500" placeholder="What kind of recipes belong here?" required><?= e($old['description']) ?></textarea></div>
                <button class="btn btn-admin w-100" type="submit"><i class="fa-solid fa-plus me-1"></i>Add category</button>
            </form>
        </section>
    </div>
    <div class="col-xl-8">
        <section class="admin-card overflow-hidden">
            <div class="p-3 p-lg-4 border-bottom d-flex justify-content-between align-items-center"><div><h2 class="h5 fw-bold mb-1" style="color:#2e4935">All categories</h2><p class="small text-secondary mb-0"><?= count($categories) ?> categories in your database</p></div><span class="badge rounded-pill text-bg-success px-3 py-2"><?= count($categories) ?></span></div>
            <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-3">Category</th><th>Recipes</th><th>Created</th><th class="text-end pe-3">Actions</th></tr></thead><tbody>
                <?php if (!$categories): ?><tr><td colspan="4" class="text-center py-5 text-secondary">No categories yet. Add your first one.</td></tr><?php else: foreach ($categories as $category): ?>
                    <tr><td class="ps-3"><div class="fw-bold"><?= e($category['name']) ?></div><div class="small text-secondary"><?= e($category['description']) ?></div></td><td><span class="badge text-bg-light"><?= (int) $category['recipe_count'] ?></span></td><td class="small text-secondary"><?= e(date('M j, Y', strtotime($category['created_at']))) ?></td><td class="text-end pe-3"><a class="btn btn-sm btn-outline-secondary rounded-pill" href="editcategories.php?id=<?= (int) $category['id'] ?>" aria-label="Edit <?= e($category['name']) ?>"><i class="fa-solid fa-pen"></i></a> <form method="post" class="d-inline" onsubmit="return confirm('Delete this category? Categories with recipes cannot be deleted.');"><?= csrf_input() ?><input type="hidden" name="delete_id" value="<?= (int) $category['id'] ?>"><button class="btn btn-sm btn-outline-danger rounded-pill" type="submit" aria-label="Delete <?= e($category['name']) ?>"><i class="fa-solid fa-trash"></i></button></form></td></tr>
                <?php endforeach; endif; ?>
            </tbody></table></div>
        </section>
    </div>
</div>
<?php include __DIR__ . '/../inc/footer.php'; ?>
