<?php
include __DIR__ . '/../config/database.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = (int)$_GET['id'];

$data = $conn->query("SELECT * FROM threats WHERE id=$id")->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Threat</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<div class="content">

    <div class="container-main">

        <div class="top-bar">
            <a href="threat.php" class="btn-back-icon">←</a>
            <h2>Edit Threat</h2>
        </div>

        <form method="POST" action="../process/update_threat.php">

            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <label>Nama Threat</label>
            <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>

            <label>Kategori</label>
            <input type="text" name="category" value="<?= htmlspecialchars($data['category']) ?>">

            <label>Deskripsi</label>
            <textarea name="description"><?= htmlspecialchars($data['description']) ?></textarea>

            <button type="submit" class="btn-save">Update</button>

        </form>

    </div>
</div>

</body>
</html>