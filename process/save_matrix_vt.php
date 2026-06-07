<?php
include __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($_POST['value'] as $vuln_id => $threats) {
        foreach ($threats as $threat_id => $value) {

            $vuln_id = (int)$vuln_id;
            $threat_id = (int)$threat_id;
            $value = (int)$value;

            $check = $conn->query("
                SELECT id FROM matrix_vuln_threat 
                WHERE vulnerability_id=$vuln_id AND threat_id=$threat_id
            ");

            if ($check->num_rows > 0) {
                $conn->query("
                    UPDATE matrix_vuln_threat 
                    SET value=$value 
                    WHERE vulnerability_id=$vuln_id AND threat_id=$threat_id
                ");
            } else {
                $conn->query("
                    INSERT INTO matrix_vuln_threat (vulnerability_id, threat_id, value)
                    VALUES ($vuln_id, $threat_id, $value)
                ");
            }
        }
    }

    header("Location: ../pages/matrix_vuln_threat.php");
    exit;
}