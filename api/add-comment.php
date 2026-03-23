<?php
require_once '../config.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Vui lòng đăng nhập']);
    exit;
}

$product_id = $_POST['product_id'] ?? 0;
$content = trim($_POST['content'] ?? '');

if ($product_id && $content) {
    $stmt = $pdo->prepare("INSERT INTO comments (product_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->execute([$product_id, $_SESSION['user_id'], $content]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Dữ liệu không hợp lệ']);
}
?>