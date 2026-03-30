<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($keyword)) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM novels WHERE title LIKE ?");
$searchTerm = '%' . $keyword . '%';
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil: <?= htmlspecialchars($keyword) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/search.css">
</head>
<body>

<header>
    <h2>Hasil Pencarian: "<?= htmlspecialchars($keyword) ?>"</h2>
</header>

<div class="container">
    <a href="index.php" class="back-link">Kembali</a>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($row['cover_image']) ?>" alt="Cover">
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                    <p><?= htmlspecialchars(mb_strimwidth($row['description'], 0, 160, '...')) ?></p>
                    <a href="novel_detail.php?id=<?= $row['id'] ?>" class="btn">Baca Sekarang</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-result">Tidak ditemukan novel dengan judul tersebut.</div>
    <?php endif; ?>
</div>

</body>
</html>
