<?php
include '../config/database.php';

// ambil data dari form
$name = $_POST['name'];
$category = $_POST['category'];
$vulnerability_id = $_POST['vulnerability_id'];
$description = $_POST['description'];
$likelihood = $_POST['likelihood'];
$impact     = $_POST['impact'];
$frequency  = $_POST['frequency'];

// hitung score
$score = $likelihood * $impact;

// jalankan query (cukup 1 kali saja)
$query = "INSERT INTO threats 
(name, category, vulnerability_id, description, frequency, likelihood, impact, score)
VALUES 
('$name','$category','$vulnerability_id','$description','$frequency','$likelihood','$impact','$score')";


if ($conn->query($query)) {
    header("Location: ../pages/threat.php?status=success");
} else {
    header("Location: ../pages/threat.php?status=error");
}
exit;

?>