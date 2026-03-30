<?php
require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID novel tidak valid.");
}

$novel_id = intval($_GET['id']);

// Ambil data novel dan uploader
$stmt = $conn->prepare("SELECT n.*, u.username AS uploader FROM novels n
                        LEFT JOIN users u ON n.created_by = u.id
                        WHERE n.id = ?");
$stmt->bind_param("i", $novel_id);
$stmt->execute();
$novel_result = $stmt->get_result();
$novel = $novel_result->fetch_assoc();
$stmt->close();

if (!$novel) {
    die("Novel tidak ditemukan.");
}

// Ambil daftar volume
$stmt = $conn->prepare("SELECT * FROM volumes WHERE novel_id = ? ORDER BY volume_number ASC");
$stmt->bind_param("i", $novel_id);
$stmt->execute();
$volumes = $stmt->get_result();
$total_volume = $volumes->num_rows;
$stmt->close();

$cover_path = (!empty($novel['cover_image']) && file_exists('../' . $novel['cover_image']))
    ? '../' . $novel['cover_image']
    : '../assets/images/no_cover.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($novel['title']) ?> - Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/detail.css">
</head>
<body>

<div class="container">
    <div class="novel-header">
        <img src="<?= htmlspecialchars($cover_path) ?>" alt="Cover" class="cover">
        <div class="info">
            <h1><?= htmlspecialchars($novel['title']) ?></h1>
            <p><strong>Penulis:</strong> <?= htmlspecialchars($novel['author'] ?: 'Tidak diketahui') ?></p>
            <p><strong>Ilustrator:</strong> <?= htmlspecialchars($novel['illustrator'] ?? '-') ?></p>
            <p><strong>Uploader:</strong> <?= htmlspecialchars($novel['uploader'] ?: 'Admin') ?></p>
            <p><strong>Jumlah Volume:</strong> <?= $total_volume ?></p>
        </div>
    </div>

    <div class="description">
        <h2>Deskripsi</h2>
        <p><?= nl2br(htmlspecialchars($novel['description'])) ?></p>
    </div>

    <div class="volumes">
        <h2>Daftar Volume</h2>
        <?php if ($total_volume > 0): ?>
            <ul class="volume-list">
                <?php while ($vol = $volumes->fetch_assoc()): ?>
                    <li>
                        📘 Volume <?= (int)$vol['volume_number'] ?> 
                        <a href="../<?= htmlspecialchars($vol['pdf_path']) ?>" target="_blank">Unduh PDF</a>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>Belum ada volume yang diunggah.</p>
        <?php endif; ?>
    </div>

    <div class="btn-wrapper">
        <a href="dashboard.php" class="back">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
