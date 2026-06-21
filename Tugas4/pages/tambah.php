<?php
require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        $error = 'Judul project tidak boleh kosong!';
    } else {
        $conn  = getConnection();
        $stmt = $conn->prepare("INSERT INTO projects (title, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $description);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: dashboard.php?pesan=tambah_berhasil");
            exit();
        } else {
            $error = 'Gagal menyimpan data, coba lagi!';
        }
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Project</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { margin-bottom: 25px; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #555; }
        input[type="text"], textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        textarea { height: 120px; resize: vertical; }
        .btn-simpan { background: #28a745; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; }
        .btn-batal { background: #6c757d; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none; font-size: 15px; margin-left: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <h1>➕ Tambah Project Baru</h1>
    <?php if ($error): ?>
        <div class="alert-error">❌ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="title">Judul Project *</label>
            <input type="text" id="title" name="title" placeholder="Contoh: Website Sekolah" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" placeholder="Deskripsi singkat project..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn-simpan">💾 Simpan</button>
        <a href="dashboard.php" class="btn-batal">Batal</a>
    </form>
</div>
</body>
</html>