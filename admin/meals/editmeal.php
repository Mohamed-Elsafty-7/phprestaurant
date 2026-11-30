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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    $_SESSION['errors'] = ['Your session expired. Please try again.'];
    header('Location: meals.php');
    exit;
}

if (!isset($_GET['id'])) {
    $_SESSION['error'] = 'Please, Select a meal to edit!';
    header('location:meals.php');
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare('SELECT * FROM meals WHERE id = ?');
$stmt->execute([$id]);
$meal = $stmt->fetch();

if (!$meal) {
    $_SESSION['error'] = "This Meal doesn't exist!";
    header('location: meals.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = $_POST['categories'];
    $status = $_POST['status'];

    $errors = [];

    if (empty($title)) {
        $errors[] = "Please, Enter Meal Title!";
    }
    if (empty($content)) {
        $errors[] = "Please, Enter Meal Content!";
    }

    $has_new_image = !empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0;

    if ($has_new_image) {
        $img = $_FILES['image']['name'];
        $imgdir = '../../uploads/' . basename($img);
        $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            $errors[] = "Only images are allowed (jpg, png, gif, webp)!";
        } elseif (file_exists($imgdir) && $img !== $meal['image']) {
            $errors[] = "File Already exists!";
        } elseif ($_FILES['image']['error'] > 0) {
            $errors[] = "Error uploading image, Try again!";
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
    } else {
        if ($has_new_image) {
            if (!empty($meal['image'])) {
                $oldimgdir = '../../uploads/' . basename($meal['image']);
                if (file_exists($oldimgdir)) {
                    unlink($oldimgdir);
                }
            }
            $stmt = $pdo->prepare('UPDATE meals SET title = ?, content = ?, status = ?, image = ?, category_id = ? WHERE id = ?');
            $stmt->execute([$title, $content, $status, $img, $category, $id]);
            move_uploaded_file($_FILES['image']['tmp_name'], $imgdir);
        } else {
            $stmt = $pdo->prepare('UPDATE meals SET title = ?, content = ?, status = ?, category_id = ? WHERE id = ?');
            $stmt->execute([$title, $content, $status, $category, $id]);
        }
        $_SESSION['success'] = "Meal updated successfully!";
        header('location:meals.php');
        exit;
    }
}
?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <div class="d-flex justify-content-between w-100">
        <h1 class="h2 border-bottom border-2 pb-3">
            <i class="fa-regular fa-file-lines h3"></i> Editing Meals :
        </h1>
        <div>
            <a href="meals.php" class="btn btn-outline-secondary rounded-pill">
                <i class="fa-classic fa-arrow-left"></i> Back to Meals
            </a>
        </div>
    </div>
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
    <h2 class="bg-secondary-subtle py-2 px-3">
        <i class="fa-classic fa-circle-plus"></i> Edit Meal "<?= htmlspecialchars($meal['id']) ?>" :
    </h2>

    <form method="post" enctype="multipart/form-data" class="p-3">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <div class="d-flex justify-content-center">
            <img id="currentImage" src="../../uploads/<?= htmlspecialchars($meal['image']) ?>" class="mb-3 rounded object-fit-cover" width="400" height="250" alt="<?= htmlspecialchars($meal['title']) ?>">
        </div>
        <div class="d-flex justify-content-center">
            <img id="imagePreview" class="mb-3 rounded object-fit-cover" width="400" height="250" style="display: none;">
        </div>
        <div class="mb-3">
            <label for="imageInput" class="form-label">Meal Image</label>
            <input type="file" accept=".jpg,.jpeg,.png,.webg" class="form-control" name="image" id="imageInput" />
        </div>
        <div class="mb-3">
            <label for="title" class="form-label">Meal Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['old']['title'] ?? $meal['title']) ?>" name="title" id="title" placeholder="Enter Meal title..." />
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Meal Content <span class="text-danger">*</span></label>
            <textarea class="form-control" rows="5" name="content" id="content" placeholder="Enter Meal content..."><?= htmlspecialchars($_SESSION['old']['content'] ?? $meal['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="categories" class="form-label">Category</label>
            <select class="form-select form-select-lg" name="categories" id="categories">
                <?php
                $product = $pdo->query('SELECT * FROM categories');
                while ($row = $product->fetch()) {
                ?>
                    <option value="<?= htmlspecialchars($row['id']) ?>" <?php if (($_SESSION['old']['categories'] ?? $meal['category_id']) == $row['id']) echo 'selected' ?>><?= htmlspecialchars($row['name']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select form-select-lg" name="status" id="status">
                <option value="drafted" <?php if (($_SESSION['old']['status'] ?? $meal['status']) == 'drafted') echo 'selected' ?>>Drafted</option>
                <option value="published" <?php if (($_SESSION['old']['status'] ?? $meal['status']) == 'published') echo 'selected' ?>>Published</option>
            </select>
        </div>
        <button type="submit" class="btn btn-outline-primary w-100 btn-lg rounded-pill">
            <i class="fa-classic fa-circle-plus"></i> Update Meal
        </button>
    </form>
</div>

<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const current = document.getElementById('currentImage');

        if (file) {
            if (!file.type.startsWith('image/')) {
                alert('You can select only a photo');
                e.target.value = '';
                preview.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                current.style.display = 'none';
            }

            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
</script>
<?php unset($_SESSION['old']);
include '../inc/footer.php'; ?>