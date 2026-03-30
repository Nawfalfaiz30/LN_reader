<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (!isUser()) {
    header("Location: user/login.php");
    exit;
}

$user_id = getUserID();

// Ambil daftar novel favorit user ini
$stmt = $conn->prepare("
    SELECT n.*
    FROM favorites f
    JOIN novels n ON f.novel_id = n.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Novel Favorit Saya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/index2.css">
</head>
<body>

<header>
    <h1>📚 Novel Favorit Saya</h1>
    <p>Daftar novel yang sudah kamu favoritkan</p>
</header>

<div class="top-bar">
    📚
    <div class="user-info">
        👋 <span>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
        <a href="index.php" class="home-btn">Beranda</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($novel = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?= file_exists($novel['cover_image']) ? htmlspecialchars($novel['cover_image']) : 'assets/images/no_cover.png' ?>" alt="Cover <?= htmlspecialchars($novel['title']) ?>">
                <div class="card-content">
                    <h3><?= htmlspecialchars($novel['title']) ?></h3>
                    <p><strong>Penulis:</strong> <?= htmlspecialchars($novel['author'] ?: '-') ?></p>
                    <p><strong>Ilustrator:</strong> <?= htmlspecialchars($novel['illustrator'] ?? '-') ?></p>
                    <p><?= nl2br(htmlspecialchars(substr($novel['description'], 0, 140))) ?>...</p>
                    <a class="btn" href="novel_detail.php?id=<?= $novel['id'] ?>">Baca Sekarang</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#888;">Kamu belum menambahkan novel apapun ke favorit.</p>
    <?php endif; ?>
</div>

</body>
</html>
