<?php
require_once 'config.php';
session_start();

// Hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    try {
        $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE nim = ?");
        $stmt->execute([$nim]);

    } catch (PDOException $e) {
        echo "Gagal menghapus data: " . $e->getMessage();
        exit();
    }
}

// Kembali ke admin panel
header("Location: formadmin.php");
exit();
?>
