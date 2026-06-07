<?php
include '../config/database.php';

$name = $_POST['name'];
$type = $_POST['type'];
$threat_id = $_POST['threat_id'];
$description = $_POST['description'];

$query = "INSERT INTO controls (name, type, threat_id, description)
          VALUES ('$name', '$type', '$threat_id', '$description')";

if ($conn->query($query)) {
    header("Location: ../pages/control.php");
} else {
    echo "Error: " . $conn->error;
}
?>