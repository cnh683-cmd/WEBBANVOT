<div class="review-container" style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
    <h3>Đánh giá sản phẩm</h3>

    <?php if (!empty($reviews)): ?>
        <div class="review-list">
            <?php foreach ($reviews as $review): ?>
                <div class="review-item" style="margin-bottom: 15px; padding: 10px; background: #f9f9f9; border-radius: 5px;">
                    <div class="review-header" style="display: flex; justify-content: space-between;">
                        <strong><?php echo htmlspecialchars($review['HoTen'] ?? 'Khách hàng'); ?></strong>
                        <span class="text-warning">
                            <?php 
                            $stars = $review['SoSao'] ?? 5;
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $stars ? '★' : '☆';
                            }
                            ?>
                        </span>
                    </div>
                    <p style="margin: 5px 0;"><?php echo htmlspecialchars($review['NoiDung']); ?></p>
                    <small class="text-muted"><?php echo date('d/m/Y', strtotime($review['NgayDanhGia'])); ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Chưa có đánh giá nào cho sản phẩm này.</p>
    <?php endif; ?>

    <hr>

    <?php if (isset($_SESSION['user'])): ?>
        <div class="add-review">
            <h4>Gửi đánh giá của bạn</h4>
            <form action="index.php?action=add_review" method="POST">
                <input type="hidden" name="MaSanPham" value="<?php echo $product['MaSanPham'] ?? $_GET['id']; ?>">
                
                <div class="mb-3">
                    <label>Số sao:</label>
                    <select name="SoSao" class="form-control" style="width: 100px;">
                        <option value="5">5 ★</option>
                        <option value="4">4 ★</option>
                        <option value="3">3 ★</option>
                        <option value="2">2 ★</option>
                        <option value="1">1 ★</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Nội dung:</label>
                    <textarea name="NoiDung" class="form-control" rows="3" required placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
            </form>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Vui lòng <a href="index.php?action=login">đăng nhập</a> để gửi đánh giá.
        </div>
    <?php endif; ?>
</div>