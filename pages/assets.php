<?php include '../config/database.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Asset</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include '../layout/Sidebar.php'; ?>

<div class="content">
    <h2>Input Asset</h2>

<div class="form-container">
<form method="POST" action="../process/save_asset.php">

    <label>Nama Asset</label>
    <input type="text" name="name" required>

    <label>Tipe Asset</label>
    <select name="type" required>
        <option value="">-- Pilih --</option>
        <option value="Tangible">Tangible</option>
        <option value="Intangible">Intangible</option>
    </select>

    <label>Nilai Asset (Rp)</label>
    <input type="number" name="value" required>

    <label>Deskripsi</label>
    <textarea name="description"></textarea>

    <button type="submit">Simpan</button>

</form>
</div>

<h2>Daftar Asset</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Asset</th>
        <th>Tipe Asset</th>
        <th>Nilai Asset</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM assets ORDER BY id DESC");
$no = 1;

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>$no</td>
        <td>{$row['name']}</td>
        <td>{$row['type']}</td>
        <td>Rp ".number_format($row['value_rp'])."</td>
        <td>{$row['description']}</td>
        <td>
            <a href='edit_asset.php?id={$row['id']}' class='btn-edit'>Edit</a>
            <a href='../process/delete_asset.php?id={$row['id']}' 
               class='btn-delete' 
               onclick='return confirm(\"Yakin hapus?\")'>
               Hapus
            </a>
        </td>
    </tr>";
    $no++;
}
?>

</table>

</body>
</html>