<?php
include __DIR__ . '/../config/database.php';

if(isset($_POST['value'])){
    foreach($_POST['value'] as $threat_id => $controls){
        foreach($controls as $control_id => $value){

            $conn->query("
                INSERT INTO matrix_threat_control (threat_id, control_id, value)
                VALUES ($threat_id, $control_id, $value)
                ON DUPLICATE KEY UPDATE value = $value
            ");
        }
    }
}

header("Location: matrix_threat_control.php");
exit;