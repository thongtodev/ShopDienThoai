<?php
if (!isAdmin()) {
    echo '<div class="alert alert-danger">Bạn không có quyền truy cập.</div>';
    return;
}

// Xử lý thêm/sửa/xóa ở đây hoặc dùng các file riêng
// Lấy danh sách người dùng
$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
// Lấy sản phẩm
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id")->fetchAll(PDO::FETCH_ASSOC);
// Lấy mã giảm giá
$coupons = $pdo->query("SELECT * FROM coupons")->fetchAll(PDO::FETCH_ASSOC);
?>
<div id="admin" class="section active">
    <h2>Quản trị hệ thống</h2>
    <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#userMgmt">Người dùng</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#productMgmt">Sản phẩm</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#discountMgmt">Mã giảm giá</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#revenueStats">Thống kê doanh thu</a></li>
    </ul>
    <div class="tab-content mt-3">
        <div class="tab-pane active" id="userMgmt">
            <button class="btn btn-primary mb-2" onclick="location.href='admin-add-user.php'"><i class="fas fa-plus"></i> Thêm</button>
            <table class="table table-bordered">
                <thead><tr><th>ID</th><th>Tên</th><th>Email</th><th>Vai trò</th><th>Hành động</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= $u['fullname'] ?></td>
                        <td><?= $u['email'] ?></td>
                        <td><?= $u['role'] ?></td>
                        <td>
                            <a href="admin-edit-user.php?id=<?= $u['id'] ?>" class="text-warning"><i class="fas fa-edit"></i></a>
                            <a href="admin-delete-user.php?id=<?= $u['id'] ?>" class="text-danger" onclick="return confirm('Xóa?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="tab-pane" id="productMgmt">
            <button class="btn btn-primary mb-2" onclick="location.href='admin-add-product.php'"><i class="fas fa-plus"></i> Thêm</button>
            <table class="table table-bordered">
                <thead><tr><th>Ảnh</th><th>Tên</th><th>Giá</th><th>Danh mục</th><th>Kho</th><th>Sửa/Xóa</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><img src="<?= $p['image'] ?>" width="40"></td>
                        <td><?= $p['name'] ?></td>
                        <td><?= number_format($p['price']) ?>đ</td>
                        <td><?= $p['category_name'] ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td>
                            <a href="admin-edit-product.php?id=<?= $p['id'] ?>" class="text-warning"><i class="fas fa-edit"></i></a>
                            <a href="admin-delete-product.php?id=<?= $p['id'] ?>" class="text-danger" onclick="return confirm('Xóa?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="tab-pane" id="discountMgmt">
            <button class="btn btn-primary mb-2" onclick="location.href='admin-add-coupon.php'">+ Thêm mã</button>
            <ul>
            <?php foreach ($coupons as $c): ?>
                <li><?= $c['code'] ?> - Giảm <?= $c['discount_percent'] ?>% - Hết hạn: <?= $c['expiry_date'] ?> (Đã dùng <?= $c['used_count'] ?>/<?= $c['usage_limit'] ?>)</li>
            <?php endforeach; ?>
            </ul>
        </div>
        <div class="tab-pane" id="revenueStats">
            <canvas id="revenueChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>

<script>
// Vẽ biểu đồ doanh thu (lấy dữ liệu từ API hoặc hardcode tạm)
var ctx = document.getElementById('revenueChart').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['T1','T2','T3','T4','T5','T6'],
        datasets: [{
            label: 'Doanh thu (triệu)',
            data: [12, 19, 15, 25, 22, 30],
            backgroundColor: 'rgba(54, 162, 235, 0.5)'
        }]
    }
});
</script>