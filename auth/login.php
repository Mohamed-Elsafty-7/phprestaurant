<?php
require_once __DIR__ . '/../config/database.php';
if (!empty($_SESSION['admin'])) {
    header('Location: ../admin/index.php');
    exit;
}
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        $error = 'Your session expired. Refresh the page and try again.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        // Local classroom defaults. Replace these with environment variables before any public deployment.
        $adminUser = getenv('FOOD_RECIPES_ADMIN_USER') ?: 'admin';
        $adminPassword = getenv('FOOD_RECIPES_ADMIN_PASSWORD') ?: 'recipes123';
        if (hash_equals($adminUser, $username) && hash_equals($adminPassword, $password)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            set_flash('success', 'Welcome back. Your recipe dashboard is ready.');
            header('Location: ../admin/index.php');
            exit;
        }
        $error = 'The username or password is incorrect.';
    }
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin sign in | Food &amp; Recipes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><link rel="stylesheet" href="../assets/css/style.css">
<style>body{min-height:100vh;background:linear-gradient(135deg,#2e4935,#5f704b);display:grid;place-items:center;padding:1.2rem}.login-card{width:min(100%,460px);border:0;border-radius:24px;box-shadow:0 22px 65px #14241955}.login-icon{width:62px;height:62px;border-radius:19px;display:grid;place-items:center;background:#f9eadc;color:#b94f20;font-size:1.6rem;margin:auto}</style></head>
<body><main class="login-card bg-white p-4 p-md-5">
    <div class="login-icon mb-3"><i class="fa-solid fa-utensils"></i></div>
    <div class="text-center mb-4"><div class="section-kicker">Food &amp; Recipes</div><h1 class="section-title h2 mt-2">Welcome back</h1><p class="text-secondary mb-0">Sign in to manage your recipe collection.</p></div>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_input() ?>
        <div class="mb-3"><label class="form-label fw-semibold" for="username">Admin username</label><input class="form-control" type="text" id="username" name="username" autocomplete="username" required autofocus></div>
        <div class="mb-4"><label class="form-label fw-semibold" for="password">Password</label><input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required></div>
        <button class="btn btn-food w-100" type="submit">Sign in <i class="fa-solid fa-arrow-right ms-1"></i></button>
    </form>
    <div class="text-center mt-4"><a href="../index.php" class="small text-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Back to the website</a></div>
</main></body></html>
