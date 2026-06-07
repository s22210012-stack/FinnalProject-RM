<?php
session_start();

// 🔐 USER HARDCODE
$username_benar = "HashMICRO";
$password_benar = "12345";

$username = $_POST['username'];
$password = $_POST['password'];

if($username === $username_benar && $password === $password_benar){
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: pages/dashboard.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}