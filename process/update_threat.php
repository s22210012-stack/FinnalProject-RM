<?php
include '../config/database.php';

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$description = $_POST['description'];

$conn->query("UPDATE threats SET 
    name='$name',
    category='$category',
    description='$description'
    WHERE id='$id'
");

header("Location: ../pages/threat.php?status=updated");
exit;