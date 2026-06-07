<?php include '../config/database.php'; ?>



<!DOCTYPE html>
<html>
<head>
    <title>Input Threat</title>
    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<?php include '../layout/sidebar.php'; ?>

<div class="content">

    <h2>Input Threat</h2>

    <form method="POST" action="../process/save_threat.php">

        <label>Nama Threat</label>
        <input type="text" name="name" required>

        <label>Kategori</label>
        <select name="category" required>
            <option value="">-- Pilih --</option>
            <option value="Natural">Natural</option>
            <option value="Technical">Technical</option>
            <option value="Human">Human</option>
        </select>

        <label>Pilih Vulnerability</label>
        <select name="vulnerability_id" required>
            <option value="">-- Pilih Vulnerability --</option>
            <?php
            $vuln = $conn->query("SELECT * FROM vulnerabilities");
            while ($v = $vuln->fetch_assoc()) {
                echo "<option value='{$v['id']}'>{$v['name']}</option>";
            }
            ?>
        </select>

        <label>Deskripsi</label>
        <textarea name="description"></textarea>

        <!-- TAMBAHAN -->
        <label>Frekuensi</label>
        <select name="frequency" required>
            <option value="">-- Pilih --</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>

        <label>Likelihood (1-5)</label>
        <select name="likelihood" id="likelihood" required>
            <option value="">-- Pilih --</option>
            <?php for($i=1;$i<=5;$i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label>Impact (1-5)</label>
        <select name="impact" id="impact" required>
            <option value="">-- Pilih --</option>
            <?php for($i=1;$i<=5;$i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label>Risk Score</label>
        <input type="text" id="score" readonly>

        <button type="submit">Simpan</button>
    </form>

    <h2>Daftar Threat</h2>

    <table>
        <!-- HEADER -->
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Vulnerability</th>
    <th>Deskripsi</th>
    <th>Frekuensi</th>
    <th>Likelihood</th>
    <th>Impact</th>
    <th>Score</th>
    <th>Aksi</th> <!-- TAMBAHAN -->
</tr>

<?php
$no = 1;
$query = "
    SELECT t.*, v.name as vuln_name 
    FROM threats t
    JOIN vulnerabilities v ON t.vulnerability_id = v.id
";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$no}</td>
        <td>{$row['name']}</td>
        <td>{$row['category']}</td>
        <td>{$row['vuln_name']}</td>
        <td>{$row['description']}</td>
        <td>{$row['frequency']}</td>
        <td>{$row['likelihood']}</td>
        <td>{$row['impact']}</td>
        <td>{$row['score']}</td>
        <td>
            <a href='edit_threat.php?id={$row['id']}' class='btn-edit'>Edit</a>
            <a href='../process/delete_threat.php?id={$row['id']}'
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

    <!-- MATRIX -->
    <?php
    $threatsMatrix = $conn->query("SELECT * FROM threats");

    $riskMatrix = [];

    for ($l = 1; $l <= 5; $l++) {
        for ($i = 1; $i <= 5; $i++) {
            $riskMatrix[$l][$i] = 0;
        }
    }

    while($t = $threatsMatrix->fetch_assoc()){
        $l = (int)($t['likelihood'] ?? 0);
        $i = (int)($t['impact'] ?? 0);

        if($l >= 1 && $l <= 5 && $i >= 1 && $i <= 5){
            $riskMatrix[$l][$i]++;
        }
    }
 ?>

    <h2>Risk Matrix (Likelihood × Impact)</h2>

    <table border="1" cellpadding="10" style="text-align:center;">
        <tr>
            <th>Likelihood \ Impact</th>
            <?php for($i=1; $i<=5; $i++): ?>
                <th><?= $i ?></th>
            <?php endfor; ?>
        </tr>

        <?php for($l=5; $l>=1; $l--): ?>
        <tr>
            <th><?= $l ?></th>

            <?php for($i=1; $i<=5; $i++): 
                $value = $riskMatrix[$l][$i];
                $score = $l * $i;

                if($score >= 20){
                    $color = "#000000";
                } elseif($score >= 15){
                    $color = "#e31313";
                } elseif($score >= 8){
                    $color = "#f1c216";
                } else {
                    $color = "#3ccf2f";
                }
            ?>
                <td style="background: <?= $color ?>; color:white;">
                    <?= $value > 0 ? $value : '' ?>
                </td>
            <?php endfor; ?>
        </tr>
        <?php endfor; ?>
    </table>

</div>

<!-- AUTO SCORE -->
<script>
const l = document.getElementById("likelihood");
const i = document.getElementById("impact");
const s = document.getElementById("score");

function hitung(){
    s.value = (parseInt(l.value)||0) * (parseInt(i.value)||0);
}

l.onchange = hitung;
i.onchange = hitung;
</script>

</body>
</html>