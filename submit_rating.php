<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireUser(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novel_id = isset($_POST['novel_id']) ? intval($_POST['novel_id']) : 0;
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $user_id = $_SESSION['user_id'];

    if ($novel_id > 0 && $rating >= 1 && $rating <= 5) {
        $check = $conn->prepare("SELECT id FROM ratings WHERE novel_id = ? AND user_id = ?");
        $check->bind_param("ii", $novel_id, $user_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE ratings SET rating = ?, created_at = NOW() WHERE novel_id = ? AND user_id = ?");
            $stmt->bind_param("iii", $rating, $novel_id, $user_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO ratings (novel_id, user_id, rating) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $novel_id, $user_id, $rating);
        }

        if ($stmt->execute()) {
            header("Location: novel_detail.php?id=$novel_id");
            exit;
        } else {
            die("Gagal menyimpan rating: " . $stmt->error);
        }

        $stmt->close();
        $check->close();
    } else {
        header("Location: novel_detail.php?id=$novel_id&error=rating_invalid");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
