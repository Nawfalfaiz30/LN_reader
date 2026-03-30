<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID novel tidak valid.");
}

$novel_id = intval($_GET['id']);
$user_id = getUserID();

// Ambil data novel
$stmt = $conn->prepare("SELECT * FROM novels WHERE id = ?");
$stmt->bind_param("i", $novel_id);
$stmt->execute();
$novel = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$novel) {
    die("Novel tidak ditemukan.");
}

// Ambil daftar volume
$vols = $conn->query("SELECT * FROM volumes WHERE novel_id = $novel_id ORDER BY volume_number ASC");

// Ambil komentar
$comments = $conn->query("SELECT c.comment, c.created_at, u.username 
                          FROM comments c 
                          JOIN users u ON c.user_id = u.id 
                          WHERE c.novel_id = $novel_id ORDER BY c.created_at DESC");

// Ambil rating rata-rata
$ratingRes = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM ratings WHERE novel_id = $novel_id");
$ratingData = $ratingRes->fetch_assoc();
$avg_rating = round($ratingData['avg_rating'], 2);
$total_rating = $ratingData['total'];

// Cek apakah novel difavoritkan oleh user saat ini
$is_favorited = false;
if (isUser()) {
    $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND novel_id = ?");
    $stmt->bind_param("ii", $user_id, $novel_id);
    $stmt->execute();
    $stmt->store_result();
    $is_favorited = $stmt->num_rows > 0;
    $stmt->close();
}

// Ambil Top Komentator Minggu Ini
$top_commentators = $conn->query("SELECT u.username, COUNT(c.id) AS jumlah_komentar 
                                  FROM comments c 
                                  JOIN users u ON c.user_id = u.id 
                                  WHERE WEEK(c.created_at) = WEEK(NOW()) 
                                  GROUP BY c.user_id 
                                  ORDER BY jumlah_komentar DESC 
                                  LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($novel['title']) ?> - Detail Novel</title>
    <link rel="stylesheet" href="assets/css/novel_detail.css">
</head>
<body>

<div class="container">
    <h2><?= htmlspecialchars($novel['title']) ?></h2>
    <p><strong>Penulis:</strong> <?= htmlspecialchars($novel['author']) ?></p>
    <p><strong>Ilustrator:</strong> <?= htmlspecialchars($novel['illustrator'] ?? '-') ?></p>
    <p><?= nl2br(htmlspecialchars($novel['description'])) ?></p>
    <p class="rating">⭐ Rating: <?= $avg_rating ?> (<?= $total_rating ?> penilai)</p>

    <?php if (isUser()): ?>
        <form method="post" action="add_favorite.php">
            <input type="hidden" name="novel_id" value="<?= $novel_id ?>">
            <button type="submit" name="favorite_action" value="<?= $is_favorited ? 'unfavorite' : 'favorite' ?>">
                <?= $is_favorited ? '❤️ Hapus dari Favorit' : '🤍 Favoritkan Novel Ini' ?>
            </button>
        </form>
    <?php endif; ?>

    <h3>Volume Tersedia:</h3>
    <?php if ($vols->num_rows > 0): ?>
        <ul>
            <?php while ($v = $vols->fetch_assoc()): ?>
                <li class="volume">
                    <a href="novel/read.php?id=<?= $novel_id ?>&volume=<?= $v['volume_number'] ?>">
                        📖 Baca Volume <?= $v['volume_number'] ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>Belum ada volume tersedia.</p>
    <?php endif; ?>

    <?php if (isUser()): ?>
        <h3>Beri Rating:</h3>
        <form method="post" action="submit_rating.php">
            <input type="hidden" name="novel_id" value="<?= $novel_id ?>">
            <select name="rating" required>
                <option value="">Pilih rating</option>
                <option value="5">5 - Sangat Bagus</option>
                <option value="4">4 - Bagus</option>
                <option value="3">3 - Cukup</option>
                <option value="2">2 - Kurang</option>
                <option value="1">1 - Buruk</option>
            </select>
            <button type="submit">Kirim</button>
        </form>

        <h3>Tambahkan Komentar:</h3>
        <form method="post" action="submit_comment.php">
            <input type="hidden" name="novel_id" value="<?= $novel_id ?>">
            <textarea name="comment" rows="4" required placeholder="Tulis komentarmu di sini..."></textarea>
            <button type="submit">Kirim Komentar</button>
        </form>
    <?php else: ?>
        <p><a href="user/login.php"><b>Login</b></a> untuk memberi komentar dan rating.</p>
    <?php endif; ?>

    <h3>Komentar:</h3>
    <?php if ($comments->num_rows > 0): ?>
        <?php while ($c = $comments->fetch_assoc()): ?>
            <div class="comment">
                <strong><?= htmlspecialchars($c['username']) ?></strong>
                <em><?= $c['created_at'] ?></em><br>
                <?= nl2br(htmlspecialchars($c['comment'])) ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Belum ada komentar.</p>
    <?php endif; ?>

    <h3>👑 Top Komentator Minggu Ini:</h3>
    <?php if ($top_commentators->num_rows > 0): ?>
        <ul>
            <?php while ($tc = $top_commentators->fetch_assoc()): ?>
                <li><strong><?= htmlspecialchars($tc['username']) ?></strong> (<?= $tc['jumlah_komentar'] ?> komentar)</li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>Belum ada komentar minggu ini.</p>
    <?php endif; ?>

    <a href="#" class="back-btn" style="cursor:pointer;" onclick="window.history.go(-1); return false;">Kembali ke Beranda</a>
</div>

</body>
</html>