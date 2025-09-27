<?php
session_start();
$role = $_SESSION['role'] ?? null;

session_unset();
session_destroy();

if ($role === 'admin') {
    header("Location: Login_Admin.php");
} else {
    header("Location: Login.php");
}
exit;
?>
