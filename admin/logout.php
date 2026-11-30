<?php
session_start();
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time() - 1, '/',);
}
session_destroy();
header('location:../');
exit;
