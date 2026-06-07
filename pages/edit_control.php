<?php
include '../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = $conn->query("SELECT * FROM assets WHERE id='$id'")->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Asset</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include '../layout/sidebar.php'; ?>

<div class="content">

    <!-- HEADER -->
    <div class="top-bar">
        <a href="assets.php" class="btn-back-icon">←</a>
        <h2>Edit Asset</h2>
    </div>

    <!-- CARD -->
    <div class="card">

        <form method="POST" action="../process/update_asset.php">

            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <!-- NAMA -->
            <label>Nama Asset</label>
            <input type="text" name="name" value="<?= $data['name'] ?>" required>

            <!-- TIPE -->
            <label>Tipe Asset</label>
            <select name="type" required>
                <option value="Tangible" <?= $data['type']=="Tangible"?'selected':'' ?>>Tangible</option>
                <option value="Intangible" <?= $data['type']=="Intangible"?'selected':'' ?>>Intangible</option>
            </select>

            <!-- NILAI -->
            <label>Nilai Asset (Rp)</label>
            <input type="number" name="value_rp" value="<?= $data['value_rp'] ?>" required>

            <!-- DESKRIPSI -->
            <label>Deskripsi</label>
            <textarea name="description"><?= $data['description'] ?></textarea>

            <!-- BUTTON -->
            <button type="submit" class="btn-save">Update</button>

        </form>

    </div>

</div>

</body>
</html>