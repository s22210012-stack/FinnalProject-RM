<?php
include __DIR__ . '/../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Matriks Asset vs Vulnerability</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../layout/Sidebar.php'; ?>

<div class="content">
<div class="card">

<?php
// ==========================
// KODE LAMA KAMU (BIARKAN)
// ==========================

// ambil data
$vulns   = $conn->query("SELECT * FROM vulnerabilities");
$assets  = $conn->query("SELECT * FROM assets");

// ambil matrix
$matrixData = [];
$res = $conn->query("SELECT * FROM matrix_asset_vuln");

if ($res) {
    while ($r = $res->fetch_assoc()) {
        $matrixData[$r['vulnerability_id']][$r['asset_id']] = (int)$r['value'];
    }
}
?>

<h2>Matriks Asset vs Vulnerability</h2>

<form method="POST" action="../process/save_matrix_asset_vuln.php">

<table class="matrix-table">
    <thead>
        <tr>
            <th>Vulnerability \ Asset</th>

            <?php foreach($assets as $a): ?>
                <th>
                    <?= htmlspecialchars($a['name']) ?><br>
                    Rp <?= number_format($a['value_rp'] ?? 0) ?>
                </th>
            <?php endforeach; ?>

            <!-- TAMBAHAN -->
            <th>Total value</th>
        </tr>
    </thead>

    <tbody>
    <?php
    $vulns->data_seek(0);

    while($v = $vulns->fetch_assoc()):
        $totalRisk = 0; // TAMBAHAN
    ?>
        <tr>
            <td><?= htmlspecialchars($v['name']) ?></td>

            <?php
            $assets->data_seek(0);

            while($a = $assets->fetch_assoc()):
                $value = $matrixData[$v['id']][$a['id']] ?? 0;

                // HITUNG RISK
                $assetValue = (int)($a['value_rp'] ?? 0);
                $risk = $value * $assetValue;
                $totalRisk += $risk;
            ?>
                <td>
                    <select name="value[<?= $v['id'] ?>][<?= $a['id'] ?>]">
                        <option value="0" <?= $value==0?'selected':'' ?>>0</option>
                        <option value="1" <?= $value==1?'selected':'' ?>>1</option>
                        <option value="2" <?= $value==2?'selected':'' ?>>2</option>
                        <option value="3" <?= $value==3?'selected':'' ?>>3</option>
                    </select>
                </td>
            <?php endwhile; ?>

            <!-- TOTAL RISK -->
            <td><b>Rp <?= number_format($totalRisk) ?></b></td>

        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<br>
<button type="submit" class="btn-save">💾 Simpan Matrix</button>

</form>

</div>
</div>

</body>
</html>

