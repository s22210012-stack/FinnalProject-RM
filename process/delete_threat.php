<?php
include '../config/database.php';

$id = $_GET['id'];

// hapus relasi matrix (WAJIB supaya tidak error)
$conn->query("DELETE FROM matrix_vuln_threat WHERE threat_id='$id'");
$conn->query("DELETE FROM matrix_threat_control WHERE threat_id='$id'");

// hapus data utama
$conn->query("DELETE FROM threats WHERE id='$id'");

header("Location: ../pages/threat.php?status=deleted");
exit;