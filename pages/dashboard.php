<?php
include __DIR__ . '/../config/auth.php';
include __DIR__ . '/../config/database.php';
include __DIR__ . '/../layout/sidebar.php';
?>

<link rel="stylesheet" href="../css/style.css">

<?php
// ===== TOTAL DATA =====
$totalAsset = $conn->query("SELECT COUNT(*) as total FROM assets")->fetch_assoc()['total'];
$totalVuln  = $conn->query("SELECT COUNT(*) as total FROM vulnerabilities")->fetch_assoc()['total'];
$totalThreat= $conn->query("SELECT COUNT(*) as total FROM threats")->fetch_assoc()['total'];
$totalControl = $conn->query("SELECT COUNT(*) as total FROM controls")->fetch_assoc()['total'];


// ===== TOTAL RISK (SAMA DENGAN ANALYSIS) =====
$queryRisk = "
    SELECT 
        SUM(COALESCE(vt.value,0) * COALESCE(av.value,0) * COALESCE(a.value_rp,0)) AS total_risk
    FROM matrix_vuln_threat vt
    LEFT JOIN matrix_asset_vuln av ON vt.vulnerability_id = av.vulnerability_id
    LEFT JOIN assets a ON av.asset_id = a.id
";

$resultRisk = $conn->query($queryRisk);
$totalRisk = 0;

if ($resultRisk && $row = $resultRisk->fetch_assoc()) {
    $totalRisk = $row['total_risk'] ?? 0;
}
?>


<div class="content">

<div class="top-header">

    <div class="user-box">
        👤 <?= $_SESSION['username'] ?? 'admin' ?>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>

</div>

    <h2>📊 Dashboard</h2>

    <div class="dashboard-grid">

        <div class="card-box asset">
            <h4>Total Asset</h4>
            <h2><?= $totalAsset ?></h2>
        </div>

        <div class="card-box vuln">
            <h4>Total Vulnerability</h4>
            <h2><?= $totalVuln ?></h2>
        </div>

        <div class="card-box threat">
            <h4>Total Threat</h4>
            <h2><?= $totalThreat ?></h2>
        </div>

        <div class="card-box control">
            <h4>Total Control</h4>
            <h2><?= $totalControl ?></h2>
        </div>

        <div class="card-box risk">
            <h4>Total Risk</h4>
            <h2>Rp <?= number_format($totalRisk, 0, ',', '.') ?></h2>
        </div>

    </div>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>