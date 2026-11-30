<?php
require_once __DIR__ . '/../config/database.php';
$pageTitle = $pageTitle ?? 'Food & Recipes';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Discover delicious recipes, ingredients, and step-by-step cooking instructions.">
    <title><?= e($pageTitle) ?> | Food &amp; Recipes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-nav sticky-top">
    <nav class="navbar navbar-expand-lg py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <span class="brand-mark"><i class="fa-solid fa-utensils"></i></span>
                <span>Food <span class="text-warning">&amp;</span> Recipes</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#recipes">Explore recipes</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-food btn-sm" href="index.php#recipes">Find a recipe <i class="fa-solid fa-arrow-right ms-1"></i></a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
