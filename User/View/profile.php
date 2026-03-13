<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Hồ sơ cá nhân | ACL BADMINTON</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #003366;
            --primary-light: #0052a3;
            --accent: #ee4d2d;
            --bg: #f4f7fa;
            --glass: rgba(255, 255, 255, 0.95);
        }

        body { 
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .animate-in { animation: slideUp 0.8s cubic-bezier(0.2, 1, 0.3, 1); }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        }

        .avatar-ring {
            position: relative; width: 100px; height: 100px; margin: 0 auto;
            padding: 5px; border: 3px dashed var(--primary); border-radius: 50%;
        }

        .avatar-circle {
            width: 100%; height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem;
        }

        .status-dot {
            position: absolute; bottom: 5px; right: 5px;
            width: 18px; height: 18px;
            background: #22c55e; border: 3px solid #fff; border-radius: 50%;
        }

        .nav-item {
            display: flex; align-items: center; padding: 14px 20px;
            margin-bottom: 8px; text-decoration: none; color: #64748b;
            border-radius: 14px; transition: 0.3s; font-weight: 600;
        }

        .nav-item i { font-size: 1.2rem; margin-right: 15px; }
        .nav-item:hover, .nav-item.active { background: rgba(0, 51, 102, 0.08); color: var(--primary); }

        .card-header-gradient { background: linear-gradient(135deg, #001a33 0%, #003366 100%); }

        .input-wrapper {
            display: flex; align-items: center; background: #f8fafc;
            border: 2px solid #e2e8f0; border-radius: 16px;
            padding: 0 18px; transition: 0.3s;
        }
        .input-wrapper i { color: #94a3b8; font-size: 1.1rem; }
        .custom-input {
            border: none; background: transparent; width: 100%;
            padding: 14px 15px; outline: none; font-weight: 600; color: #1e293b;
        }
        .input-wrapper:focus-within {
            border-color: var(--primary); background: #fff;
            box-shadow: 0 0 0 5px rgba(0, 51, 102, 0.1);
        }

        .btn-glow-primary {
            background: var(--primary); color: white; border: none;
            padding: 10px 10px 10px 30px; border-radius: 50px;
            font-weight: 700; display: flex; align-items: center; gap: 15px;
            transition: 0.4s; cursor: pointer;
        }
        .btn-icon {
            width: 35px; height: 35px; background: rgba(255,255,255,0.2);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .btn-glow-primary:hover {
            transform: scale(1.03); box-shadow: 0 15px 30px rgba(0, 51, 102, 0.3);
            background: #00264d;
        }

        .toast-fancy {
            position: fixed; top: 30px; right: -400px;
            background: #1e293b; color: #fff; padding: 15px 25px;
            border-radius: 12px; z-index: 10000;
            transition: 0.5s cubic-bezier(0.18, 0.89, 0.32, 1.28);
            display: flex; align-items: center; font-weight: 600;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .toast-fancy.show { right: 30px; }
        
        .security-badge { font-size: 0.9rem; color: #64748b; display: flex; align-items: center; gap: 8px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">ACL BADMINTON</a>
            <div class="ms-auto text-white">
                <a href="index.php" class="text-white text-decoration-none"><i class="bi bi-house-door-fill me-1"></i> Trang chủ</a>
            </div>
        </div>
    </nav>

    <div class="profile-page-wrapper">
        <div class="container py-5 animate-in">
            <div class="row g-4">
                <div class="col-lg-4 col-xl-3">
                    <div class="glass-card sidebar-card text-center p-4">
                        <div class="avatar-section mb-4">
                            <div class="avatar-ring">
                                <div class="avatar-circle">
                                    <i class="bi bi-person-vcard text-white"></i>
                                </div>
                                <div class="status-dot"></div>
                            </div>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($user['TenKH'] ?? 'Thành viên') ?></h5>
                        <p class="text-muted small mb-4">Email: <span class="text-primary fw-medium"><?= htmlspecialchars($user['Email'] ?? '') ?></span></p>
                        
                        <div class="nav-menu text-start">
                            <a href="index.php?action=profile" class="nav-item active">
                                <i class="bi bi-shield-lock"></i> <span>Hồ sơ bảo mật</span>
                            </a>
                            <a href="index.php?action=history" class="nav-item">
                                <i class="bi bi-receipt"></i> <span>Đơn hàng của tôi</span>
                            </a>
                            <a href="index.php?action=logout" class="nav-item text-danger">
                                <i class="bi bi-power"></i> <span>Đăng xuất</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-xl-9">
                    <div class="glass-card main-profile-card overflow-hidden">
                        <div class="card-header-gradient p-4 p-md-5">
                            <h3 class="fw-bold text-white mb-2">Cài Đặt Tài Khoản</h3>
                            <p class="text-white-50 m-0">Quản lý thông tin cá nhân và địa chỉ giao hàng của bạn</p>
                        </div>
                        
                        <div class="p-4 p-md-5">
                            <form action="index.php?action=profile" method="POST" id="fancyProfileForm">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="floating-group">
                                            <label class="small fw-bold text-secondary mb-2">HỌ VÀ TÊN</label>
                                            <div class="input-wrapper">
                                                <i class="bi bi-person-fill"></i>
                                                <input type="text" name="TenKH" class="custom-input" value="<?= htmlspecialchars($user['TenKH'] ?? '') ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="floating-group">
                                            <label class="small fw-bold text-secondary mb-2">SỐ ĐIỆN THOẠI</label>
                                            <div class="input-wrapper">
                                                <i class="bi bi-telephone-fill"></i>
                                                <input type="text" name="SoDienThoai" class="custom-input" value="<?= htmlspecialchars($user['SoDienThoai'] ?? '') ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="floating-group">
                                            <label class="small fw-bold text-secondary mb-2">ĐỊA CHỈ EMAIL (Không thể thay đổi)</label>
                                            <div class="input-wrapper">
                                                <i class="bi bi-envelope-at-fill"></i>
                                                <input type="email" name="Email" class="custom-input" value="<?= htmlspecialchars($user['Email'] ?? '') ?>" readonly style="background-color: #f1f1f1; cursor: not-allowed;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="floating-group">
                                            <label class="small fw-bold text-secondary mb-2">ĐỊA CHỈ (Số nhà, tên đường...)</label>
                                            <div class="input-wrapper align-items-start py-2">
                                                <i class="bi bi-geo-alt-fill mt-2"></i>
                                                <textarea name="DiaChi" class="custom-input" rows="2" required><?= htmlspecialchars($user['DiaChi'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="floating-group">
                                            <label class="small fw-bold text-secondary mb-2">QUẬN / HUYỆN</label>
                                            <div class="input-wrapper">
                                                <i class="bi bi-map-fill"></i>
                                                <input type="text" name="QuanHuyen" class="custom-input" value="<?= htmlspecialchars($user['QuanHuyen'] ?? '') ?>" placeholder="VD: Thanh Trì">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="floating-group">
                                            <label class="small fw-bold text-secondary mb-2">TỈNH / THÀNH PHỐ</label>
                                            <div class="input-wrapper">
                                                <i class="bi bi-building-fill"></i>
                                                <input type="text" name="TinhThanh" class="custom-input" value="<?= htmlspecialchars($user['TinhThanh'] ?? '') ?>" placeholder="VD: Hà Nội">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 pt-4 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                                    <div class="security-badge">
                                        <i class="bi bi-shield-fill-check text-success"></i>
                                        <span>Thông tin của bạn được bảo mật tuyệt đối</span>
                                    </div>
                                    <button type="submit" name="update_profile" class="btn-glow-primary">
                                        <span>CẬP NHẬT NGAY</span>
                                        <div class="btn-icon"><i class="bi bi-arrow-right-short"></i></div>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="successToast" class="toast-fancy <?= (isset($_GET['msg']) && $_GET['msg']=='success') ? 'show' : '' ?>">
        <i class="bi bi-check-circle-fill me-2 text-success"></i> Đã lưu thay đổi thành công!
    </div>

    <script>
        // Hiệu ứng khi submit
        document.getElementById('fancyProfileForm').addEventListener('submit', function(e) {
            const btn = this.querySelector('button[name="update_profile"]');
            const span = btn.querySelector('span');
            span.innerHTML = 'ĐANG LƯU...';
            btn.style.opacity = '0.8';
            // Không set disabled ngay lập tức để form kịp gửi POST
        });

        // Tự động ẩn Toast thành công và làm sạch URL
        const toast = document.getElementById('successToast');
        if (toast && toast.classList.contains('show')) {
            setTimeout(() => {
                toast.classList.remove('show');
                const url = new URL(window.location);
                url.searchParams.delete('msg');
                window.history.replaceState({}, '', url);
            }, 3000);
        }

        // Hiệu ứng di chuyển nhẹ sidebar
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('mouseenter', () => { 
                if(!item.classList.contains('active')) item.style.transform = 'translateX(8px)'; 
            });
            item.addEventListener('mouseleave', () => { 
                item.style.transform = 'translateX(0)'; 
            });
        });
    </script>
</body>
</html>