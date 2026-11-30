<?php
require_once __DIR__ . '/../config/database.php';
if (isset($_SESSION['user_id'])) {
    header('location:../');
    exit;
}

// Set these environment variables in Apache for credentials outside local development.
$adminUser = getenv('RESTAURANT_ADMIN_USER') ?: 'admin@admin.admin';
$adminPassword = getenv('RESTAURANT_ADMIN_PASSWORD') ?: 'admin77';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = strtolower(trim($_POST['name'] ?? ''));
    $pass = $_POST['pass'] ?? '';

    if (empty($name)) {
        $_SESSION['error'] = 'Empty Username!';
    } elseif (empty($pass)) {
        $_SESSION['error'] = 'Empty Password!';
    } elseif ($name === strtolower($adminUser) && hash_equals($adminPassword, $pass)) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['admin'] = 'admin!';
        $_SESSION['success'] = 'Welcome Admin!';
        header('location: ../admin/');
        exit;
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
        $stmt->execute([$name]);
        $account = $stmt->fetch();
        if ($account && password_verify($pass, $account['password_hash'])) {
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $account['id'];
            $_SESSION['user_name'] = $account['name'];
            $_SESSION['user_email'] = $account['email'];
            header('Location: ../');
            exit;
        }
        $_SESSION['error'] = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <style>
        :root {
            --bs-primary: #9a6820;
            --bs-primary-rgb: 154, 104, 32;
            --bs-warning: #d4a64a;
            --bs-warning-rgb: 212, 166, 74
        }

        .login-page {
            background: radial-gradient(ellipse at 50% 0%, #f1e3bd, #f9f6ee 62%);
            padding: 6rem 1rem 2rem
        }

        .login-page .navbar {
            box-shadow: 0 2px 16px #253a2d12
        }

        .login-page form {
            width: min(100%, 540px) !important;
            border: 0;
            border-radius: 1.25rem
        }

        .login-page form h1 {
            color: #80551b !important
        }

        .login-page .navbar-brand {
            color: #80551b !important
        }

        .btn-outline-primary {
            --bs-btn-color: #80551b;
            --bs-btn-border-color: #b98b3d;
            --bs-btn-hover-bg: #9a6820;
            --bs-btn-hover-border-color: #9a6820
        }
    .login-page{width:100%;max-width:100%;box-sizing:border-box}.login-page form{width:min(100%,540px)!important;max-width:100%;min-width:0}.login-page .alert{width:min(100%,540px)!important;max-width:100%}.login-page .input-group{min-width:0}.login-page .form-control{min-width:0}
@media(max-width:767.98px){.login-page{padding:5rem 1rem 1.5rem}.login-page form{padding:1.5rem!important}.login-page form h1{font-size:1.75rem;margin-bottom:1.5rem!important}.login-page .alert{margin-inline:auto}}
</style>
</head>

<body class="login-page min-vh-100 d-flex flex-column justify-content-center align-items-center">

    <nav class="navbar navbar-light bg-white position-fixed top-0 w-100">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold fs-3" href="../index.php">
                <i class="fa-solid fa-utensils"></i> PHP Restaurant
            </a>
        </div>
    </nav>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<div class='alert shadow mb-4 w-50 alert-danger alert-dismissible fade show' role='alert'>
        " . htmlspecialchars($_SESSION['error']) . "
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
        unset($_SESSION['error']);
    }
    ?>

    <form method="post" class="card p-5 w-50 shadow d-flex flex-column">
        <h1 class="text-center mb-5 text-primary"><i class="fa-solid fa-right-to-bracket"></i> Sign in</h1>
        <div class="mb-3">
            <label for="name" class="form-label">Email or admin username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-user text-muted"></i></span>
                <input type="text" class="form-control" name="name" id="name" placeholder="Email or admin" required />
            </div>
        </div>
        <div class="mb-3">
            <label for="pass" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock text-muted"></i></span>
                <input type="password" class="form-control" name="pass" id="pass" placeholder="Password..." required />
                <button class="btn btn-outline-primary" type="button" id="togglePassword">
                    <i class="fa-solid fa-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>
        <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-arrow-right-to-bracket"></i> Submit</button>
        <p class="text-center mt-4 mb-0">New here? <a href="register.php">Create an account</a></p>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('pass');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {

            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>
