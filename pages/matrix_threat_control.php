<?php
include __DIR__ . '/../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Matriks Threat vs Control</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<?php
// =======================
// AMBIL DATA
// =======================
$threats = $conn->query("SELECT * FROM threats");
$controls = $conn->query("SELECT * FROM controls");

// matrix threat-control
$matrixData = [];
$res = $conn->query("SELECT threat_id, control_id, value FROM matrix_threat_control");
while ($r = $res->fetch_assoc()) {
    $matrixData[$r['threat_id']][$r['control_id']] = (int)$r['value'];
}

// =======================
// HITUNG IMPACT VULN
// =======================
$vulns = $conn->query("SELECT * FROM vulnerabilities");
$assets = $conn->query("SELECT * FROM assets");

$matrixAV = [];
$resAV = $conn->query("SELECT * FROM matrix_asset_vuln");
while ($r = $resAV->fetch_assoc()) {
    $matrixAV[$r['vulnerability_id']][$r['asset_id']] = (int)$r['value'];
}

$impactVuln = [];
$vulns->data_seek(0);

while($v = $vulns->fetch_assoc()){
    $totalImpact = 0;

    $assets->data_seek(0);
    while($a = $assets->fetch_assoc()){
        $av = $matrixAV[$v['id']][$a['id']] ?? 0;
        $assetValue = (int)($a['value_rp'] ?? 0);

        $totalImpact += ($av * $assetValue);
    }

    $impactVuln[$v['id']] = $totalImpact;
}

// =======================
// HITUNG IMPACT THREAT
// =======================
$matrixVT = [];
$resVT = $conn->query("SELECT * FROM matrix_vuln_threat");
while ($r = $resVT->fetch_assoc()) {
    $matrixVT[$r['vulnerability_id']][$r['threat_id']] = (int)$r['value'];
}

$impactThreat = [];

$threats->data_seek(0);
while ($t = $threats->fetch_assoc()) {
    $totalRisk = 0;

    foreach ($impactVuln as $vid => $impact) {
        $vt = $matrixVT[$vid][$t['id']] ?? 0;
        $totalRisk += ($impact * $vt);
    }

    $impactThreat[$t['id']] = $totalRisk;
}
?>

<div class="content">
<div class="card">

<h2>Matriks Threat vs Control</h2>

<form method="POST" action="save_matrix_threat_control.php">

<table class="matrix-table">
    <thead>
        <tr>
            <th>Control/Threat</th>

            <?php
            $threats->data_seek(0);
            while($t = $threats->fetch_assoc()):
            ?>
                <th style="min-width:130px;">
                    <?= htmlspecialchars($t['name']) ?><br>
                    <small style="color:#ccc;">
                        Rp <?= number_format($impactThreat[$t['id']] ?? 0) ?>
                    </small>
                </th>
            <?php endwhile; ?>

            <th>Total value</th>
        </tr>
    </thead>

    <tbody>
    <?php
    $controls->data_seek(0);

    while($c = $controls->fetch_assoc()):
        $totalReduction = 0;
    ?>
    <tr>
        <td><?= htmlspecialchars($c['name']) ?></td>

        <?php
        $threats->data_seek(0);
        while($t = $threats->fetch_assoc()):

            $value = $matrixData[$t['id']][$c['id']] ?? 0;
            $reduction = ($impactThreat[$t['id']] ?? 0) * $value;
            $totalReduction += $reduction;
        ?>
            <td>
                <select name="value[<?= $t['id'] ?>][<?= $c['id'] ?>]">
                    <option value="0" <?= $value==0?'selected':'' ?>>0</option>
                    <option value="1" <?= $value==1?'selected':'' ?>>1</option>
                    <option value="2" <?= $value==2?'selected':'' ?>>2</option>
                    <option value="3" <?= $value==3?'selected':'' ?>>3</option>
                </select>
            </td>
        <?php endwhile; ?>

        <td><b>Rp <?= number_format($totalReduction) ?></b></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<br>
<button type="submit" class="btn-save">💾 Simpan Matrix</button>

</form>

</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

</body>
</html>