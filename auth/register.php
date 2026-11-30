<?php
require_once __DIR__ . '/../config/database.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: ../');
    exit;
}
$errors = [];
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Your form expired. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Enter a name up to 100 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) $errors[] = 'Enter a valid email address.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
        if (!$errors) {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) $errors[] = 'An account with that email already exists.';
            else {
                $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
                $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $_SESSION = [];
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                header('Location: ../');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create an account | PHP Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <style>:root{--bs-primary:#9a6820;--bs-primary-rgb:154,104,32}.login-page{background:radial-gradient(ellipse at 50% 0%,#f1e3bd,#f9f6ee 62%);padding:6rem 1rem 2rem}.login-page form{width:min(100%,540px);border:0;border-radius:1.25rem}.login-page h1{color:#80551b}.btn-primary{--bs-btn-bg:#9a6820;--bs-btn-border-color:#9a6820;--bs-btn-hover-bg:#80551b}.login-page{width:100%;max-width:100%;box-sizing:border-box}.login-page form{width:min(100%,540px)!important;max-width:100%;min-width:0}.login-page .alert{width:min(100%,540px)!important;max-width:100%}.login-page .input-group{min-width:0}.login-page .form-control{min-width:0}
@media(max-width:767.98px){.login-page{padding:5rem 1rem 1.5rem}.login-page form{padding:1.5rem!important}.login-page form h1{font-size:1.75rem;margin-bottom:1.5rem!important}.login-page .alert{margin-inline:auto}}
</style>
</head><body class="login-page min-vh-100 d-flex flex-column justify-content-center align-items-center">
    <nav class="navbar bg-white position-fixed top-0 w-100"><div class="container"><a class="navbar-brand text-primary fw-bold fs-3" href="../"><i class="fa-solid fa-utensils"></i> PHP Restaurant</a></div></nav>
    <form method="post" class="card p-4 p-md-5 shadow" novalidate>
        <h1 class="text-center mb-4"><i class="fa-solid fa-user-plus"></i> Create account</h1>
        <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endforeach; ?>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <div class="mb-3"><label for="name" class="form-label">Name</label><input class="form-control" id="name" name="name" maxlength="100" required value="<?= htmlspecialchars($name) ?>"></div>
        <div class="mb-3"><label for="email" class="form-label">Email</label><input class="form-control" type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>"></div>
        <div class="mb-4"><label for="password" class="form-label">Password</label><input class="form-control" type="password" id="password" name="password" minlength="8" required><div class="form-text">Use at least 8 characters.</div></div>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-user-check me-1"></i> Register</button>
        <p class="text-center mt-4 mb-0">Already registered? <a href="login.php">Sign in</a></p>
    </form>
</body></html>

