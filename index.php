<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: formadmin.php");
    } else {
        header("Location: form.php");
    }
} else {
    header("Location: login.php");
}
exit();
?>
