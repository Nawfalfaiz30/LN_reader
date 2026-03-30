<?php
require_once '../includes/db.php';

if (!isset($_GET['id']) || !isset($_GET['volume'])) {
    http_response_code(400);
    die("Parameter tidak lengkap.");
}

$novel_id = intval($_GET['id']);
$volume_number = intval($_GET['volume']);

$stmt = $conn->prepare("SELECT pdf_path FROM volumes WHERE novel_id = ? AND volume_number = ?");
$stmt->bind_param("ii", $novel_id, $volume_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    die("Volume tidak ditemukan.");
}

$row = $result->fetch_assoc();
$relative_path = $row['pdf_path'];
$absolute_path = realpath('../' . $relative_path);
header("content-type: application/pdf");
    readfile($absolute_path);
    exit;