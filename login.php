<?php
session_start();

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: formadmin.php");
        exit();
    } else {
        header("Location: form.php");
        exit();
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'config.php'; // config harus pakai PDO ($pdo)

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        try {
            // Ambil user + role
            $stmt = $pdo->prepare("
                SELECT id, username, password_hash, nama_lengkap, role 
                FROM users 
                WHERE username = ?
            ");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {

                // Simpan ke session
                $_SESSION['user_id']      = $user['id'];
                $_SESSION['username']     = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role']         = $user['role'];

                // Arahkan sesuai role
                if ($user['role'] === 'admin') {
                    header("Location: formadmin.php");
                } else {
                    header("Location: form.php");
                }
                exit();

            } else {
                $error = "Username atau password salah.";
            }

        } catch (PDOException $e) {
            $error = "Kesalahan server saat login.";
        }

    } else {
        $error = "Username dan password harus diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2 style="text-align: center;">Login</h2>
        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>

            <div class="button-container">
                <button type="submit">Masuk</button>
            </div>
        </form>
        <p style="text-align: left;">Belum punya akun? <a href="signup.php">Daftar di sini</a>.</p>
        <div class="footer">&copy; 2025 Caesar Raja Yusri</div>
    </div>
</body>
</html>