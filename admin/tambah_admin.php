<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Konfirmasi password tidak sesuai.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Email sudah terdaftar.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);
        if ($stmt->execute()) {
            $success = "Admin berhasil ditambahkan.";
        } else {
            $errors[] = "Gagal menambahkan admin: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Admin Baru</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/register.css">
</head>
<body>

<div class="container">
  <h2>Tambah Admin Baru</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert error">
      <?php foreach ($errors as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert success">
      <p><?= htmlspecialchars($success) ?></p>
    </div>
  <?php endif; ?>

  <form method="post">
    <div>
      <label for="username">Username</label>
      <input type="text" name="username" id="username" required>
    </div>

    <div>
      <label for="email">Email</label>
      <input type="email" name="email" id="email" required>
    </div>

    <div>
      <label for="password">Password</label>
      <input type="password" name="password" id="password" required>
    </div>

    <div>
      <label for="confirm_password">Konfirmasi Password</label>
      <input type="password" name="confirm_password" id="confirm_password" required>
    </div>

    <div class="full-width">
      <button type="submit" class="btn-submit">Tambah Admin</button>
    </div>
  </form>

  <div class="btn-back-wrapper">
    <a href="dashboard.php" class="btn-back">Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
