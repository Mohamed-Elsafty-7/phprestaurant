<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
<style>
:root{--bs-primary:#9a6820;--bs-primary-rgb:154,104,32;--bs-warning:#d4a64a;--bs-warning-rgb:212,166,74;--bs-success:#365b45;--bs-success-rgb:54,91,69;--bs-link-color:#80551b;--bs-link-hover-color:#5b3d14}
body{background:#f7f4ed;color:#2d281f}.navbar.bg-warning{background:linear-gradient(110deg,#20372e,#304b3d)!important}.navbar-brand i{color:#e5bd68}.sidebar{background:#fffdf9}.sidebar .nav-link{color:#76531e!important;border-radius:.6rem;margin:.15rem 0}.sidebar .nav-link:hover,.sidebar .nav-link:focus{background:#f5edda;color:#523b18!important}.bg-light{background:#f7f4ed!important}.card{border:0;border-radius:1rem}.btn-outline-success{--bs-btn-color:#365b45;--bs-btn-border-color:#66856d;--bs-btn-hover-bg:#365b45;--bs-btn-hover-border-color:#365b45}.text-success{color:#365b45!important}.border-success{border-color:#d4a64a!important}.bg-success-subtle{background:#eaf0e8!important}.bg-primary{background-color:#9a6820!important}.text-primary{color:#80551b!important}.table{--bs-table-hover-bg:#faf5e9}
.btn-outline-primary{--bs-btn-color:#80551b;--bs-btn-border-color:#b98b3d;--bs-btn-hover-bg:#9a6820;--bs-btn-hover-border-color:#9a6820}.bg-success{background-color:#365b45!important}
html,body{max-width:100%;overflow-x:clip}img,video{max-width:100%}.sidebar,main,.row>[class*="col-"]{min-width:0}.table-responsive{max-width:100%}.modal-dialog{width:calc(100% - 1rem);max-width:var(--bs-modal-width,500px);margin:.5rem auto}.card,.card-body{min-width:0}.table td,.table th{overflow-wrap:anywhere}
@media(max-width:767.98px){.sidebar{border-right:0!important;border-bottom:1px solid #dee2e6;padding-bottom:.5rem}.sidebar .nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.25rem .5rem}.sidebar .nav hr{display:none}.sidebar .nav-link{padding:.65rem .75rem}.sidebar .nav-link i{width:1.25rem;text-align:center}main.col-md-9{padding-inline:1rem!important}.card>h2{font-size:1.15rem}.card-body>.d-flex.justify-content-between{flex-wrap:wrap;gap:.75rem}.card-body img[width="400"]{width:min(100%,400px)!important;height:auto!important;aspect-ratio:8/5;object-fit:cover}.table-responsive{padding:.5rem!important}.modal-body{padding:1rem!important}}
@media(max-width:991.98px){.container,.container-fluid{width:100%;max-width:100%}.navbar .container-fluid{padding-inline:1rem}.sidebar .nav-link{white-space:normal}.sidebar .nav-link i{margin-inline-end:.35rem}main{width:100%}}
</style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning bg-gradient">
        <div class="container-fluid">

            <a class="navbar-brand" href="<?php if (isset($category) || isset($meal) || isset($comment)) echo '../'; ?>./">
                <i class="fa-solid fa-gauge-high"></i> Admin Dashboard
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
                    <li class="nav-item">
                        <a href="<?php if (isset($category) || isset($meal) || isset($comment)) echo '../'; ?>logout.php" class="btn btn-outline-light rounded-pill">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="row me-0">




