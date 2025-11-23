<?php
require_once "config.php";
session_start();

// Hanya admin boleh download
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak!");
}

// Header agar browser download sebagai Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_mahasiswa.xls");

echo "<table border='1'>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Nilai</th>
            <th>Status</th>
        </tr>";

$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY nim ASC");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $status = $row['nilai'] >= 85 ? "LULUS" : "TIDAK LULUS";

    echo "<tr>
            <td>{$row['nim']}</td>
            <td>{$row['nama']}</td>
            <td>{$row['jurusan']}</td>
            <td>{$row['nilai']}</td>
            <td>{$status}</td>
          </tr>";
}

echo "</table>";
exit;
?>
