<?php
include __DIR__ . '/../config/database.php';

if(isset($_POST['value'])){
    foreach($_POST['value'] as $vuln_id => $threats){
        foreach($threats as $threat_id => $value){

            $vuln_id = (int)$vuln_id;
            $threat_id = (int)$threat_id;
            $value = (int)$value;

            $conn->query("
                INSERT INTO matrix_vuln_threat (vulnerability_id, threat_id, value)
                VALUES ($vuln_id, $threat_id, $value)
                ON DUPLICATE KEY UPDATE value = $value
            ");
        }
    }
}

header("Location: matrix_vuln_threat.php");
exit;