<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (!isUser()) {
    header("Location: user/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novel_id = isset($_POST['novel_id']) ? intval($_POST['novel_id']) : 0;
    $user_id = getUserID();
    $action = $_POST['favorite_action'];

    if ($novel_id <= 0) {
        die("ID novel tidak valid.");
    }

    if ($action === 'favorite') {
        // Tambahkan ke favorit
        $stmt = $conn->prepare("INSERT IGNORE INTO favorites (user_id, novel_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $novel_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'unfavorite') {
        // Hapus dari favorit
        $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND novel_id = ?");
        $stmt->bind_param("ii", $user_id, $novel_id);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect kembali ke detail novel
    header("Location: novel_detail.php?id=" . $novel_id);
    exit;
} else {
    die("Metode tidak valid.");
}
