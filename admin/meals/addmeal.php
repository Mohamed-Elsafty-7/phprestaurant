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
    header('Location: addmeal.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = $_POST['category'];
    $status = $_POST['status'];
    $img = $_FILES['image']['name'];
    $imgdir = '../../uploads/' . basename($img);
    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    $errors = [];

    if (empty($img)) {
        $errors[] = "Please, Select Meal Image!";
    } elseif (!in_array($ext, $allowed)) {
        $errors[] = "Only images are allowed (jpg, png, jpeg, webp)!";
    } elseif (file_exists($imgdir)) {
        $errors[] = "File Already exists!";
    } elseif ($_FILES['image']['error'] > 0) {
        $errors[] = "Error uploading image, Try again!";
    }
    if (empty($title)) {
        $errors[] = "Please, Enter Meal Title!";
    }
    if (empty($content)) {
        $errors[] = "Please, Enter Meal Content!";
    }
    if ($category == null) {
        $errors[] = "Please, Select a category!";
    }
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
    } else {
        move_uploaded_file($_FILES['image']['tmp_name'], $imgdir);
        $stmt = $pdo->prepare('INSERT INTO meals (title,content,status,image,category_id) VALUES (?,?,?,?,?)');
        $stmt->execute([$title, $content, $status, $img, $category]);
        $_SESSION['success'] = 'Meal added successfully!';
        header('location:meals.php');
        exit;
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3">
    <div class="d-flex justify-content-between w-100">
        <h1 class="h2 border-bottom border-2 pb-3 border-success">
            <i class="fa-regular fa-file-lines h3 text-success"></i> Add New Meal :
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
    <h2 class="bg-success-subtle py-2 px-3">
        <i class="fa-classic fa-circle-plus"></i> Create New Meal
    </h2>

    <form method="post" enctype="multipart/form-data" class="p-3">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <div class="d-flex justify-content-center">
            <img id="imagePreview" class="mb-3 rounded object-fit-cover" style="width: 400px;display: none;">
        </div>
        <div class="mb-3">
            <label for="imageInput" class="form-label">Meal Image <span class="text-danger">*</span></label>
            <input type="file" class="form-control" name="image" accept="image/*" id="imageInput" />
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Meal Title <span class="text-danger">*</span></label>
            <input value="<?= htmlspecialchars($_SESSION['old']['title'] ?? '') ?>" type="text" class="form-control" name="title" id="title" placeholder="Enter Meal title..." />
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Meal Content <span class="text-danger">*</span></label>
            <textarea class="form-control" rows="5" name="content" id="content" placeholder="Enter Meal content..."><?= htmlspecialchars($_SESSION['old']['content'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
            <select class="form-select form-select-lg" name="category" id="category">
                <?php
                $categories = $pdo->query('SELECT * FROM categories');
                if ($categories->rowCount() == 0): ?>
                    <option value="" selected>No categories found!</option>
                <?php else: ?>
                    <option value="">Select a category</option>
                    <?php while ($category = $categories->fetch()) {
                        $selected = (isset($_SESSION['old']['category']) && $_SESSION['old']['category'] == $category['id']) ? 'selected' : '';
                    ?>
                        <option value="<?= htmlspecialchars($category['id']) ?>" <?= $selected ?>><?= htmlspecialchars($category['name']) ?></option>
                    <?php } ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select form-select-lg" name="status" id="status">
                <option value="drafted" <?= (($_SESSION['old']['status'] ?? 'drafted') === 'drafted') ? 'selected' : '' ?>>Drafted</option>
                <option value="published" <?= (($_SESSION['old']['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option>
            </select>
        </div>
        <button type="submit" class="btn btn-outline-primary w-100 btn-lg rounded-pill">
            <i class="fa-classic fa-circle-plus"></i> Create Meal
        </button>
    </form>
</div>

<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');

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
            }

            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
</script>
<?php
unset($_SESSION['old']);
include '../inc/footer.php' ?>