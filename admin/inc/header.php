<?php
$adminBase = $adminBase ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($adminTitle ?? 'Dashboard') ?> | Food &amp; Recipes Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        :root{--green:#2e4935;--orange:#d96b32;--cream:#fffaf1;--line:#eee4d5}
        body{background:#f5f2eb;color:#2c2924}.admin-topbar{background:linear-gradient(110deg,#2e4935,#47664c);box-shadow:0 4px 18px #263b2d18}.admin-brand{color:#fff!important;font-weight:850;letter-spacing:-.03em}.admin-brand i{color:#f3cd82}.admin-shell{min-height:calc(100vh - 128px)}.admin-sidebar{background:#fff;border-right:1px solid var(--line);padding:1.35rem 1rem}.admin-sidebar .nav-link{color:#5e5a51;border-radius:12px;padding:.78rem .9rem;font-weight:650;margin-bottom:.25rem}.admin-sidebar .nav-link:hover,.admin-sidebar .nav-link.active{background:#f8eee4;color:#b94f20}.admin-sidebar .nav-link i{width:1.3rem}.admin-main{padding:2rem;min-width:0}.admin-heading{font-weight:900;letter-spacing:-.04em;color:var(--green)}.admin-card{border:1px solid var(--line);border-radius:18px;background:#fff;box-shadow:0 8px 26px #44351e08}.stat-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:15px;background:#f9eadc;color:#b94f20;font-size:1.2rem}.btn-admin{background:var(--orange);color:white;border:1px solid var(--orange);border-radius:999px;font-weight:700}.btn-admin:hover{background:#b94f20;color:white}.form-control,.form-select{border-color:#e6ddcf;border-radius:11px;padding:.7rem .85rem}.form-control:focus,.form-select:focus{border-color:#e6a47e;box-shadow:0 0 0 .22rem #d96b321f}.table thead th{white-space:nowrap;color:#696155;font-size:.82rem;text-transform:uppercase;letter-spacing:.05em;background:#fbf7f0}.admin-footer{color:#827b70}.thumb{width:66px;height:52px;object-fit:cover;border-radius:10px;background:#eee4d5}
        @media(max-width:767.98px){.admin-shell{min-height:0}.admin-sidebar{border-right:0;border-bottom:1px solid var(--line);padding:.8rem}.admin-sidebar .nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.25rem}.admin-sidebar .nav-link{margin:0;padding:.65rem;font-size:.9rem}.admin-main{padding:1.1rem}.admin-main .d-flex.justify-content-between{gap:.8rem;flex-wrap:wrap}.admin-main h1{font-size:1.55rem}}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark admin-topbar">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand admin-brand" href="<?= e($adminBase . 'index.php') ?>"><i class="fa-solid fa-utensils me-2"></i>Food &amp; Recipes <span class="opacity-75 fw-normal">/ Admin</span></a>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= e($adminBase . '../index.php') ?>" target="_blank" class="btn btn-sm btn-outline-light rounded-pill"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i>View site</a>
            <a href="<?= e($adminBase . 'logout.php') ?>" class="btn btn-sm btn-light rounded-pill"><i class="fa-solid fa-right-from-bracket me-1"></i>Logout</a>
        </div>
    </div>
</nav>
<div class="container-fluid admin-shell"><div class="row g-0 h-100">
