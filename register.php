<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$fullname, $email, $password]);
        $_SESSION['success'] = 'Đăng ký thành công, vui lòng đăng nhập.';
        header('Location: index.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Email đã tồn tại!';
        header('Location: index.php');
    }
}
?>