<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Badminton Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .auth-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; margin: auto; background: #fff; overflow: hidden; }
        .auth-header { background: #003366; color: white; padding: 30px; text-align: center; }
        .auth-body { padding: 40px; }
        .form-control { border-radius: 10px; padding: 12px; background: #f8f9fa; border: 1px solid #eee; }
        .btn-auth { background: #003366; color: white; border-radius: 10px; padding: 12px; font-weight: bold; width: 100%; border: none; transition: 0.3s; }
        .btn-auth:hover { background: #002244; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h4 class="fw-bold mb-0">ĐĂNG NHẬP</h4>
            <small>Hệ thống quản lý & mua sắm</small>
        </div>
        <div class="auth-body">
            <form action="index.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Tên đăng nhập</label>
                    <input type="text" name="user" class="form-control" placeholder="Nhập tài khoản" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Mật khẩu</label>
                    <input type="password" name="pass" class="form-control" placeholder="Nhập mật khẩu" required>
                </div>
                <div class="text-end mb-4">
                    <a href="index.php?action=forgot_password" class="text-muted small text-decoration-none italic">Quên mật khẩu?</a>
                </div>
                
                <button type="submit" name="login_submit" class="btn-auth mb-3">VÀO CỬA HÀNG</button>
            </form>
            <p class="text-center small">Chưa có tài khoản? <a href="index.php?action=register" class="text-danger fw-bold text-decoration-none">Đăng ký ngay</a></p>
        </div>
        <div class="text-center pb-4">
            <a href="index.php" class="text-muted small text-decoration-none">← Quay lại trang chủ</a>
        </div>
    </div>
</body>
</html>