<?php
require_once 'config.php';
session_start();

// Hanya admin boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nim     = trim($_POST['nim']);
    $nama    = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);
    $nilai   = trim($_POST['nilai']);

    if ($nim !== "" && $nama !== "" && $jurusan !== "" && $nilai !== "") {

        try {
            $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, jurusan, nilai)
                                   VALUES (?, ?, ?, ?)");
            $stmt->execute([$nim, $nama, $jurusan, $nilai]);

        } catch (PDOException $e) {
            echo "Gagal menambah data: " . $e->getMessage();
            exit();
        }
    }
}

// Kembali ke admin panel
header("Location: formadmin.php");
exit();
?>
