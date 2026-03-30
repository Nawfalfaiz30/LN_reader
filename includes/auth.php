<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserID() {
    return isLoggedIn() ? $_SESSION['user_id'] : null;
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isUser() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header("Location: ../user/login.php");
        exit;
    }
}

function requireUser() {
    if (!isLoggedIn() || !isUser()) {
        header("Location: ../user/login.php");
        exit;
    }
}
