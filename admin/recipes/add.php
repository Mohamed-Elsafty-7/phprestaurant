<?php
require_once __DIR__ . '/../../config/database.php';
$adminBase = '../';
require_admin($adminBase . '../auth/login.php');
$activeAdminPage = 'recipes';
$adminTitle = 'Add recipe';
$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$old = $_SESSION['recipe_old'] ?? [];
unset($_SESSION['recipe_old']);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        $errors[] = 'Your session expired. Please refresh and try again.';
    } else {
        $title = trim((string) ($_POST['title'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));
        $ingredients = trim((string) ($_POST['ingredients'] ?? ''));
        $instructions = trim((string) ($_POST['instructions'] ?? ''));
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $prepTime = filter_var($_POST['prep_time'] ?? 0, FILTER_VALIDATE_INT);
        $cookTime = filter_var($_POST['cook_time'] ?? 0, FILTER_VALIDATE_INT);
        $servings = filter_var($_POST['servings'] ?? 1, FILTER_VALIDATE_INT);
        $difficulty = (string) ($_POST['difficulty'] ?? 'easy');
        $status = (string) ($_POST['status'] ?? 'draft');

        if ($title === '' || mb_strlen($title) > 150) $errors[] = 'Enter a recipe title (up to 150 characters).';
        if ($content === '') $errors[] = 'Enter a short recipe description.';
        if ($ingredients === '') $errors[] = 'Add the recipe ingredients, one per line.';
        if ($instructions === '') $errors[] = 'Add the cooking instructions, one step per line.';
        if (!$categoryId) $errors[] = 'Choose a category.';
        if (!in_array($difficulty, ['easy', 'medium', 'hard'], true)) $errors[] = 'Choose a valid difficulty level.';
        if (!in_array($status, ['draft', 'published'], true)) $errors[] = 'Choose a valid publication status.';
        if ($prepTime === false || $prepTime < 0 || $prepTime > 1440) $errors[] = 'Preparation time must be between 0 and 1440 minutes.';
        if ($cookTime === false || $cookTime < 0 || $cookTime > 1440) $errors[] = 'Cooking time must be between 0 and 1440 minutes.';
        if ($servings === false || $servings < 1 || $servings > 100) $errors[] = 'Servings must be between 1 and 100.';
        if ($categoryId) {
            $categoryCheck = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
            $categoryCheck->execute([$categoryId]);
            if (!(int) $categoryCheck->fetchColumn()) $errors[] = 'The selected category no longer exists.';
        }

        $newImage = null;
        if (!$errors) {
            try {
                $newImage = upload_recipe_image($_FILES['image'] ?? [], __DIR__ . '/../../uploads');
                $insert = $pdo->prepare('INSERT INTO posts (title,content,ingredients,instructions,image,category_id,prep_time,cook_time,servings,difficulty,status) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
                $insert->execute([$title,$content,$ingredients,$instructions,$newImage,$categoryId,$prepTime,$cookTime,$servings,$difficulty,$status]);
                set_flash('success', 'Recipe added successfully.');
                header('Location: index.php');
                exit;
            } catch (RuntimeException $exception) {
                $errors[] = $exception->getMessage();
                remove_recipe_image($newImage, __DIR__ . '/../../uploads');
            } catch (PDOException $exception) {
                error_log('Recipe insert failed: ' . $exception->getMessage());
                $errors[] = 'The recipe could not be saved. Check the database and try again.';
                remove_recipe_image($newImage, __DIR__ . '/../../uploads');
            }
        }
        $old = $_POST;
    }
}
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="text-uppercase small fw-bold text-secondary mb-1" style="letter-spacing:.12em">Grow your recipe collection</div><h1 class="admin-heading h2 mb-1">Add a new recipe</h1><p class="text-secondary mb-0">Add a photo, ingredients, and clear cooking instructions.</p></div><a href="index.php" class="btn btn-outline-secondary rounded-pill">Back to recipes</a></div>
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="admin-card p-3 p-lg-4">
    <?= csrf_input() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="mb-3"><label class="form-label fw-semibold" for="title">Recipe title</label><input class="form-control" id="title" name="title" maxlength="150" required value="<?= e($old['title'] ?? '') ?>" placeholder="e.g. Creamy tomato pasta"></div>
            <div class="mb-3"><label class="form-label fw-semibold" for="content">Short description</label><textarea class="form-control" id="content" name="content" rows="3" required placeholder="A few sentences about the dish..."><?= e($old['content'] ?? '') ?></textarea></div>
        </div>
        <div class="col-lg-4">
            <label class="form-label fw-semibold" for="image">Recipe photo <span class="text-secondary fw-normal">(optional)</span></label><input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG, or WEBP. Maximum size: 5 MB.</div>
            <img id="imagePreview" class="img-fluid rounded-4 mt-3 d-none" alt="Recipe image preview" style="max-height:190px;object-fit:cover">
        </div>
        <div class="col-md-6"><label class="form-label fw-semibold" for="ingredients">Ingredients</label><textarea class="form-control" id="ingredients" name="ingredients" rows="8" required placeholder="2 cups flour&#10;1 cup milk&#10;2 eggs"><?= e($old['ingredients'] ?? '') ?></textarea><div class="form-text">Write one ingredient per line.</div></div>
        <div class="col-md-6"><label class="form-label fw-semibold" for="instructions">Cooking instructions</label><textarea class="form-control" id="instructions" name="instructions" rows="8" required placeholder="Preheat the oven...&#10;Mix the ingredients...&#10;Bake until golden..."><?= e($old['instructions'] ?? '') ?></textarea><div class="form-text">Write one step per line.</div></div>
        <div class="col-md-4"><label class="form-label fw-semibold" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id" required><option value="">Choose a category</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) ($old['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select><?php if (!$categories): ?><div class="form-text text-danger">Add a category first.</div><?php endif; ?></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="prep_time">Prep (min)</label><input class="form-control" type="number" min="0" max="1440" id="prep_time" name="prep_time" value="<?= e($old['prep_time'] ?? '10') ?>" required></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="cook_time">Cook (min)</label><input class="form-control" type="number" min="0" max="1440" id="cook_time" name="cook_time" value="<?= e($old['cook_time'] ?? '20') ?>" required></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="servings">Servings</label><input class="form-control" type="number" min="1" max="100" id="servings" name="servings" value="<?= e($old['servings'] ?? '4') ?>" required></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="difficulty">Difficulty</label><select class="form-select" id="difficulty" name="difficulty"><option value="easy" <?= ($old['difficulty'] ?? 'easy') === 'easy' ? 'selected' : '' ?>>Easy</option><option value="medium" <?= ($old['difficulty'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option><option value="hard" <?= ($old['difficulty'] ?? '') === 'hard' ? 'selected' : '' ?>>Hard</option></select></div>
        <div class="col-md-4"><label class="form-label fw-semibold" for="status">Publication status</label><select class="form-select" id="status" name="status"><option value="draft" <?= ($old['status'] ?? 'published') === 'draft' ? 'selected' : '' ?>>Save as draft</option><option value="published" <?= ($old['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Publish recipe</option></select></div>
        <div class="col-12 d-flex flex-wrap gap-2 justify-content-end pt-2"><a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a><button type="submit" class="btn btn-admin px-4" <?= !$categories ? 'disabled' : '' ?>><i class="fa-solid fa-floppy-disk me-1"></i>Save recipe</button></div>
    </div>
</form>
<script>
document.getElementById('image').addEventListener('change', function () {
    const preview = document.getElementById('imagePreview');
    const file = this.files && this.files[0];
    if (!file) { preview.classList.add('d-none'); preview.removeAttribute('src'); return; }
    if (!file.type.startsWith('image/')) { alert('Please select an image file.'); this.value = ''; preview.classList.add('d-none'); return; }
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
});
</script>
<?php include __DIR__ . '/../inc/footer.php'; ?>
