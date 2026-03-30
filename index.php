<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Hitung total hasil pencarian
if ($search !== '') {
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT n.id) as total FROM novels n WHERE n.title LIKE ? OR n.author LIKE ? OR n.illustrator LIKE ?");
    $like = "%{$search}%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $stmt->bind_result($totalItems);
    $stmt->fetch();
    $stmt->close();
} else {
    $resultTotal = $conn->query("SELECT COUNT(*) AS total FROM novels");
    $totalItems = $resultTotal->fetch_assoc()['total'];
}

$totalPages = max(1, ceil($totalItems / $perPage));

// Ambil data novel per halaman
if ($search !== '') {
    $stmt = $conn->prepare("
        SELECT n.*, MAX(v.uploaded_at) AS latest_volume
        FROM novels n
        LEFT JOIN volumes v ON v.novel_id = n.id
        WHERE n.title LIKE ? OR n.author LIKE ? OR n.illustrator LIKE ?
        GROUP BY n.id
        ORDER BY latest_volume DESC, n.created_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("sssii", $like, $like, $like, $perPage, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $stmt = $conn->prepare("
        SELECT n.*, MAX(v.uploaded_at) AS latest_volume
        FROM novels n
        LEFT JOIN volumes v ON v.novel_id = n.id
        GROUP BY n.id
        ORDER BY latest_volume DESC, n.created_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("ii", $perPage, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Light Novel Reader</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/index2.css">
</head>
<body>

<header>
    <h1>📚 Light Novel Reader</h1>
    <p>Temukan dan baca novel favoritmu</p>
</header>

<div class="top-bar">
    <form method="GET" action="index.php" class="search-form">
        <input type="text" name="search" placeholder="Cari judul, penulis, ilustrator" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Cari</button>
    </form>

    <div class="user-info">
        👋 <span>Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Pengunjung') ?>!</span>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin/dashboard.php">Dashboard</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="favorites.php">⭐ Favorit Saya</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="user/login.php">Login</a>
            <a href="user/register.php">Daftar</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?= (file_exists($row['cover_image']) && !empty($row['cover_image'])) ? htmlspecialchars($row['cover_image']) : 'assets/images/no_cover.png' ?>" alt="Cover <?= htmlspecialchars($row['title']) ?>">
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                    <p><strong>Penulis:</strong> <?= htmlspecialchars($row['author'] ?: '-') ?></p>
                    <p><strong>Ilustrator:</strong> <?= htmlspecialchars($row['illustrator'] ?? '-') ?></p>
                    <p><?= nl2br(htmlspecialchars(substr($row['description'], 0, 140))) ?>...</p>
                    <a class="btn" href="novel_detail.php?id=<?= $row['id'] ?>">Baca Sekarang</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#888;">Tidak ditemukan novel dengan kata kunci tersebut.</p>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php
            $queryParams = http_build_query([
                'page' => $i,
                'search' => $search
            ]);
            ?>
            <a href="index.php?<?= $queryParams ?>" class="<?= $i == $page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
