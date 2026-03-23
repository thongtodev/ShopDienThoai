</div> <!-- .container -->

<!-- Modal Đăng nhập / Đăng ký -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="login.php" method="post">
                <div class="modal-header"><h5>Đăng nhập</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
                    <input class="form-control mb-2" type="password" name="password" placeholder="Mật khẩu" required>
                    <button class="btn btn-primary" type="submit">Đăng nhập</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="register.php" method="post">
                <div class="modal-header"><h5>Đăng ký</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input class="form-control mb-2" type="text" name="fullname" placeholder="Họ tên" required>
                    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
                    <input class="form-control mb-2" type="password" name="password" placeholder="Mật khẩu" required>
                    <button class="btn btn-success" type="submit">Đăng ký</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Thanh toán -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="checkout.php" method="post">
                <div class="modal-header"><h5>Thanh toán</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <p>Chọn phương thức: 
                        <select name="payment_method" class="form-select">
                            <option>Thẻ tín dụng</option>
                            <option>Chuyển khoản</option>
                            <option>COD</option>
                        </select>
                    </p>
                    <p>Tổng tiền: <strong><?= number_format(isset($_SESSION['cart_total']) ? $_SESSION['cart_total'] : 0) ?>đ</strong></p>
                    <button class="btn btn-primary" type="submit">Xác nhận thanh toán</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Widget Chat -->
<div id="chatWidget" class="chat-popup">
    <div class="chat-header" onclick="$('#chatBody').toggle(); $('#chatFooter').toggle();">
        <i class="fas fa-comment"></i> Chat với shop
    </div>
    <div id="chatBody" class="chat-body" style="display:none;">
        <!-- Nội dung chat sẽ load bằng AJAX -->
    </div>
    <div id="chatFooter" class="chat-footer" style="display:none;">
        <input class="form-control" placeholder="Nhập tin nhắn..." id="chatMessage">
        <button class="btn btn-sm btn-primary mt-2" onclick="sendChatMessage()">Gửi</button>
    </div>
</div>
<button class="btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-3" onclick="$('#chatWidget').toggle()" style="width:60px;height:60px;"><i class="fas fa-comment fa-2x"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>