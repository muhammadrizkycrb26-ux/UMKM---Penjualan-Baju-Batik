<?php
session_start();

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function isBuyer()
{
    return isset($_SESSION['role']) && $_SESSION['role'] == 'buyer';
}

function redirectIfNotLoggedIn()
{
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit();
    }
}

function redirectIfNotAdmin()
{
    if (!isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}
?>