<?php include '../config/database.php'; ?>


<!DOCTYPE html>
<html>
<head>
    <title>Input Control</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../layout/sidebar.php'; ?>

<div class="content">

    <h2>Input Control</h2>

    <form method="POST" action="../process/save_control.php">

        <label>Nama Control</label>
        <input type="text" name="name" required>

        <label>Tipe Control</label>
        <select name="type" required>
            <option value="">-- Pilih --</option>
            <option value="Preventive">Preventive</option>
            <option value="Detective">Detective</option>
            <option value="Corrective">Corrective</option>
        </select>

        <label>Pilih Threat</label>
        <select name="threat_id" required>
            <option value="">-- Pilih Threat --</option>
            <?php
            $threats = $conn->query("SELECT * FROM threats");
            while ($t = $threats->fetch_assoc()) {
                echo "<option value='{$t['id']}'>{$t['name']}</option>";
            }
            ?>
        </select>

        <label>Deskripsi</label>
        <textarea name="description"></textarea>

        <button type="submit">Simpan</button>
    </form>

    <h2>Daftar Control</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Tipe</th>
        <th>Threat</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $query = "
        SELECT c.*, t.name as threat_name
        FROM controls c
        JOIN threats t ON c.threat_id = t.id
    ";
    $result = $conn->query($query);

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$no}</td>
            <td>{$row['name']}</td>
            <td>{$row['type']}</td>
            <td>{$row['threat_name']}</td>
            <td>{$row['description']}</td>

            <!-- TAMBAHAN AKSI -->
            <td>
                <a href='edit_control.php?id={$row['id']}' class='btn-edit'>Edit</a>
                <a href='delete_control.php?id={$row['id']}' 
                   class='btn-delete'
                   onclick=\"return confirm('Yakin ingin hapus data ini?')\">
                   Hapus
                </a>
            </td>
        </tr>";
        $no++;
    }
    ?>
</table>

</div>

</body>
</html>