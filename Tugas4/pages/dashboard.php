<?php
require_once __DIR__ . '/../config/database.php';
$conn   = getConnection();
$result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Projects</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 30px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { margin-bottom: 20px; color: #333; }
        .btn-tambah { display: inline-block; background: #28a745; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-bottom: 20px; }
        .btn-tambah:hover { background: #218838; }
        .btn-kembali { display: inline-block; background: #6c757d; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-bottom: 20px; margin-left: 10px;}
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #343a40; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .btn-edit { background: #007bff; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-edit:hover { background: #0056b3; }
        .btn-hapus { background: #dc3545; color: white; padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer; font-size: 13px; }
        .btn-hapus:hover { background: #c82333; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; }
        .empty { text-align: center; color: #999; padding: 30px; }
    </style>
</head>
<body>
<div class="container">
    <h1>📁 Daftar Projects</h1>

    <?php
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] === 'tambah_berhasil') {
            echo '<div class="alert-success">✅ Project berhasil ditambahkan!</div>';
        } elseif ($_GET['pesan'] === 'edit_berhasil') {
            echo '<div class="alert-success">✅ Project berhasil diupdate!</div>';
        } elseif ($_GET['pesan'] === 'hapus_berhasil') {
            echo '<div class="alert-success">✅ Project berhasil dihapus!</div>';
        }
    }
    ?>

    <a href="tambah.php" class="btn-tambah">+ Tambah Project</a>
    <a href="../index.php" class="btn-kembali">Lihat Portofolio</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Edit</a>
                        <form method="POST" action="proses_hapus.php" style="display:inline" onsubmit="return confirm('Yakin hapus project ini?')">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn-hapus">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="empty">Belum ada data project</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>