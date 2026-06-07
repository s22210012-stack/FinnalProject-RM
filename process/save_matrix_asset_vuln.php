<?php
include __DIR__ . '/../config/database.php';

// ambil data dari form
$values = $_POST['value'] ?? [];

if (empty($values)) {
    die("Data kosong!");
}

// hapus semua data lama (biar tidak duplicate)
$conn->query("DELETE FROM matrix_asset_vuln");

// simpan ulang
foreach ($values as $vuln_id => $assets) {
    foreach ($assets as $asset_id => $val) {

        $vuln_id = (int)$vuln_id;
        $asset_id = (int)$asset_id;
        $val = (int)$val;

        $conn->query("
            INSERT INTO matrix_asset_vuln (vulnerability_id, asset_id, value)
            VALUES ($vuln_id, $asset_id, $val)
        ");
    }
}

// redirect balik
header("Location: ../pages/matrix_asset_vuln.php?status=success");
exit;