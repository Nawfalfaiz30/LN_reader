<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

$stmt = $conn->query("SELECT n.*, u.username AS uploader FROM novels n 
                      LEFT JOIN users u ON n.created_by = u.id 
                      ORDER BY n.created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<header>📘 Admin Panel - Light Novel</header>

<div class="container">
    <div class="top-links">
        <a class="btn" href="upload_novel.php">+ Tambah Novel</a>
        <a class="btn btn-secondary" href="manage_users.php">Kelola Pengguna</a>
        <a class="btn btn-secondary" href="tambah_admin.php">Tambah Admin</a>
        <a class="btn btn-secondary" href="../index.php">Beranda</a>
        <a class="btn btn-secondary" href="../logout.php">Logout</a>
    </div>

    <h2>Daftar Light Novel</h2>

    <div class="novel-list">
        <?php if ($stmt->num_rows > 0): ?>
            <?php while ($row = $stmt->fetch_assoc()): ?>
                <div class="novel-item">
                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                    <p><strong>Penulis:</strong> <?= htmlspecialchars($row['author']) ?></p>
                    <p><strong>illustrator:</strong> <?= htmlspecialchars($row['illustrator']) ?></p>
                    <p><strong>Uploader:</strong> <?= htmlspecialchars($row['uploader'] ?? 'Admin') ?></p>
                    <div class="novel-actions">
                        <a class="btn" href="upload_volume.php?novel_id=<?= $row['id'] ?>">+ Tambah Volume</a>
                        <a class="btn btn-secondary" href="detail.php?id=<?= $row['id'] ?>">Lihat Detail</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-message">Belum ada novel yang diunggah.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
