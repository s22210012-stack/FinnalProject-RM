<?php
include '../config/database.php';

$name  = $_POST['name'];
$type  = $_POST['type'];
$value = $_POST['value'];
$description = $_POST['description'];

// Query yang benar
$sql = "INSERT INTO assets (name, type, value_rp, description)
        VALUES ('$name', '$type', '$value', '$description')";

if (!$conn->query($sql)) {
    die("Error: " . $conn->error);
}

header("Location: ../pages/assets.php");
?>