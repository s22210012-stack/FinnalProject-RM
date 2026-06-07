<?php
include '../config/database.php';

$id = $_GET['id'];

$conn->query("DELETE FROM assets WHERE id='$id'");

header("Location: ../pages/assets.php");
exit;
?>