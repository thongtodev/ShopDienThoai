<?php
if (!isLoggedIn()) {
    echo '<div class="alert alert-warning">Vui lòng đăng nhập để xem hồ sơ.</div>';
    return;
}

$user = currentUser();
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'history';

// Lấy lịch sử mua hàng
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách yêu thích
$stmt = $pdo->prepare("SELECT p.* FROM favorites f JOIN products p ON f.product_id = p.id WHERE f.user_id = ?");
$stmt->execute([$user['id']]);
$wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div id="profile" class="section active">
    <h2>Hồ sơ của tôi</h2>
    <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link <?= $tab=='history'?'active':'' ?>" href="?section=profile&tab=history">Lịch sử mua</a></li>
        <li class="nav-item"><a class="nav-link <?= $tab=='orderTracking'?'active':'' ?>" href="?section=profile&tab=orderTracking">Theo dõi đơn</a></li>
        <li class="nav-item"><a class="nav-link <?= $tab=='returns'?'active':'' ?>" href="?section=profile&tab=returns">Trả hàng/Hoàn tiền</a></li>
        <li class="nav-item"><a class="nav-link <?= $tab=='customerCare'?'active':'' ?>" href="?section=profile&tab=customerCare">Chăm sóc KH</a></li>
        <li class="nav-item"><a class="nav-link <?= $tab=='wishlist'?'active':'' ?>" href="?section=profile&tab=wishlist">Yêu thích</a></li>
        <li class="nav-item"><a class="nav-link <?= $tab=='notifications'?'active':'' ?>" href="?section=profile&tab=notifications">Thông báo</a></li>
    </ul>
    <div class="tab-content mt-3">
        <div class="tab-pane fade show <?= $tab=='history'?'active':'' ?>" id="history">
            <?php if (empty($orders)): ?>
            <p>Chưa có đơn hàng nào.</p>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <div>Đơn hàng #<?= $order['id'] ?> - <?= date('d/m/Y', strtotime($order['created_at'])) ?> - <?= number_format($order['total']) ?>đ <span class="badge bg-<?= $order['status']=='delivered'?'success':'warning' ?>"><?= $order['status'] ?></span></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="tab-pane fade <?= $tab=='orderTracking'?'show active':'' ?>" id="orderTracking">
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $order): if ($order['status']!='delivered'): ?>
                <div>Đơn hàng #<?= $order['id'] ?> đang <?= $order['status'] ?>, dự kiến giao trong 3-5 ngày.</div>
                <?php endif; endforeach; ?>
            <?php else: ?>
            <p>Không có đơn hàng đang xử lý.</p>
            <?php endif; ?>
        </div>
        <div class="tab-pane fade <?= $tab=='returns'?'show active':'' ?>" id="returns">
            <p>Bạn có thể yêu cầu trả hàng trong vòng 7 ngày kể từ khi nhận hàng.</p>
            <!-- Thêm form yêu cầu trả hàng -->
        </div>
        <div class="tab-pane fade <?= $tab=='customerCare'?'show active':'' ?>" id="customerCare">
            <p>Hotline: 1900-1234 hoặc chat với shop qua widget bên dưới.</p>
        </div>
        <div class="tab-pane fade <?= $tab=='wishlist'?'show active':'' ?>" id="wishlist">
            <?php if (empty($wishlist)): ?>
            <p>Chưa có sản phẩm yêu thích.</p>
            <?php else: ?>
                <?php foreach ($wishlist as $p): ?>
                <div><a href="?section=product-detail&id=<?= $p['id'] ?>"><?= $p['name'] ?></a> - <?= number_format($p['price']) ?>đ</div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="tab-pane fade <?= $tab=='notifications'?'show active':'' ?>" id="notifications">
            <p>🔔 Khuyến mãi 20% ngày 30/03.</p>
            <!-- Có thể lấy từ bảng notifications -->
        </div>
    </div>
</div>