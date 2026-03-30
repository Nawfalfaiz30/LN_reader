<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireUser(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novel_id = isset($_POST['novel_id']) ? intval($_POST['novel_id']) : 0;
    $user_id = $_SESSION['user_id'];
    $comment = trim($_POST['comment']);

    if ($novel_id > 0 && !empty($comment)) {
        $stmt = $conn->prepare("INSERT INTO comments (novel_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $novel_id, $user_id, $comment);

        if ($stmt->execute()) {
            header("Location: novel_detail.php?id=$novel_id");
            exit;
        } else {
            die("Gagal menyimpan komentar: " . $stmt->error);
        }
        $stmt->close();
    } else {
        header("Location: novel_detail.php?id=$novel_id&error=1");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
