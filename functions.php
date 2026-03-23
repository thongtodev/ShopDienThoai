<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Kiểm tra đã đăng nhập chưa */
function isLoggedIn(){
    return isset($_SESSION['user']);
}

/* Lấy thông tin user hiện tại */
function currentUser(){
    return $_SESSION['user'] ?? null;
}

/* Kiểm tra admin */
function isAdmin(){
    if(!isset($_SESSION['user'])) return false;
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}