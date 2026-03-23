<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php?section=home');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: index.php?section=cart');
    exit;
}

// Tính tổng tiền
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Lưu đơn hàng
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $total]);
    $order_id = $pdo->lastInsertId();

    // Lưu chi tiết đơn hàng
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $item) {
        $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
    }

    $pdo->commit();

    // Xóa giỏ hàng
    unset($_SESSION['cart']);
    unset($_SESSION['cart_total']);

    $_SESSION['success'] = 'Đặt hàng thành công!';
    header('Location: index.php?section=profile&tab=history');
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại.';
    header('Location: index.php?section=cart');
}
?>