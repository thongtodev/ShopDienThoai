<?php
// Lấy giỏ hàng từ session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>
<div id="cart" class="section active">
    <h2>Giỏ hàng của bạn</h2>
    <div id="cartItems" class="row">
        <?php if (empty($cart)): ?>
        <p>Giỏ hàng trống</p>
        <?php else: ?>
            <?php foreach ($cart as $idx => $item): 
                $total += $item['price'] * $item['quantity'];
            ?>
            <div class="col-12 border p-2 mb-2 d-flex justify-content-between align-items-center">
                <div>
                    <img src="<?= $item['image'] ?>" width="50" class="me-2">
                    <?= $item['name'] ?> - <?= number_format($item['price']) ?>đ x <?= $item['quantity'] ?>
                </div>
                <button class="btn btn-sm btn-danger" onclick="removeFromCart(<?= $idx ?>)">Xóa</button>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if (!empty($cart)): ?>
    <div class="mt-3">
        <input type="text" class="form-control d-inline w-auto" placeholder="Mã giảm giá" id="couponInput">
        <button class="btn btn-success" onclick="applyCoupon()">Áp dụng</button>
        <span id="couponMsg" class="ms-2"></span>
    </div>
    <hr>
    <h4>Tổng tiền: <span id="cartTotal"><?= number_format($total) ?></span>đ</h4>
    <?php $_SESSION['cart_total'] = $total; ?>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">Thanh toán</button>
    <?php endif; ?>
</div>