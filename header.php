<?php
require_once 'functions.php';
// Lấy số lượng giỏ hàng từ session
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa hàng - PHP</title>
    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { background: #f8f9fa; }
        .product-card { transition: 0.3s; cursor: pointer; }
        .product-card:hover { box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); }
        .section { display: none; padding: 20px 0; }
        .section.active { display: block; }
        .chat-popup {
            position: fixed; bottom: 20px; right: 20px; width: 300px;
            background: white; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: none; z-index: 1050;
        }
        .chat-header { background: #0d6efd; color: white; padding: 10px; border-radius: 10px 10px 0 0; cursor: pointer; }
        .chat-body { height: 250px; overflow-y: auto; padding: 10px; background: #f1f1f1; }
        .chat-footer { padding: 10px; background: white; border-top: 1px solid #ddd; }
        .badge-noti { position: relative; top: -8px; left: -5px; }
        .admin-table img { width: 40px; height: 40px; border-radius: 50%; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="?section=home">Shop Di Động</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="?section=home">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="?section=cart">Giỏ hàng <span id="cart-count" class="badge bg-light text-dark"><?= $cart_count ?></span></a></li>
                <?php if (isLoggedIn()): ?>
                <li class="nav-item"><a class="nav-link" href="?section=profile">Hồ sơ</a></li>
                <?php endif; ?>
                <?php if (isAdmin()): ?>
                <li class="nav-item"><a class="nav-link" href="?section=admin">Admin</a></li>
                <?php endif; ?>
            </ul>
            <form class="d-flex me-2" onsubmit="event.preventDefault(); filterProducts();">
                <input class="form-control me-2" type="search" placeholder="Tìm kiếm..." id="searchInput">
                <button class="btn btn-light" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user"></i> <?= isLoggedIn() ? currentUser()['fullname'] : 'Tài khoản' ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php if (!isLoggedIn()): ?>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Đăng nhập</a></li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Đăng ký</a></li>
                    <?php else: ?>
                    <li><a class="dropdown-item" href="?section=profile">Hồ sơ</a></li>
                    <li><a class="dropdown-item" href="?section=profile&tab=history">Lịch sử mua</a></li>
                    <li><a class="dropdown-item" href="?section=profile&tab=wishlist">Yêu thích</a></li>
                    <li><a class="dropdown-item" href="?section=profile&tab=notifications">Thông báo</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Nội dung chính -->
<div class="container mt-3">