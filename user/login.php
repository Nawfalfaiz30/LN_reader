<?php
session_start();
require_once '../includes/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];

    if (empty($identifier) || empty($password)) {
        $errors[] = "Email/Username dan password wajib diisi.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $username, $hashedPassword, $role);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;

                if ($role === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../index.php");
                }
                exit;
            } else {
                $errors[] = "Password salah.";
            }
        } else {
            $errors[] = "Akun tidak ditemukan.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pengguna</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

<div class="container" role="main" aria-label="Form login pengguna">
    <h2>Login Pengguna</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert error" role="alert">
            <?php foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="" novalidate>
        <div>
            <label for="identifier">Email atau Username</label>
            <input type="text" id="identifier" name="identifier" placeholder="Masukkan email atau username" required autocomplete="username" />
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password" />
        </div>

        <button type="submit">Login</button>
    </form>

    <p class="text-center">
        Belum punya akun? <a href="register.php">Daftar di sini</a>.
    </p>

    <div class="btn-back-wrapper">
        <a href="../index.php" class="btn-back" role="button" aria-label="Kembali ke beranda">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>
