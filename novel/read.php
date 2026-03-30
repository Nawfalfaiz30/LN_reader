<?php
require_once '../includes/db.php';

$novel_id = intval($_GET['id'] ?? 0);
$volume_number = intval($_GET['volume'] ?? 0);

// Ambil judul novel
$stmt = $conn->prepare("SELECT title FROM novels WHERE id = ?");
$stmt->bind_param("i", $novel_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$novel_title = $row ? $row['title'] : 'Judul Tidak Ditemukan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($novel_title) ?> - Volume <?= $volume_number ?></title>
    <link rel="stylesheet" href="../assets/css/read.css">
</head>
<body>

<div class="top-bar">
    <h1><?= htmlspecialchars($novel_title) ?> - Volume <?= $volume_number ?></h1>
    <a href="#" class="back-btn" style="cursor:pointer;" onclick="window.history.go(-1); return false;">Kembali ke  Detail Novel</a>
</div>

<iframe src="view_pdf.php?id=<?= $novel_id ?>&volume=<?= $volume_number ?>"></iframe>

</body>
</html>
