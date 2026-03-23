// Các hàm dùng chung
function showSection(sectionId) {
    // Chuyển section bằng cách load lại trang với tham số section (đã xử lý PHP)
    location.href = '?section=' + sectionId;
}

function addToCart(productId) {
    $.post('api/add-to-cart.php', {id: productId}, function(data) {
        if (data.success) {
            $('#cart-count').text(data.cart_count);
            alert('Đã thêm vào giỏ hàng');
        } else {
            alert(data.error);
        }
    }, 'json');
}

function removeFromCart(index) {
    // Xóa sản phẩm khỏi giỏ hàng (cần API xóa)
    $.post('api/remove-from-cart.php', {index: index}, function() {
        location.reload();
    });
}

function toggleFavorite(productId) {
    $.post('api/toggle-favorite.php', {id: productId}, function(data) {
        alert(data.message);
    }, 'json');
}

function shareProduct(id) {
    prompt('Chia sẻ link sản phẩm:', window.location.origin + '/?section=product-detail&id=' + id);
}

function reportProduct(id) {
    alert('Cảm ơn bạn đã báo cáo sản phẩm ' + id + '. Chúng tôi sẽ xem xét.');
}

function applyCoupon() {
    let code = $('#couponInput').val();
    $.post('api/apply-coupon.php', {code: code}, function(data) {
        $('#couponMsg').text(data.message);
        if (data.success) {
            // Cập nhật tổng tiền
            $('#cartTotal').text(data.new_total.toLocaleString());
        }
    }, 'json');
}

function sendChatMessage() {
    let msg = $('#chatMessage').val();
    if (!msg) return;
    $.post('api/send-chat.php', {message: msg}, function(data) {
        $('#chatBody').append('<div><strong>Bạn:</strong> ' + msg + '</div>');
        $('#chatMessage').val('');
        // Giả lập phản hồi tự động
        setTimeout(function() {
            $('#chatBody').append('<div><strong>Shop:</strong> Cảm ơn bạn, chúng tôi sẽ phản hồi sớm.</div>');
        }, 1000);
    });
}

// Tải tin nhắn chat cũ (nếu có)
function loadChatHistory() {
    $.get('api/get-chat.php', function(data) {
        $('#chatBody').html(data);
    });
}