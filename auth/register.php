<?php
require_once __DIR__ . '/../config/database.php';
set_flash('info', 'Visitor accounts are not needed on Food & Recipes. Browse recipes from the homepage, or use the admin sign-in to manage content.');
header('Location: ../index.php');
exit;
