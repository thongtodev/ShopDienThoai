<?php
require_once 'config.php';
require_once 'functions.php';

// Xác định section hiện tại
$section = isset($_GET['section']) ? $_GET['section'] : 'home';

include 'header.php';

// Hiển thị section tương ứng
switch ($section) {
    case 'home':
        include 'sections/home.php';
        break;
    case 'product-detail':
        include 'sections/product-detail.php';
        break;
    case 'cart':
        include 'sections/cart.php';
        break;
    case 'profile':
        include 'sections/profile.php';
        break;
    case 'admin':
        if (isAdmin()) {
            include 'sections/admin.php';
        } else {
            echo '<div class="alert alert-danger">Bạn không có quyền truy cập.</div>';
        }
        break;
    default:
        include 'sections/home.php';
}

include 'footer.php';
?>