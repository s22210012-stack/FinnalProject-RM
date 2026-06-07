<?php
include __DIR__ . '/../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Matriks Vulnerability vs Threat</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../layout/sidebar.php'; ?>

<?php
// =======================
// AMBIL DATA
// =======================
$vulns   = $conn->query("SELECT * FROM vulnerabilities");
$threats = $conn->query("SELECT * FROM threats");
$assets  = $conn->query("SELECT * FROM assets");

// matrix asset-vuln
$matrixAV = [];
$resAV = $conn->query("SELECT vulnerability_id, asset_id, value FROM matrix_asset_vuln");
if ($resAV) {
    while ($r = $resAV->fetch_assoc()) {
        $matrixAV[$r['vulnerability_id']][$r['asset_id']] = (int)$r['value'];
    }
}

// matrix vuln-threat
$matrixData = [];
$res = $conn->query("SELECT vulnerability_id, threat_id, value FROM matrix_vuln_threat");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $matrixData[$r['vulnerability_id']][$r['threat_id']] = (int)$r['value'];
    }
}

// nama vulnerability
$vulnNames = [];
if ($vulns) {
    $vulns->data_seek(0);
    while($v = $vulns->fetch_assoc()){
        $vulnNames[$v['id']] = $v['name'];
    }
}

// =======================
// HITUNG IMPACT VULN
// =======================
$impactVuln = [];
if ($vulns) {
    $vulns->data_seek(0);

    while($v = $vulns->fetch_assoc()){

        $totalImpact = 0;

        if ($assets) {
            $assets->data_seek(0);
            while($a = $assets->fetch_assoc()){
                $av = $matrixAV[$v['id']][$a['id']] ?? 0;
                $assetValue = (int)($a['value_rp'] ?? 0);

                $totalImpact += ($av * $assetValue);
            }
        }

        $impactVuln[$v['id']] = $totalImpact;
    }
}

// =======================
// HITUNG IMPACT THREAT
// =======================
$impactThreat = [];

if ($threats) {
    $threats->data_seek(0);
    while($t = $threats->fetch_assoc()){

        $totalThreat = 0;

        foreach($impactVuln as $vid => $impact){
            $value = $matrixData[$vid][$t['id']] ?? 0;
            $totalThreat += ($value * $impact);
        }

        $impactThreat[$t['id']] = $totalThreat;
    }
}
?>

<div class="content">
<div class="card">

<h2>Matriks Vulnerability vs Threat</h2>

<form method="POST" action="save_matrix_vuln_threat.php">

<table class="matrix-table">
    <thead>
        <tr>
            <th>Threat \ Vulnerability</th>

            <?php foreach($impactVuln as $vid => $impact): ?>
                <th>
                    <?= htmlspecialchars($vulnNames[$vid] ?? 'Unknown') ?><br>
                    Rp <?= number_format($impact) ?>
                </th>
            <?php endforeach; ?>

            <th>Total value</th>
        </tr>
    </thead>

    <tbody>
    <?php
    if ($threats) {
        $threats->data_seek(0);

        while($t = $threats->fetch_assoc()):
            $totalRisk = 0;
    ?>
        <tr>
            <td><?= htmlspecialchars($t['name']) ?></td>

            <?php foreach($impactVuln as $vid => $impact): 
                $value = $matrixData[$vid][$t['id']] ?? 0;

                $risk = $value * $impact;
                $totalRisk += $risk;
            ?>
                <td>
                    <select name="value[<?= $vid ?>][<?= $t['id'] ?>]">
                        <option value="0" <?= $value==0?'selected':'' ?>>0</option>
                        <option value="1" <?= $value==1?'selected':'' ?>>1</option>
                        <option value="2" <?= $value==2?'selected':'' ?>>2</option>
                        <option value="3" <?= $value==3?'selected':'' ?>>3</option>
                    </select>
                </td>
            <?php endforeach; ?>

            <td><b>Rp <?= number_format($totalRisk) ?></b></td>
        </tr>
    <?php 
        endwhile;
    } 
    ?>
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