<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

if (!isset($_GET['novel_id']) || !is_numeric($_GET['novel_id'])) {
    die("ID novel tidak valid.");
}

$novel_id = intval($_GET['novel_id']);

$stmt = $conn->prepare("SELECT title FROM novels WHERE id = ?");
$stmt->bind_param("i", $novel_id);
$stmt->execute();
$result = $stmt->get_result();
$novel = $result->fetch_assoc();
$stmt->close();

if (!$novel) {
    die("Novel tidak ditemukan.");
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $volume_number = intval($_POST['volume_number']);
    $pdf = $_FILES['pdf'];

    if ($pdf['error'] === 0) {
        $ext = strtolower(pathinfo($pdf['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $errors[] = "Hanya file PDF yang diperbolehkan.";
        } else {
            $filename = 'uploads/vol_' . $novel_id . '_' . $volume_number . '_' . time() . '.pdf';
            $dest = '../' . $filename;

            if (!move_uploaded_file($pdf['tmp_name'], $dest)) {
                $errors[] = "Gagal mengunggah file PDF.";
            }
        }
    } else {
        $errors[] = "File PDF wajib diunggah.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO volumes (novel_id, volume_number, pdf_path) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $novel_id, $volume_number, $filename);
        if ($stmt->execute()) {
            $success = "Volume berhasil ditambahkan.";
        } else {
            $errors[] = "Gagal menyimpan ke database: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Volume - <?= htmlspecialchars($novel['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/upload_volume.css"> </head>
<body>

<div class="container">
    <h2>Tambah Volume: <?= htmlspecialchars($novel['title']) ?></h2>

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

    <form action="" method="post" enctype="multipart/form-data">
        <label for="volume_number">Volume Ke-:</label>
        <input type="number" name="volume_number" id="volume_number" min="1" required>

        <label for="pdf">File PDF:</label>
        <input type="file" name="pdf" id="pdf" accept=".pdf" required>

        <button type="submit">Upload Volume</button>
    </form>

    <a class="back-link" href="dashboard.php">Kembali ke Dashboard</a>
</div>

</body>
</html>
