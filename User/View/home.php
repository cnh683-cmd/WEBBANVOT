<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALC Badminton - Thế giới vợt cầu lông chính hãng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .product-card { border: none; transition: 0.3s; border-radius: 15px; overflow: hidden; background: #fff; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .navbar { background-color: #003366; }
        .btn-buy { background-color: #003366; color: white; border-radius: 50px; text-decoration: none; display: inline-block; padding: 6px 12px; transition: 0.3s; }
        .btn-buy:hover { background-color: #d0021b; color: white; }
        .nav-pills .nav-link { color: #003366; font-weight: bold; margin: 0 5px; border-radius: 50px; }
        .nav-pills .nav-link.active { background-color: #003366; color: white; }
        .dropdown:hover .dropdown-menu { display: block; margin-top: 0; }
        .dropdown-menu { border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 8px; }
        .dropdown-item:hover { background-color: #f8f9fa; color: #003366; font-weight: bold; }

        /* HEADER TOP */
        .header-top { background: white; padding: 15px 0; border-bottom: 1px solid #eee; }
        .hotline-box { color: #d0021b; font-weight: bold; display: flex; align-items: center; text-decoration: none; }
        .hotline-box i { background: #d0021b; color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 18px; }
        .search-container { position: relative; max-width: 500px; width: 100%; }
        .search-container input { border-radius: 50px; padding-right: 45px; border: 1px solid #ddd; height: 45px; }
        .search-container .btn-search { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #d0021b; font-size: 20px; }
        .header-icon-item { text-align: center; color: #333; text-decoration: none; font-size: 11px; font-weight: bold; transition: 0.3s; position: relative; }
        .header-icon-item:hover { color: #d0021b; }
        .header-icon-item i { font-size: 28px; display: block; margin-bottom: -2px; color: #555; }
        .header-icon-item:hover i { color: #d0021b; }
        
        /* CẬP NHẬT LẠI CSS CHO BANNER CAROUSEL */
        #heroCarousel .carousel-item img { 
            width: 100%; 
            height: auto; /* Cho phép chiều cao tự động co giãn theo tỷ lệ ảnh gốc */
            object-fit: contain; /* Đảm bảo hiển thị 100% nội dung ảnh, không bị cắt */
            display: block;
        }
        /* Tôi đã xóa phần @media giới hạn chiều cao trên mobile vì height: auto đã lo việc đó mượt mà rồi */

        /* STYLE CHO PHẦN GIỚI THIỆU */
        .about-section { background: #fff; border-radius: 15px; overflow: hidden; }
        .about-title { border-left: 5px solid #d0021b; padding-left: 15px; text-transform: uppercase; font-weight: 800; color: #333; }
        .about-content p { line-height: 1.8; text-align: justify; color: #555; }
        .about-img { transition: 0.5s; object-fit: cover; width: 100%; height: 100%; min-height: 300px; }
        .about-img:hover { transform: scale(1.03); }

        /* FOOTER CUSTOM */
        .footer-section { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .footer-links li { margin-bottom: 10px; }
        .footer-links a { color: #adb5bd; text-decoration: none; font-size: 14px; transition: 0.3s; display: flex; align-items: center; }
        .footer-links a:hover { color: #ed1c24; padding-left: 8px; }
        .footer-links i { font-size: 10px; }
        .social-icons a { font-size: 20px; transition: 0.3s; }
        .social-icons a:hover { color: #ed1c24 !important; }

        @keyframes pulseHeader {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 0, 0, 0.7); }
            50% { transform: scale(1.15); box-shadow: 0 0 0 6px rgba(255, 0, 0, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 0, 0, 0); }
        }
    </style>
</head>
<body class="bg-light">

    <div class="header-top shadow-sm sticky-top">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="tel:0364057888" class="hotline-box">
                <i class="bi bi-telephone-fill"></i>
                <div>
                    <small class="d-block text-muted" style="font-size: 10px; line-height: 1;">HOTLINE:</small>
                    <span>0364057888</span>
                </div>
            </a>

            <div class="search-container mx-4 d-none d-md-block">
                <form action="index.php?action=search" method="POST">
                    <input type="text" name="keyword" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="<?= isset($_POST['keyword']) ? htmlspecialchars($_POST['keyword']) : '' ?>">
                    <button type="submit" class="btn-search"><i class="bi bi-search"></i></button>
                </form>
            </div>

            <div class="d-flex align-items-center gap-4">
                <?php if(isset($_SESSION['user'])): 
                    // --- BẮT ĐẦU: LẤY SỐ LƯỢNG THÔNG BÁO TRỰC TIẾP TỪ DB ---
                    $unreadCount = 0;
                    if (isset($db) && isset($_SESSION['user']['MaTK'])) { 
                        $maTK = $_SESSION['user']['MaTK'];
                        try {
                            // 1. Tìm MaKH thực sự từ MaTK
                            $stmtKH = $db->prepare("SELECT MaKH FROM khachhang WHERE MaTK = ?");
                            $stmtKH->execute([$maTK]);
                            $kh = $stmtKH->fetch(PDO::FETCH_ASSOC);
                            
                            if ($kh) {
                                // 2. Đếm số thông báo dựa trên MaKH chuẩn
                                $maKH = $kh['MaKH'];
                                $stmtCount = $db->prepare("SELECT COUNT(*) FROM donhang WHERE MaKH = ? AND KhachDaXem = 0");
                                $stmtCount->execute([$maKH]);
                                $unreadCount = $stmtCount->fetchColumn();
                            }
                        } catch (Exception $e) {}
                    }
                    // --- KẾT THÚC LOGIC ĐẾM ---
                ?>
                    
                    <a href="index.php?action=profile" class="header-icon-item text-decoration-none mx-3" style="display: inline-flex; flex-direction: column; align-items: center;"> 
                        <i class="bi bi-person-circle fs-4 text-secondary"></i>
                        <span style="font-size: 11px; font-weight: bold; margin-top: -2px; color: #555;">TÀI KHOẢN</span>
                    </a>
                    
                    <a href="index.php?action=history" class="header-icon-item text-decoration-none mx-3 position-relative" style="display: inline-flex; flex-direction: column; align-items: center;">
                        <div class="position-relative">
                            <i class="bi bi-box-seam fs-4 text-secondary"></i>
                            <?php if ($unreadCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; border: 2px solid white; margin-left: -5px; animation: pulseHeader 1.5s infinite;">
                                    <?= $unreadCount ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; margin-top: -2px; color: #555;">ĐƠN HÀNG</span>
                    </a>

                    <a href="index.php?action=cart" class="header-icon-item text-decoration-none mx-3 position-relative" style="display: inline-flex; flex-direction: column; align-items: center;">
                        <div class="position-relative">
                            <i class="bi bi-cart3 fs-4 text-secondary"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; border: 2px solid white; margin-left: -5px;">
                                <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
                            </span>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; margin-top: -2px; color: #555;">GIỎ HÀNG</span>
                    </a>

                <?php else: ?>
                    <a href="index.php?action=login" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold">ĐĂNG NHẬP</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?action=home">ALC BADMINTON</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto text-white">
                    <?php if(isset($_SESSION['user'])): ?>
                        Chào, <strong><?= htmlspecialchars($_SESSION['user']['TenDangNhap']) ?></strong> |
                        <?php if($_SESSION['user']['VaiTro'] == 'ADMIN'): ?>
                            <a href="index.php?action=overview" class="text-warning text-decoration-none fw-bold">Quản trị</a> |
                        <?php endif; ?>
                        <a href="index.php?action=logout" class="text-white text-decoration-none">Thoát</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        
        <?php if (!isset($_POST['keyword'])): ?>
            
            <div id="heroCarousel" class="carousel slide shadow-sm rounded-4 overflow-hidden mb-5" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="3000">
                        <img src="public/uploads/ảnh 1.png" class="d-block w-100" alt="Sale 1">
                    </div>
                    <div class="carousel-item" data-bs-interval="3000">
                        <img src="public/uploads/ảnh 2.png" class="d-block w-100" alt="Sale 2">
                    </div>
                    <div class="carousel-item" data-bs-interval="3000">
                        <img src="public/uploads/ảnh 3.png" class="d-block w-100" alt="Sale 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>

            <ul class="nav nav-pills justify-content-center mb-5">
                <li class="nav-item">
                    <a class="nav-link <?= (!isset($_GET['madm']) || $_GET['madm'] == '') ? 'active' : '' ?>" href="index.php?action=home">Tất cả</a>
                </li>
                <?php if(isset($categories)): foreach($categories as $cat): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= (isset($_GET['madm']) && $_GET['madm'] == $cat['MaDanhMuc']) ? 'active' : '' ?>" 
                       href="#" data-bs-toggle="dropdown">
                        <?= htmlspecialchars($cat['TenDanhMuc']) ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?action=home&madm=<?= $cat['MaDanhMuc'] ?>">Tất cả <?= htmlspecialchars($cat['TenDanhMuc']) ?></a></li>
                        <?php if(isset($brands)): foreach($brands as $b): ?>
                            <li>
                                <a class="dropdown-item" href="index.php?action=home&madm=<?= $cat['MaDanhMuc'] ?>&mancc=<?= $b['MaNCC'] ?>">
                                    <?= htmlspecialchars($cat['TenDanhMuc']) ?> <?= htmlspecialchars($b['TenNCC']) ?>
                                </a>
                            </li>
                        <?php endforeach; endif; ?>
                    </ul>
                </li>
                <?php endforeach; endif; ?>
            </ul>

            <?php if (empty($_GET['madm']) && empty($_GET['mancc'])): ?>
            <div class="about-section shadow-sm mb-5 p-0 bg-white">
                <div class="row g-0 align-items-stretch">
                    <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center">
                        <h2 class="about-title h4 mb-4">Về chúng tôi</h2>
                        <div class="about-content">
                            <h3 class="h5 fw-bold mb-3 text-dark">ALC Badminton™ - Shop Cầu Lông Uy Tín Tại Hà Nội Và Toàn Quốc</h3>
                            <p>
                                <strong>ALC Badminton</strong> – Shop cầu lông chuyên cung cấp các sản phẩm cầu lông chính hãng và là nơi chia sẻ những kiến thức chuyên nghiệp, uy tín về lĩnh vực cầu lông.
                            </p>
                            <p>
                                Với những hiểu biết lâu năm hoạt động trong lĩnh vực cầu lông, cùng đội ngũ tư vấn chuyên nghiệp, giá cả hợp lý bạn hoàn toàn yên tâm về chất lượng của sản phẩm tại ALC Badminton.
                            </p>
                            <p class="mb-4">
                                <span class="text-danger fw-bold">ALC Badminton</span> cam kết bán những sản phẩm cầu lông chính hãng của những thương hiệu lớn. Không bán hàng kém chất lượng ảnh hưởng uy tín.
                            </p>
                        </div>
                        <div>
<a href="index.php?action=about" class="btn btn-outline-primary rounded-pill px-4 fw-bold">XEM THÊM <i class="bi bi-arrow-right ms-1"></i></a>                        </div>
                    </div>
                    <div class="col-lg-6 overflow-hidden">
                        <img src="public/uploads/image copy 4.png" class="about-img" alt="ALC Badminton Store">
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (empty($_GET['madm']) && empty($_GET['mancc'])): ?>
                
                <h4 class="fw-bold text-danger mb-3"><i class="bi bi-fire"></i> SẢN PHẨM BÁN CHẠY</h4>
                <div class="row mb-5">
                    <?php 
                    $hotProducts = isset($hotProducts) ? $hotProducts : []; 
                    foreach($hotProducts as $p): ?>
                        <div class="col-6 col-md-3 mb-4">
                            <div class="card h-100 product-card shadow-sm">
                                <span class="badge bg-danger position-absolute m-2">HOT</span>
                                <a href="index.php?action=detail&id=<?= $p['MaSP'] ?>">
                                    <?php $img = !empty($p['HinhAnh']) ? "public/uploads/".$p['HinhAnh'] : "public/uploads/default.png"; ?>
                                    <img src="<?= $img ?>" class="card-img-top p-4" style="height:250px; object-fit:contain" alt="<?= htmlspecialchars($p['TenSP']) ?>">
                                </a>
                                <div class="card-body text-center d-flex flex-column">
                                    <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($p['TenSP']) ?></h6>
                                    <p class="text-danger fw-bold mt-auto mb-1"><?= number_format($p['Gia']) ?>đ</p>
                                    <small class="text-muted mb-2">Kho: <?= $p['SoLuong'] ?></small>
                                    <a href="index.php?action=add_to_cart&id=<?= $p['MaSP'] ?>" class="btn btn-buy btn-sm w-100 fw-bold">MUA NGAY</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h4 class="fw-bold text-primary mb-3"><i class="bi bi-tags-fill"></i> GIẢM GIÁ CỰC SỐC</h4>
                <div class="row mb-5">
                    <?php 
                    $saleList = isset($saleProducts) && !empty($saleProducts) ? $saleProducts : (isset($products) ? array_slice($products, 0, 4) : []);
                    foreach($saleList as $p): ?>
                        <div class="col-6 col-md-3 mb-4">
                            <div class="card h-100 product-card shadow-sm">
                                <span class="badge bg-warning text-dark position-absolute m-2">-15%</span>
                                <a href="index.php?action=detail&id=<?= $p['MaSP'] ?>">
                                    <?php $img = !empty($p['HinhAnh']) ? "public/uploads/".$p['HinhAnh'] : "public/uploads/default.png"; ?>
                                    <img src="<?= $img ?>" class="card-img-top p-4" style="height:250px; object-fit:contain" alt="<?= htmlspecialchars($p['TenSP']) ?>">
                                </a>
                                <div class="card-body text-center d-flex flex-column">
                                    <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($p['TenSP']) ?></h6>
                                    <p class="text-danger fw-bold mt-auto mb-3">
                                        <?= number_format($p['Gia']) ?>đ 
                                        <small class="text-decoration-line-through text-muted ms-1"><?= number_format($p['Gia']*1.15) ?>đ</small>
                                    </p>
                                    <a href="index.php?action=add_to_cart&id=<?= $p['MaSP'] ?>" class="btn btn-buy btn-sm w-100 fw-bold">MUA NGAY</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h4 class="fw-bold mb-3"><i class="bi bi-stars"></i> SẢN PHẨM MỚI NHẤT</h4>
                <div class="row">
                    <?php 
                    $recentList = isset($recentProducts) ? $recentProducts : [];
                    if (!empty($recentList)): 
                        foreach($recentList as $p): ?>
                            <div class="col-6 col-md-3 mb-4">
                                <div class="card h-100 product-card shadow-sm">
                                    <span class="badge bg-success position-absolute m-2">MỚI</span>
                                    <a href="index.php?action=detail&id=<?= $p['MaSP'] ?>">
                                        <?php $img = !empty($p['HinhAnh']) ? "public/uploads/".$p['HinhAnh'] : "public/uploads/default.png"; ?>
                                        <img src="<?= $img ?>" class="card-img-top p-4" style="height:250px; object-fit:contain" alt="<?= htmlspecialchars($p['TenSP']) ?>">
                                    </a>
                                    <div class="card-body text-center d-flex flex-column">
                                        <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($p['TenSP']) ?></h6>
                                        <p class="text-danger fw-bold mt-auto mb-3"><?= number_format($p['Gia']) ?>đ</p>
                                        <a href="index.php?action=add_to_cart&id=<?= $p['MaSP'] ?>" class="btn btn-buy btn-sm w-100 fw-bold">MUA NGAY</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">Đang cập nhật sản phẩm mới...</p>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-4 mb-5">
                    <a href="index.php?action=home&madm=all" class="btn btn-outline-dark px-5 rounded-pill fw-bold">XEM THÊM TẤT CẢ</a>
                </div>

            <?php else: ?>
                <h4 class="fw-bold mb-4">DANH SÁCH SẢN PHẨM</h4>
                <div class="row">
                    <?php if(!empty($products)): foreach($products as $p): ?>
                        <div class="col-6 col-md-3 mb-4">
                            <div class="card h-100 product-card shadow-sm">
                                <a href="index.php?action=detail&id=<?= $p['MaSP'] ?>">
                                    <?php $img = !empty($p['HinhAnh']) ? "public/uploads/".$p['HinhAnh'] : "public/uploads/default.png"; ?>
                                    <img src="<?= $img ?>" class="card-img-top p-4" style="height:250px; object-fit:contain" alt="<?= htmlspecialchars($p['TenSP']) ?>">
                                </a>
                                <div class="card-body text-center d-flex flex-column">
                                    <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($p['TenSP']) ?></h6>
                                    <p class="text-danger fw-bold mt-auto mb-3"><?= number_format($p['Gia']) ?>đ</p>
                                    <a href="index.php?action=add_to_cart&id=<?= $p['MaSP'] ?>" class="btn btn-buy btn-sm w-100 fw-bold">MUA NGAY</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">Không tìm thấy sản phẩm nào trong danh mục này.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <h4 class="fw-bold mb-4">KẾT QUẢ TÌM KIẾM: "<?= htmlspecialchars($_POST['keyword']) ?>"</h4>
            <div class="row">
                <?php if(!empty($products)): foreach($products as $p): ?>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="card h-100 product-card shadow-sm">
                            <a href="index.php?action=detail&id=<?= $p['MaSP'] ?>">
                                <?php $img = !empty($p['HinhAnh']) ? "public/uploads/".$p['HinhAnh'] : "public/uploads/default.png"; ?>
                                <img src="<?= $img ?>" class="card-img-top p-4" style="height:250px; object-fit:contain" alt="<?= htmlspecialchars($p['TenSP']) ?>">
                            </a>
                            <div class="card-body text-center d-flex flex-column">
                                <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($p['TenSP']) ?></h6>
                                <p class="text-danger fw-bold mt-auto mb-3"><?= number_format($p['Gia']) ?>đ</p>
                                <a href="index.php?action=add_to_cart&id=<?= $p['MaSP'] ?>" class="btn btn-buy btn-sm w-100 fw-bold">MUA NGAY</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-search fs-1 text-muted"></i>
                        <p class="text-muted mt-3">Không tìm thấy sản phẩm nào phù hợp.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="index.php">
                <div class="modal-body p-5 text-center">
                    <h4 class="fw-bold mb-4">ĐĂNG NHẬP HỆ THỐNG</h4>
                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold">Tên đăng nhập</label>
                        <input type="text" name="user" class="form-control" placeholder="Nhập tài khoản" required>
                    </div>  
                    <div class="mb-4 text-start">
                        <label class="form-label small fw-bold">Mật khẩu</label>
                        <input type="password" name="pass" class="form-control" placeholder="Nhập mật khẩu" required>
                    </div>
                    <button type="submit" name="login_submit" class="btn btn-primary w-100 py-2 fw-bold">VÀO CỬA HÀNG</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer-section bg-dark text-white pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold text-uppercase mb-4" style="color: #ed1c24;">ALC Badminton</h5>
                    <p class="small text-secondary">
                        Hệ thống cửa hàng cầu lông uy tín hàng đầu, chuyên cung cấp vợt, giày và phụ kiện chính hãng từ các thương hiệu lớn như Yonex, Victor, Lining.
                    </p>
                    <div class="contact-info small">
                        <p><i class="bi bi-geo-alt-fill me-2 text-danger"></i> Địa chỉ: Hà Nội, Việt Nam</p>
                        <p><i class="bi bi-telephone-fill me-2 text-danger"></i> Hotline: 0364057888</p>
                        <p><i class="bi bi-envelope-fill me-2 text-danger"></i> Email: alcbadminton@gmail.com</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold text-uppercase mb-4 border-bottom border-secondary pb-2">Chính sách</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Thông tin về vận chuyển và giao nhận</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Chính sách đổi trả, hoàn tiền</a></li>
<li><a href="index.php?action=policy"><i class="bi bi-chevron-right me-2"></i>Chính sách bảo hành</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Chính sách xử lý khiếu nại</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Chính sách vận chuyển</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Điều khoản sử dụng</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Chính sách bảo mật thông tin</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold text-uppercase mb-4 border-bottom border-secondary pb-2">Hướng dẫn</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Cách chọn giày cho người mới</a></li>
<li><a href="index.php?action=guide"><i class="bi bi-chevron-right me-2"></i>Hướng dẫn chọn vợt cầu lông</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Hướng dẫn thanh toán</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Kiểm tra bảo hành</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>Kiểm tra đơn hàng</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right me-2"></i>HƯỚNG DẪN MUA HÀNG</a></li>
                    </ul>
                </div>
            </div>

            <hr class="border-secondary mt-4">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="small mb-0 text-secondary">&copy; 2026 ALC Badminton. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="social-icons">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>