<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    echo '<div class="alert alert-danger">Sản phẩm không tồn tại.</div>';
    return;
}

// Lấy bình luận
$stmt = $pdo->prepare("SELECT c.*, u.fullname FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE product_id = ? ORDER BY created_at DESC");
$stmt->execute([$id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div id="productDetail" class="section active">
    <button class="btn btn-outline-secondary mb-3" onclick="location.href='?section=home'"><i class="fas fa-arrow-left"></i> Quay lại</button>
    <div class="row" id="detailContent">
        <div class="col-md-6"><img src="<?= $product['image'] ?>" class="img-fluid"></div>
        <div class="col-md-6">
            <h3><?= $product['name'] ?></h3>
            <h4 class="text-danger"><?= number_format($product['price']) ?>đ</h4>
            <p><?= $product['description'] ?></p>
            <p>Tồn kho: <?= $product['stock'] ?></p>
            <button class="btn btn-primary" onclick="addToCart(<?= $product['id'] ?>)">Thêm giỏ hàng</button>
            <button class="btn btn-outline-danger" onclick="toggleFavorite(<?= $product['id'] ?>)"><i class="far fa-heart"></i> Yêu thích</button>
            <button class="btn btn-outline-secondary" onclick="shareProduct(<?= $product['id'] ?>)"><i class="far fa-share-square"></i> Chia sẻ</button>
            <button class="btn btn-outline-warning" onclick="reportProduct(<?= $product['id'] ?>)"><i class="far fa-flag"></i> Tố cáo</button>
        </div>
    </div>
    <div class="mt-4">
        <h5>Đánh giá & Bình luận</h5>
        <div class="border p-3 rounded" id="reviewList">
            <?php foreach ($comments as $c): ?>
            <div><strong><?= htmlspecialchars($c['fullname'] ?? 'Ẩn danh') ?>:</strong> <?= htmlspecialchars($c['content']) ?> <small class="text-muted"><?= $c['created_at'] ?></small></div>
            <?php endforeach; ?>
        </div>
        <?php if (isLoggedIn()): ?>
        <textarea class="form-control mt-2" id="newComment" rows="2" placeholder="Viết bình luận..."></textarea>
        <button class="btn btn-primary mt-2" onclick="addComment(<?= $product['id'] ?>)">Gửi</button>
        <?php else: ?>
        <p class="text-muted">Vui lòng <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">đăng nhập</a> để bình luận.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function addComment(productId) {
    let content = $('#newComment').val();
    if (!content) return;
    $.post('api/add-comment.php', {product_id: productId, content: content}, function(data) {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error);
        }
    }, 'json');
}
</script>