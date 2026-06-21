<?php
require_once __DIR__ . '/../config/database.php';
$conn = getConnection();

$id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result  = $stmt->get_result();
$project = $result->fetch_assoc();

if (!$project) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        $error = 'Judul project tidak boleh kosong!';
    } else {
        $stmt = $conn->prepare("UPDATE projects SET title = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $description, $id);

        if ($stmt->execute()) {
            header("Location: dashboard.php?pesan=edit_berhasil");
            exit();
        } else {
            $error = 'Gagal mengupdate data, coba lagi!';
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { margin-bottom: 25px; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #555; }
        input[type="text"], textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        textarea { height: 120px; resize: vertical; }
        .btn-update { background: #007bff; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; }
        .btn-batal { background: #6c757d; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none; font-size: 15px; margin-left: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <h1>✏️ Edit Project</h1>
    <?php if ($error): ?>
        <div class="alert-error">❌ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="title">Judul Project *</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? $project['title']) ?>">
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description"><?= htmlspecialchars($_POST['description'] ?? $project['description']) ?></textarea>
        </div>
        <button type="submit" class="btn-update">💾 Update</button>
        <a href="dashboard.php" class="btn-batal">Batal</a>
    </form>
</div>
</body>
</html>