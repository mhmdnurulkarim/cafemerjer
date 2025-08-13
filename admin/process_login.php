<?php
session_start();
include_once '../includes/db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM Kasir WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit;
    } else {
        header('Location: login.php?error=true');
    }
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: ../index.php');
    exit;
}
