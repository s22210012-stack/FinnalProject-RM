<?php
include '../config/database.php';

$id = $_POST['id'];
$name = $_POST['name'];
$type = $_POST['type'];
$value = $_POST['value_rp'];
$description = $_POST['description'];

$conn->query("UPDATE assets SET 
    name='$name',
    type='$type',
    value_rp='$value',
    description='$description'
    WHERE id='$id'
");

header("Location: ../pages/assets.php?status=updated");
exit;
?>