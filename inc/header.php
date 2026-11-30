<?php
include 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <style>
        :root{--bs-primary:#9a6820;--bs-primary-rgb:154,104,32;--bs-warning:#d4a64a;--bs-warning-rgb:212,166,74;--bs-link-color:#80551b;--bs-link-hover-color:#5b3d14;--ink:#2d281f;--cream:#fbf8f1}
        body{background:var(--cream);color:var(--ink);font-family:system-ui,-apple-system,"Segoe UI",sans-serif}
        .site-header{background:linear-gradient(125deg,#20372e,#304b3d 58%,#52634a);color:white}.site-header .navbar-brand i{color:#e5bd68}
        .site-footer{background:#20372e;color:#f8f1e2}.btn-primary{--bs-btn-bg:#9a6820;--bs-btn-border-color:#9a6820;--bs-btn-hover-bg:#80551b;--bs-btn-hover-border-color:#80551b;--bs-btn-color:#fff}.bg-success{background-color:#365b45!important}
        .btn-outline-primary{--bs-btn-color:#80551b;--bs-btn-border-color:#b98b3d;--bs-btn-hover-bg:#9a6820;--bs-btn-hover-border-color:#9a6820}
        .text-primary{color:#80551b!important}.border-warning{border-color:#d4a64a!important}.card{border-radius:1rem!important}
        .form-select:focus,.form-control:focus{border-color:#d4a64a;box-shadow:0 0 0 .25rem #d4a64a33}.meal-card{background:#fffdf9}
    html,body{max-width:100%;overflow-x:clip}img,video{max-width:100%}.card,.card-body,.row>[class*="col-"]{min-width:0}.table-responsive{max-width:100%}.modal-dialog{width:calc(100% - 1rem);max-width:var(--bs-modal-width,500px);margin:.5rem auto}.meal-card .card-img-top{object-fit:cover}.meal-card .card-title,.meal-card .card-text,.card p{overflow-wrap:anywhere}
@media(max-width:575.98px){.container{padding-inline:1rem}.display-4{font-size:clamp(2rem,8vw,2.75rem)}.card-body>.d-flex.justify-content-between{flex-wrap:wrap;gap:.75rem}.card-body img[width="400"]{width:min(100%,400px)!important;height:auto!important;aspect-ratio:8/5;object-fit:cover}.table-responsive{padding:.5rem!important}.modal-body{padding:1rem!important}}
@media(max-width:991.98px){.container{width:100%;max-width:100%}.navbar .container{padding-inline:1rem}.main>.container{width:100%}.meal-card .card-img-top{height:210px}.card-body>.row{--bs-gutter-x:1rem}.d-flex.justify-content-between.align-items-center{flex-wrap:wrap;row-gap:.75rem}.filter-form,.d-flex form{max-width:100%}.display-4{font-size:clamp(2rem,7vw,3.25rem)}}
</style>
</head>

<body>

    <header class="site-header">

        <!-- nav -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand fw-bold" href="./">
                    <i class="fa-solid fa-utensils"></i> PHP Restaurant
                </a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav ms-auto">
                        <?php if (!empty($_SESSION['user_id'])) { ?>
                            <li class="nav-item d-flex align-items-center"><span class="nav-link text-white">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span></li>
                            <li class="nav-item"><a href="auth/logout.php" class="btn btn-outline-light border-0"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
                        <?php } else { ?>
                            <li class="nav-item"><a href="auth/login.php" class="btn btn-outline-light border-0"><i class="fa-solid fa-right-to-bracket"></i> Login</a></li>
                            <li class="nav-item"><a href="auth/register.php" class="btn btn-outline-light border-0"><i class="fa-solid fa-user-plus"></i> Register</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </nav>



