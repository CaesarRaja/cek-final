<?php
require_once 'config.php';
session_start();

// Hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nim     = trim($_POST['nim']); // primary key
    $nama    = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);
    $nilai   = trim($_POST['nilai']);

    if ($nama !== "" && $jurusan !== "" && $nilai !== "") {

        try {
            $stmt = $pdo->prepare("UPDATE mahasiswa 
                                   SET nama = ?, jurusan = ?, nilai = ?
                                   WHERE nim = ?");
            $stmt->execute([$nama, $jurusan, $nilai, $nim]);

        } catch (PDOException $e) {
            echo "Gagal mengupdate data: " . $e->getMessage();
            exit();
        }
    }
}

// Kembali ke admin panel
header("Location: formadmin.php");
exit();
?>
