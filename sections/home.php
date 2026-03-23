<?php
// Lấy danh sách sản phẩm từ database
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh mục cho bộ lọc
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>
<div id="home" class="section active">
    <h2 class="mb-4">Sản phẩm nổi bật</h2>
    <div class="row mb-3">
        <div class="col-md-3">
            <h5>Bộ lọc nâng cao</h5>
            <div class="card p-3">
                <label>Danh mục</label>
                <select class="form-select mb-2" id="filterCategory">
                    <option value="all">Tất cả</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Giá</label>
                <input type="range" class="form-range" min="0" max="50" value="50" id="priceRange">
                <span id="priceValue">Dưới 50 triệu</span>
                <label class="mt-2">Đánh giá</label>
                <div>
                    <input type="checkbox" class="filter-rating" value="4"> 4 sao trở lên<br>
                    <input type="checkbox" class="filter-rating" value="3"> 3 sao trở lên
                </div>
                <button class="btn btn-primary mt-3" onclick="filterProducts()">Áp dụng</button>
            </div>
        </div>
        <div class="col-md-9">
            <div class="row" id="productList">
                <?php foreach ($products as $p): ?>
                <div class="col-md-4 mb-3 product-item" data-id="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-category="<?= $p['category_id'] ?>" data-rating="<?= $p['rating'] ?>">
                    <div class="card product-card" onclick="location.href='?section=product-detail&id=<?= $p['id'] ?>'">
                        <img src="<?= $p['image'] ?>" class="card-img-top" alt="<?= $p['name'] ?>">
                        <div class="card-body">
                            <h5><?= $p['name'] ?></h5>
                            <p><?= number_format($p['price']) ?>đ</p>
                            <div>
                                <i class="fas fa-star text-warning"></i> <?= $p['rating'] ?>
                                <span class="ms-2"><i class="far fa-heart" onclick="toggleFavorite(<?= $p['id'] ?>); event.stopPropagation()"></i></span>
                                <span class="ms-2"><i class="far fa-share-square" onclick="shareProduct(<?= $p['id'] ?>); event.stopPropagation()"></i></span>
                                <span class="ms-2"><i class="far fa-flag" onclick="reportProduct(<?= $p['id'] ?>); event.stopPropagation()"></i></span>
                            </div>
                            <button class="btn btn-sm btn-primary mt-2" onclick="addToCart(<?= $p['id'] ?>); event.stopPropagation()">Thêm vào giỏ</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
function filterProducts() {
    let category = $('#filterCategory').val();
    let maxPrice = $('#priceRange').val() * 1000000;
    let rating = $('.filter-rating:checked').val(); // đơn giản lấy 1 giá trị

    $('.product-item').each(function() {
        let price = $(this).data('price');
        let cat = $(this).data('category');
        let rate = $(this).data('rating');
        let show = true;
        if (category != 'all' && cat != category) show = false;
        if (price > maxPrice) show = false;
        if (rating && rate < rating) show = false;
        $(this).toggle(show);
    });
}

$('#priceRange').on('input', function() {
    $('#priceValue').text('Dưới ' + $(this).val() + ' triệu');
});
</script>