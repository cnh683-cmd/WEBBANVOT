<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản - Badminton Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .auth-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; margin: auto; background: #fff; overflow: hidden; }
        .auth-header { background: #d0021b; color: white; padding: 30px; text-align: center; }
        .auth-body { padding: 40px; }
        .form-control { border-radius: 5px; padding: 12px; background: #fff; border: 1px solid #ced4da; margin-bottom: 5px; }
        .form-control:focus { box-shadow: none; border-color: #d0021b; }
        .btn-auth { background: #f15a24; color: white; border-radius: 5px; padding: 12px; font-weight: bold; width: 100%; border: none; transition: 0.3s; text-transform: uppercase; margin-top: 10px; }
        .btn-auth:hover { background: #d64d1d; transform: translateY(-1px); }
        .validation-note { font-size: 0.75rem; color: #6c757d; margin-bottom: 10px; display: block; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h4 class="fw-bold mb-0">ĐĂNG KÝ</h4>
            <div style="width: 40px; height: 3px; background: #f15a24; margin: 10px auto;"></div>
        </div>
        <div class="auth-body">
            <p class="text-center small mb-4">Đã có tài khoản, đăng nhập <a href="index.php?action=login" style="color: #f15a24; text-decoration: none;">tại đây</a></p>
            
            <form action="index.php?action=register_process" method="POST" id="registerForm">
                <div class="mb-3">
                    <input type="text" name="reg_user" class="form-control" placeholder="Nhập tên của bạn (*)" required>
                </div>
                
                <div class="mb-3">
                    <input type="email" name="reg_email" class="form-control" placeholder="Nhập email của bạn (*)" required>
                </div>

                <div class="mb-3">
                    <input type="text" name="reg_sdt" class="form-control" 
                           placeholder="Số điện thoại" 
                           pattern="[0-9]{10}" 
                           title="Số điện thoại phải bao gồm đúng 10 chữ số" required>
                    <small class="validation-note">Ví dụ: 0901234567 (10 chữ số)</small>
                </div>

                <div class="mb-3">
                    <input type="password" name="reg_pass" id="reg_pass" class="form-control" 
                           placeholder="Mật khẩu" 
                           pattern="(?=.*[A-Z])(?=.*[!@#$%^&*]).{7,}" 
                           title="Mật khẩu phải trên 6 ký tự, có ít nhất 1 chữ hoa và 1 ký tự đặc biệt" required>
                    <small class="validation-note">Trên 6 ký tự, 1 chữ hoa, 1 ký tự đặc biệt (!@#$%^&*)</small>
                </div>

                <div class="mb-4">
                    <input type="password" name="reg_repass" id="reg_repass" class="form-control" placeholder="Nhập lại mật khẩu" required>
                </div>

                <button type="submit" name="register_submit" class="btn-auth mb-3">ĐĂNG KÝ</button>
            </form>
        </div>
        <div class="text-center pb-4">
            <a href="index.php" class="text-muted small text-decoration-none">← Quay lại trang chủ</a>
        </div>
    </div>

    <script>
        // Kiểm tra khớp mật khẩu trước khi gửi form
        document.getElementById('registerForm').onsubmit = function(e) {
            const pass = document.getElementById('reg_pass').value;
            const repass = document.getElementById('reg_repass').value;

            if (pass !== repass) {
                alert("Mật khẩu nhập lại không khớp. Vui lòng kiểm tra lại!");
                e.preventDefault(); // Ngăn form gửi đi
                return false;
            }
            return true;
        };
    </script>
</body>
</html>