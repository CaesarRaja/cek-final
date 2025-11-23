<?php
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Jika session tidak memiliki nama_lengkap → beri fallback
$nama_lengkap = $_SESSION['nama_lengkap'] ?? "Pengguna";

require_once 'config.php';

// Inisialisasi
$hasil = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Cegah trim pada NULL
    $input_nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

    if ($input_nama !== '') {
        try {
            $stmt = $pdo->prepare("SELECT nim, nama, jurusan, nilai FROM mahasiswa WHERE nama = ?");
            $stmt->execute([$input_nama]);
            $hasil = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($hasil) {

                // Tentukan status kelulusan
                $nilai = $hasil['nilai'];

                if ($nilai >= 85) {
                    $hasil['status'] = "LULUS";
                    $hasil['status_class'] = "status-lulus";
                    $hasil['pesan'] = "Selamat " . htmlspecialchars($hasil['nama']) . ", kamu LULUS.";
                } else {
                    $hasil['status'] = "TIDAK LULUS";
                    $hasil['status_class'] = "status-tidak-lulus";
                    $hasil['pesan'] = "Mohon maaf " . htmlspecialchars($hasil['nama']) . ", kamu TIDAK LULUS.";
                }

            } else {
                $error = "Nama tidak terdaftar.";
            }

        } catch (PDOException $e) {
            $error = "Terjadi kesalahan saat mencari data.";
        }

    } else {
        $error = "Nama tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Kelulusan Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="dashboard-header">
        <h2 style="text-align: center;">Dashboard</h2>
        <p>Halo, <?= htmlspecialchars($nama_lengkap); ?></p>
    </div>

    <!-- FORM DI SATU TEMPAT (TIDAK DIPISAH) -->
    <form method="POST">

        <label for="nama">Nama Mahasiswa:</label>
        <input type="text" id="nama" name="nama"
            value="<?= htmlspecialchars($_POST['nama'] ?? ''); ?>" required>

        <div class="button-group">
            <button type="submit" class="btn-check">Cek Kelulusan</button>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>

    </form>

    <!-- Pesan error -->
    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Hasil -->
    <?php if ($hasil && !$error): ?>
        <h3>Profil dan Nilai Mahasiswa</h3>

        <table class="result-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Nilai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><?= htmlspecialchars($hasil['nim']); ?></td>
                    <td><?= htmlspecialchars($hasil['nama']); ?></td>
                    <td><?= htmlspecialchars($hasil['jurusan']); ?></td>
                    <td><?= htmlspecialchars($hasil['nilai']); ?></td>
                    <td class="<?= $hasil['status_class']; ?>"><?= htmlspecialchars($hasil['status']); ?></td>
                </tr>
            </tbody>
        </table>

        <p class="<?= $hasil['status_class']; ?>"><?= $hasil['pesan']; ?></p>
    <?php endif; ?>

    <div class="footer">&copy; 2025 Caesar Raja Yusri</div>
</div>

</body>
</html>
