<?php
include __DIR__ . '/../config/database.php';

$id = $_GET['id'];

// Hapus data
$conn->query("DELETE FROM controls WHERE id=$id");

// Redirect kembali
header("Location: process/control.php");
exit;