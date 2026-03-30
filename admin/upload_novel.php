<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $illustrator = trim($_POST['illustrator']);
    $description = trim($_POST['description']);
    $cover = $_FILES['cover'];

    if (empty($title) || empty($description)) {
        $errors[] = "Judul dan deskripsi wajib diisi.";
    }

    // Cek duplikat judul
    $stmt = $conn->prepare("SELECT COUNT(*) FROM novels WHERE title = ?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $stmt->bind_result($existing);
    $stmt->fetch();
    $stmt->close();

    if ($existing > 0) {
        $errors[] = "Judul novel sudah ada. Gunakan judul lain.";
    }

    $filename = '';
    if ($cover['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($cover['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = "Format cover tidak didukung. Gunakan JPG, JPEG, atau PNG.";
        } elseif (!getimagesize($cover['tmp_name'])) {
            $errors[] = "File yang diunggah bukan gambar valid.";
        } else {
            if (!is_dir('../assets/images')) {
                mkdir('../assets/images', 0777, true);
            }
            $filename = 'assets/images/cover_' . time() . '.' . $ext;
            $dest = '../' . $filename;

            if (!move_uploaded_file($cover['tmp_name'], $dest)) {
                $errors[] = "Gagal mengunggah gambar.";
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO novels (title, author, illustrator, description, cover_image, created_by)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssssi", $title, $author, $illustrator, $description, $filename, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $success = "Novel berhasil ditambahkan.";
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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tambah Light Novel</title>
    <link rel="stylesheet" href="../assets/css/upload_novel.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <h2>Tambah Light Novel</h2>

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

    <form method="post" enctype="multipart/form-data">
        <label for="title">Judul</label>
        <input type="text" name="title" id="title" required>

        <label for="author">Penulis</label>
        <input type="text" name="author" id="author">

        <label for="illustrator">Ilustrator</label>
        <input type="text" name="illustrator" id="illustrator">

        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="5" required></textarea>

        <label for="cover">Upload Cover (JPG/PNG)</label>
        <input type="file" name="cover" id="cover" accept=".jpg,.jpeg,.png">

        <div class="btn-wrapper">
            <button type="submit">Tambah Novel</button>
        </div>
    </form>

    <div class="btn-wrapper">
        <a href="dashboard.php" class="back">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
