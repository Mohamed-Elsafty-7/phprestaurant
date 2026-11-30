<?php
require_once __DIR__ . '/../../config/database.php';
$adminBase = '../';
require_admin($adminBase . '../auth/login.php');
$activeAdminPage = 'recipes';
$adminTitle = 'Edit recipe';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('warning', 'Choose a recipe to edit.'); header('Location: index.php'); exit; }

$find = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
$find->execute([$id]);
$recipe = $find->fetch();
if (!$recipe) { set_flash('danger', 'That recipe could not be found.'); header('Location: index.php'); exit; }
$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$form = $recipe;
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
        if ($ingredients === '') $errors[] = 'Add ingredients, one per line.';
        if ($instructions === '') $errors[] = 'Add cooking instructions, one step per line.';
        if (!$categoryId) $errors[] = 'Choose a category.';
        if (!in_array($difficulty, ['easy','medium','hard'], true)) $errors[] = 'Choose a valid difficulty level.';
        if (!in_array($status, ['draft','published'], true)) $errors[] = 'Choose a valid publication status.';
        if ($prepTime === false || $prepTime < 0 || $prepTime > 1440) $errors[] = 'Preparation time must be between 0 and 1440 minutes.';
        if ($cookTime === false || $cookTime < 0 || $cookTime > 1440) $errors[] = 'Cooking time must be between 0 and 1440 minutes.';
        if ($servings === false || $servings < 1 || $servings > 100) $errors[] = 'Servings must be between 1 and 100.';
        if ($categoryId) {
            $categoryCheck = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
            $categoryCheck->execute([$categoryId]);
            if (!(int) $categoryCheck->fetchColumn()) $errors[] = 'The selected category no longer exists.';
        }

        $form = array_merge($recipe, $_POST);
        if (!$errors) {
            $newImage = null;
            try {
                $newImage = upload_recipe_image($_FILES['image'] ?? [], __DIR__ . '/../../uploads');
                $imageName = $newImage ?: $recipe['image'];
                $update = $pdo->prepare('UPDATE posts SET title=?,content=?,ingredients=?,instructions=?,image=?,category_id=?,prep_time=?,cook_time=?,servings=?,difficulty=?,status=? WHERE id=?');
                $update->execute([$title,$content,$ingredients,$instructions,$imageName,$categoryId,$prepTime,$cookTime,$servings,$difficulty,$status,$id]);
                if ($newImage) remove_recipe_image($recipe['image'], __DIR__ . '/../../uploads');
                set_flash('success', 'Recipe updated successfully.');
                header('Location: index.php');
                exit;
            } catch (RuntimeException $exception) {
                $errors[] = $exception->getMessage();
                remove_recipe_image($newImage, __DIR__ . '/../../uploads');
            } catch (PDOException $exception) {
                error_log('Recipe update failed: ' . $exception->getMessage());
                $errors[] = 'The recipe could not be updated. Check the database and try again.';
                remove_recipe_image($newImage, __DIR__ . '/../../uploads');
            }
        }
    }
}
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="text-uppercase small fw-bold text-secondary mb-1" style="letter-spacing:.12em">Recipe editor</div><h1 class="admin-heading h2 mb-1">Edit recipe</h1><p class="text-secondary mb-0">Update the recipe details or replace its photo.</p></div><a href="index.php" class="btn btn-outline-secondary rounded-pill">Back to recipes</a></div>
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="admin-card p-3 p-lg-4">
    <?= csrf_input() ?>
    <div class="row g-3">
        <div class="col-lg-8"><div class="mb-3"><label class="form-label fw-semibold" for="title">Recipe title</label><input class="form-control" id="title" name="title" maxlength="150" required value="<?= e($form['title']) ?>"></div><div class="mb-3"><label class="form-label fw-semibold" for="content">Short description</label><textarea class="form-control" id="content" name="content" rows="3" required><?= e($form['content']) ?></textarea></div></div>
        <div class="col-lg-4"><label class="form-label fw-semibold" for="image">Replace photo <span class="text-secondary fw-normal">(optional)</span></label><?php if (!empty($recipe['image'])): ?><img src="../../uploads/<?= e($recipe['image']) ?>" class="img-fluid rounded-4 d-block mb-2" alt="Current recipe photo" style="width:100%;max-height:180px;object-fit:cover"><?php endif; ?><input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"><div class="form-text">JPG, PNG, or WEBP. Maximum 5 MB.</div></div>
        <div class="col-md-6"><label class="form-label fw-semibold" for="ingredients">Ingredients</label><textarea class="form-control" id="ingredients" name="ingredients" rows="8" required><?= e($form['ingredients']) ?></textarea><div class="form-text">One ingredient per line.</div></div>
        <div class="col-md-6"><label class="form-label fw-semibold" for="instructions">Cooking instructions</label><textarea class="form-control" id="instructions" name="instructions" rows="8" required><?= e($form['instructions']) ?></textarea><div class="form-text">One step per line.</div></div>
        <div class="col-md-4"><label class="form-label fw-semibold" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id" required><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) $form['category_id'] === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="prep_time">Prep (min)</label><input class="form-control" type="number" min="0" max="1440" id="prep_time" name="prep_time" value="<?= e($form['prep_time']) ?>" required></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="cook_time">Cook (min)</label><input class="form-control" type="number" min="0" max="1440" id="cook_time" name="cook_time" value="<?= e($form['cook_time']) ?>" required></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="servings">Servings</label><input class="form-control" type="number" min="1" max="100" id="servings" name="servings" value="<?= e($form['servings']) ?>" required></div>
        <div class="col-md-2"><label class="form-label fw-semibold" for="difficulty">Difficulty</label><select class="form-select" id="difficulty" name="difficulty"><option value="easy" <?= $form['difficulty'] === 'easy' ? 'selected' : '' ?>>Easy</option><option value="medium" <?= $form['difficulty'] === 'medium' ? 'selected' : '' ?>>Medium</option><option value="hard" <?= $form['difficulty'] === 'hard' ? 'selected' : '' ?>>Hard</option></select></div>
        <div class="col-md-4"><label class="form-label fw-semibold" for="status">Publication status</label><select class="form-select" id="status" name="status"><option value="draft" <?= $form['status'] === 'draft' ? 'selected' : '' ?>>Save as draft</option><option value="published" <?= $form['status'] === 'published' ? 'selected' : '' ?>>Published</option></select></div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2"><a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a><button type="submit" class="btn btn-admin px-4"><i class="fa-solid fa-floppy-disk me-1"></i>Save changes</button></div>
    </div>
</form>
<?php include __DIR__ . '/../inc/footer.php'; ?>
