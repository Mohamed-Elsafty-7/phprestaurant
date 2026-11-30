<style>
    @media (min-width:768px) {
        .sidebar {
            min-height: calc(100vh - 112px);
        }
    }
</style>
<nav class="col-md-3 col-lg-2 border-end sidebar">
    <div class="p-3 py-md-5">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-warning" href="<?php if (isset($category) || isset($meal) || isset($comment)) echo '../'; ?>./">
                    <i class="fa-solid fa-house-chimney"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-warning" href="<?php if (isset($meal) || isset($comment)) {
                                                echo '../categories/';
                                            } elseif (isset($index)) {
                                                echo 'categories/';
                                            } ?>categories.php">
                    <i class="fa-solid fa-tags"></i> Categories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-warning" href="<?php if (isset($category) || isset($comment)) {
                                                echo '../meals/';
                                            } elseif (isset($index)) {
                                                echo 'meals/';
                                            } ?>meals.php">
                    <i class="fa-solid fa-utensils"></i> Meals
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-warning" href="<?php if (isset($category) || isset($meal)) {
                                                echo '../comments/';
                                            } elseif (isset($index)) {
                                                echo 'comments/';
                                            } ?>comments.php">
                    <i class="fa-regular fa-comment-dots"></i> Comments
                </a>
            </li>
            <hr>
            <li class="nav-item">
                <a class="nav-link text-warning" target="_blank" href="<?php if (isset($category) || isset($meal) || isset($comment)) echo '../'; ?>../index.php">
                    <i class="fa-solid fa-globe"></i> View Site
                </a>
            </li>
        </ul>
    </div>
</nav>
<main class="col-md-9 col-lg-10 px-md-4 bg-light">
    <div class="py-4">