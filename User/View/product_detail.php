<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $product['TenSP'] ?> - Badminton Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .header-top { background: white; padding: 12px 0; border-bottom: 1px solid #eee; }
        .hotline-box { color: #d0021b; font-weight: bold; display: flex; align-items: center; text-decoration: none; }
        .hotline-box i { background: #d0021b; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 8px; }
        .search-container input { border-radius: 50px; border: 1px solid #ddd; height: 40px; }
        .navbar { background-color: #003366; }
        
        .breadcrumb-section { background: #fff; padding: 10px 0; margin-bottom: 20px; border-bottom: 1px solid #eee; }
        .product-image-card { background: white; border-radius: 12px; padding: 30px; border: 1px solid #eee; }
        .product-info-card { background: white; border-radius: 12px; padding: 30px; height: 100%; border: 1px solid #eee; }
        .price-tag { color: #d0021b; font-size: 2rem; font-weight: 800; margin: 15px 0; }
        .promo-box { background: #fff9f9; border: 1px dashed #d0021b; border-radius: 8px; padding: 15px; margin: 20px 0; }
        .btn-add-cart { background: #d0021b; color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: bold; transition: 0.3s; }
        .btn-add-cart:hover { background: #b00216; transform: scale(1.05); color: white; }
        .description-card { background: white; border-radius: 12px; padding: 30px; margin-top: 30px; border: 1px solid #eee; }
        .qty-input { width: 60px; text-align: center; border: 1px solid #ddd; border-left: 0; border-right: 0; }
        .qty-btn { border: 1px solid #ddd; background: #f8f9fa; padding: 5px 12px; }
        
        .btn-zalo { background-color: #0084ff; color: white; border: none; font-weight: bold; }
        .btn-zalo:hover { background-color: #0066cc; color: white; transform: translateY(-2px); }
        .btn-hotline-call { background-color: #ff9800; color: white; border: none; font-weight: bold; }
        .btn-hotline-call:hover { background-color: #e68a00; color: white; transform: translateY(-2px); }
        .btn-buy-now { background-color: #d0021b; color: white; border: none; font-weight: 800; text-transform: uppercase; }
        .btn-buy-now:hover { background-color: #a00215; color: white; transform: translateY(-2px); }

        .action-group { display: flex; flex-direction: column; gap: 10px; margin-top: 25px; }
        .contact-group { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        
        .review-avatar { width: 45px; height: 45px; background: #003366; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .star-rating { color: #ffc107; }

        .rating-wrapper {
            display: flex;
            gap: 8px;
            height: 40px;
            align-items: center;
        }

        .rating-wrapper i {
            font-size: 2rem;
            cursor: pointer;
            color: #ddd; 
            transition: color 0.1s ease-in-out, transform 0.1s;
        }
        
        .rating-wrapper i:hover {
            transform: scale(1.1);
        }

        .rating-wrapper i.active {
            color: #ffc107; 
        }

        #rating-label { font-weight: bold; color: #ff9800; margin-left: 10px; }

        .reply-box {
            background-color: #f1f3f5;
            border-left: 4px solid #003366;
            margin-top: 10px;
            padding: 12px 15px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="header-top shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="tel:0364057888" class="hotline-box">
            <i class="bi bi-telephone-fill"></i>
            <div>
                <small class="d-block text-muted" style="font-size: 9px;">HOTLINE:</small>
                <span>0364057888</span>
            </div>
        </a>
        <div class="search-container mx-4 flex-grow-1" style="max-width: 500px;">
            <form action="index.php?action=search" method="POST" class="position-relative">
                <input type="text" name="keyword" class="form-control" placeholder="Tìm kiếm sản phẩm...">
                <button type="submit" class="btn position-absolute end-0 top-0 text-danger"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="d-flex align-items-center gap-4">
             <a href="index.php?action=cart" class="text-decoration-none text-dark text-center position-relative">
                <i class="bi bi-cart3 fs-4"></i>
                <div class="fw-bold small">GIỎ HÀNG</div>
                <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= count($_SESSION['cart']) ?>
                    </span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</div>

<nav class="navbar navbar-dark py-2">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">ALC BADMINTON</a>
    </div>
</nav>

<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item active text-dark"><?= $product['TenDanhMuc'] ?? 'Danh mục' ?></li>
                <li class="breadcrumb-item active fw-bold text-dark" aria-current="page"><?= $product['TenSP'] ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-md-5">
            <div class="product-image-card text-center shadow-sm">
                <img src="public/uploads/<?= $product['HinhAnh'] ?>" class="img-fluid" alt="<?= $product['TenSP'] ?>" style="max-height: 400px; object-fit: contain;">
            </div>
        </div>

        <div class="col-md-7">
            <div class="product-info-card shadow-sm">
                <h1 class="fw-bold h2 mb-2 text-uppercase"><?= $product['TenSP'] ?></h1>
                <div class="d-flex align-items-center mb-3">
                    <span class="badge bg-primary me-2"><?= $product['TenNCC'] ?? 'Yonex' ?></span>
                    <span class="text-muted small">Tình trạng: <span class="text-success fw-bold">Còn hàng</span></span>
                </div>
                
                <div class="price-tag"><?= number_format($product['Gia']) ?>₫</div>

                <div class="promo-box">
                    <h6 class="fw-bold text-danger"><i class="bi bi-gift-fill me-2"></i>QUÀ TẶNG & ƯU ĐÃI</h6>
                    <ul class="mb-0 small ps-3">
                        <li>Tặng bao vợt chính hãng theo sản phẩm.</li>
                        <li>Tặng 01 quấn cán vợt cầu lông.</li>
                        <li>Bảo hành chính hãng 03 tháng.</li>
                    </ul>
                </div>

                <form action="index.php?action=add_to_cart" method="POST" class="d-flex align-items-center gap-3 mt-4 w-100 flex-wrap">
                    <input type="hidden" name="id" value="<?= $product['MaSP'] ?>">
                    <div class="d-flex">
                        <button type="button" class="qty-btn rounded-start" onclick="var i=document.getElementById('qty'); if(i.value>1) i.value--">-</button>
                        <input type="text" id="qty" name="quantity" class="qty-input" value="1" readonly>
                        <button type="button" class="qty-btn rounded-end" onclick="document.getElementById('qty').value++">+</button>
                    </div>
                    <button type="submit" name="btn_action" value="add" class="btn btn-add-cart px-5 shadow-sm">
                        <i class="bi bi-cart-plus-fill me-2"></i>THÊM VÀO GIỎ
                    </button>
                    <button type="submit" name="btn_action" value="buy" class="btn btn-buy-now btn-lg flex-grow-1 shadow-sm">
                        <i class="bi bi-lightning-charge-fill me-2"></i>MUA NGAY
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="description-card shadow-sm">
                <h5 class="fw-bold border-bottom pb-3 mb-4 text-uppercase">Mô tả sản phẩm</h5>
                <div class="lh-lg text-secondary">
                    <?= nl2br($product['MoTa']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="description-card shadow-sm">
                <h5 class="fw-bold border-bottom pb-3 mb-4 text-uppercase">Đánh giá từ khách hàng</h5>
                
                <div class="review-container mb-5">
                    <?php 
                    if (!empty($reviews)): 
                        foreach ($reviews as $rev): 
                    ?>
                        <div class="d-flex mb-4 pb-3 border-bottom">
                            <div class="review-avatar">
                                <?= mb_substr($rev['TenKH'] ?? 'U', 0, 1) ?>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold mb-0"><?= htmlspecialchars($rev['TenKH']) ?></h6>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($rev['NgayDanhGia'])) ?></small>
                                </div>
                                <div class="star-rating mb-1">
                                    <?php for($i=1; $i<=5; $i++) echo ($i <= $rev['SoSao']) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>'; ?>
                                </div>
                                <p class="mb-0 text-secondary"><?= nl2br(htmlspecialchars($rev['NoiDung'])) ?></p>

                                <?php if (!empty($rev['HinhAnh']) && strlen(trim($rev['HinhAnh'])) > 4): ?>
                                    <div class="review-image mt-2">
                                        <img src="public/uploads/<?= htmlspecialchars($rev['HinhAnh']) ?>" 
                                             alt="Ảnh đánh giá của khách" 
                                             style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($rev['TraLoi'])): ?>
                                    <div class="reply-box ms-4">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="bi bi-arrow-return-right me-2 text-primary"></i>
                                            <strong class="text-primary small">Phản hồi từ ALC Badminton</strong>
                                        </div>
                                        <p class="mb-0 small text-dark fst-italic"><?= nl2br(htmlspecialchars($rev['TraLoi'])) ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php 
                        endforeach; 
                    else: 
                    ?>
                        <div class="text-center py-4 text-muted">
                            <p>Chưa có đánh giá nào. Hãy là người đầu tiên mua và đánh giá sản phẩm này!</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(isset($_SESSION['user'])): ?>
                    <div class="bg-light p-4 rounded-3 border">
                        <h6 class="fw-bold mb-3 text-uppercase">GỬI ĐÁNH GIÁ CỦA BẠN</h6>
                        <form action="index.php?action=add_review" method="POST" id="reviewForm" enctype="multipart/form-data"> 
                            <input type="hidden" name="maSP" value="<?= $product['MaSP'] ?>">
                            <input type="hidden" name="soSao" id="input_sosao" value="5">

                            <div class="mb-4">
                                <label class="form-label small fw-bold d-block">Mức độ hài lòng:</label>
                                <div class="rating-wrapper">
                                    <i class="bi bi-star-fill active" data-value="1"></i>
                                    <i class="bi bi-star-fill active" data-value="2"></i>
                                    <i class="bi bi-star-fill active" data-value="3"></i>
                                    <i class="bi bi-star-fill active" data-value="4"></i>
                                    <i class="bi bi-star-fill active" data-value="5"></i>
                                    <span id="rating-label">Tuyệt vời</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">Nội dung đánh giá:</label>
                                <textarea name="noiDung" class="form-control" rows="3" placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm..." required></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold"><i class="bi bi-camera me-1"></i>Thêm ảnh thực tế (không bắt buộc):</label>
                                <input class="form-control" type="file" name="hinhAnh" accept="image/png, image/jpeg, image/jpg">
                            </div>

                            <button type="submit" class="btn btn-dark px-5 py-2 fw-bold shadow-sm">GỬI ĐÁNH GIÁ NGAY</button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        Vui lòng <a href="index.php?action=login" class="fw-bold">Đăng nhập</a> để tham gia đánh giá sản phẩm.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5 text-center">
    <div class="contact-group mx-auto" style="max-width: 600px;">
        <a href="https://zalo.me/0364057480" target="_blank" class="btn btn-zalo py-2 d-flex align-items-center justify-content-center">
            <i class="bi bi-chat-dots-fill me-2"></i>CHAT ZALO
        </a>
        <a href="tel:0364057480" class="btn btn-hotline-call py-2 d-flex align-items-center justify-content-center">
            <i class="bi bi-telephone-outbound-fill me-2"></i>GỌI HOTLINE
        </a>
    </div>
</div>

<footer class="mt-5 py-4 bg-dark text-white text-center">
    <div class="container">
        <p class="mb-0">&copy; ALC Badminton Shop - Cảm ơn khách hàng luôn tin tưởng</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-wrapper i');
    const inputSoSao = document.getElementById('input_sosao');
    const labelRating = document.getElementById('rating-label');

    const labels = {
        '1': 'Không hài lòng',
        '2': 'Tạm ổn',
        '3': 'Bình thường',
        '4': 'Tốt',
        '5': 'Tuyệt vời'
    };

    function updateStars(rating) {
        stars.forEach(star => {
            const starValue = parseInt(star.getAttribute('data-value'));
            if (starValue <= rating) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
        labelRating.innerText = labels[rating];
    }

    stars.forEach(star => {
        // Khi click
        star.addEventListener('click', function() {
            const val = this.getAttribute('data-value');
            inputSoSao.value = val;
            updateStars(val);
        });

        // Khi hover chuột vào
        star.addEventListener('mouseover', function() {
            const val = this.getAttribute('data-value');
            updateStars(val);
        });

        // Khi đưa chuột ra ngoài (trả lại trạng thái đã click)
        star.addEventListener('mouseout', function() {
            updateStars(inputSoSao.value);
        });
    });
});
</script>

</body>
</html>