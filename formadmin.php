<?php
session_start();

// Hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$nama_lengkap = $_SESSION['nama_lengkap'] ?? "Admin";

require_once 'config.php';

// Load semua mahasiswa
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY nama ASC");
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<link rel="stylesheet" href="style.css">

<style>
/* ========== MODAL POP UP ========== */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4);
    justify-content: center;
    align-items: center;
}
.modal-content {
    background: white;
    padding: 25px;
    border-radius: 12px;
    width: 400px;
    animation: fadein 0.3s ease;
}
@keyframes fadein { from {opacity:0;} to {opacity:1;} }

.modal h3 {
    margin-bottom: 15px;
    color: #0066cc;
}

.close-btn {
    float: right;
    cursor: pointer;
    font-size: 22px;
    color: #555;
}
.close-btn:hover { color: red; }
</style>

<script>
// ===== BUKA MODAL TAMBAH =====
function openTambah() {
    document.getElementById("modalTambah").style.display = "flex";
}
// ===== BUKA MODAL EDIT =====
function openEdit(nim, nama, jurusan, nilai) {
    document.getElementById("edit_nim").value = nim;
    document.getElementById("edit_nama").value = nama;
    document.getElementById("edit_jurusan").value = jurusan;
    document.getElementById("edit_nilai").value = nilai;
    document.getElementById("modalEdit").style.display = "flex";
}
// ===== TUTUP SEMUA MODAL =====
function closeModal(id) {
    document.getElementById(id).style.display = "none";
}
</script>

</head>
<body>

<div class="container">

    <div class="dashboard-header">
        <h2 style="text-align: center;">Dashboard Admin</h2>
        <p>Halo, <?= htmlspecialchars($nama_lengkap); ?></p>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h3 style="margin:0;">Data Mahasiswa</h3>

    <!-- Tombol Download Excel -->
    <a href="download_excel.php" class="btn-check" 
       style="text-decoration:none; text-align:center; min-width:150px;">
       Download Excel
    </a>
    </div>

    <table class="result-table">
        <thead>
            <tr>
                <th>No</th><th>NIM</th><th>Nama</th>
                <th>Jurusan</th><th>Nilai</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($mahasiswa as $m):
                $status = $m['nilai'] >= 85 ? "LULUS" : "TIDAK LULUS";
                $status_class = $m['nilai'] >= 85 ? "status-lulus" : "status-tidak-lulus";
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $m['nim']; ?></td>
                <td><?= $m['nama']; ?></td>
                <td><?= $m['jurusan']; ?></td>
                <td><?= $m['nilai']; ?></td>
                <td class="<?= $status_class ?>"><?= $status ?></td>
                <td>
                    <button onclick="openEdit(
                        '<?= $m['nim']; ?>',
                        '<?= htmlspecialchars($m['nama']); ?>',
                        '<?= htmlspecialchars($m['jurusan']); ?>',
                        '<?= $m['nilai']; ?>'
                    )" 
                    class="btn-check">
                    Edit
                    </button>

                    <!-- Tombol Hapus -->
                    <a href="hapus_mahasiswa.php?nim=<?= $m['nim']; ?>" 
                    class="btn-delete"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                    Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="button-group">
        <button class="btn-check" onclick="openTambah()">Tambah Data</button>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="footer">&copy; 2025 Caesar Raja Yusri</div>
</div>

<!-- ===================== MODAL TAMBAH ===================== -->
<div class="modal" id="modalTambah">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalTambah')">&times;</span>
        <h3>Tambah Data Mahasiswa</h3>

        <form action="tambah_mahasiswa.php" method="POST">
            <label>NIM</label>
            <input type="text" name="nim" required>

            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Jurusan</label>
            <input type="text" name="jurusan" required>

            <label>Nilai</label>
            <input type="number" name="nilai" required>

            <button type="submit" class="btn-check">Simpan</button>
        </form>
    </div>
</div>

<!-- ===================== MODAL EDIT ===================== -->
<div class="modal" id="modalEdit">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalEdit')">&times;</span>
        <h3>Edit Data Mahasiswa</h3>

        <form action="update_mahasiswa.php" method="POST">
            <input type="hidden" id="edit_nim" name="nim">

            <label>Nama</label>
            <input type="text" id="edit_nama" name="nama" required>

            <label>Jurusan</label>
            <input type="text" id="edit_jurusan" name="jurusan" required>

            <label>Nilai</label>
            <input type="number" id="edit_nilai" name="nilai" required>

            <button type="submit" class="btn-check">Update</button>
        </form>
    </div>
</div>

</body>
</html>
