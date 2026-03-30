<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

// Hapus user jika diminta
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    
    $check = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $check->bind_param("i", $deleteId);
    $check->execute();
    $check->bind_result($role);
    $check->fetch();
    $check->close();

    if ($role === 'user') {
        $delete = $conn->prepare("DELETE FROM users WHERE id = ?");
        $delete->bind_param("i", $deleteId);
        $delete->execute();
        $delete->close();
        header("Location: manage_users.php");
        exit;
    }
}

$stmt = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manajemen Pengguna</title>
    <link rel="stylesheet" href="../assets/css/manage_users.css"> <!-- Tautkan ke CSS eksternal -->
</head>
<body>

<div class="container">
    <h2>Manajemen Pengguna</h2>

    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= $row['role'] === 'admin' ? '<strong>Admin</strong>' : 'User' ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <?php if ($row['role'] === 'user'): ?>
                            <a class="btn-delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a class="back" href="dashboard.php">Kembali ke Dashboard</a>
</div>

</body>
</html>
