<?php
include __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['value'])) {
        die("Data tidak dikirim!");
    }

    foreach ($_POST['value'] as $vuln_id => $assets) {
        foreach ($assets as $asset_id => $value) {

            $vuln_id  = (int)$vuln_id;
            $asset_id = (int)$asset_id;
            $value    = (int)$value;

            // cek apakah sudah ada
            $check = $conn->query("
                SELECT id FROM matrix_asset_vuln 
                WHERE vulnerability_id=$vuln_id AND asset_id=$asset_id
            ");

            if ($check->num_rows > 0) {
                // update
                $conn->query("
                    UPDATE matrix_asset_vuln 
                    SET value=$value 
                    WHERE vulnerability_id=$vuln_id AND asset_id=$asset_id
                ");
            } else {
                // insert
                $conn->query("
                    INSERT INTO matrix_asset_vuln (vulnerability_id, asset_id, value)
                    VALUES ($vuln_id, $asset_id, $value)
                ");
            }
        }
    }

    // redirect balik (INI PENTING)
    header("Location: matrix_asset_vuln.php");
    exit;
}