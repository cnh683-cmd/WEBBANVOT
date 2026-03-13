<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu - Badminton Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .forgot-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        .btn-primary { background-color: #003060; border: none; padding: 12px; font-weight: bold; }
        .btn-primary:hover { background-color: #002142; }
        .header-box { background: #003060; color: white; margin: -40px -40px 30px -40px; padding: 25px; border-radius: 12px 12px 0 0; text-align: center; }
        .form-label { font-size: 0.9rem; font-weight: 600; color: #333; }
        .form-control { padding: 10px; border-radius: 8px; }
        .input-group .btn-outline-secondary { border-radius: 0 8px 8px 0; }
    </style>
</head>
<body>
    <div class="forgot-container">
        <div class="header-box">
            <h4 class="mb-1">KHÔI PHỤC MẬT KHẨU</h4>
            <small style="opacity: 0.8;">Vui lòng xác thực số điện thoại để tiếp tục</small>
        </div>

        <form action="index.php?action=handle_forgot_password" method="POST">
            <div class="mb-3">
                <label class="form-label">Số điện thoại đăng ký</label>
                <div class="input-group">
                    <input type="text" name="sdt" id="sdt" class="form-control" placeholder="03xxxxxxxx" required>
                    <button class="btn btn-outline-primary" type="button" id="btnSendOTP">Gửi mã</button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Mã xác thực OTP</label>
                <input type="text" name="otp_code" class="form-control" placeholder="Nhập mã 6 chữ số" required>
            </div>

            <hr class="my-4">

            <div class="mb-3">
                <label class="form-label">Mật khẩu mới</label>
                <input type="password" name="new_pass" class="form-control" placeholder="Nhập mật khẩu mới" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Xác nhận mật khẩu mới</label>
                <input type="password" name="re_new_pass" class="form-control" placeholder="Nhập lại mật khẩu mới" required>
            </div>

            <button type="submit" name="reset_submit" class="btn btn-primary w-100 mb-3">ĐỔI MẬT KHẨU</button>
            
            <div class="text-center">
                <a href="index.php?action=login" class="text-decoration-none text-muted small">← Quay lại đăng nhập</a>
            </div>
        </form>
    </div>

    <script>
        // Xử lý nút gửi mã OTP (Giả lập)
        document.getElementById('btnSendOTP').addEventListener('click', function() {
            const sdt = document.getElementById('sdt').value;
            const phoneRegex = /^(0|84)(3|5|7|8|9)([0-9]{8})$/;

            if (!phoneRegex.test(sdt)) {
                alert('Vui lòng nhập đúng định dạng số điện thoại Việt Nam!');
                return;
            }

            // Giả lập trạng thái gửi mã
            this.disabled = true;
            let countdown = 60;
            const timer = setInterval(() => {
                this.innerText = `Gửi lại sau (${countdown}s)`;
                countdown--;
                if (countdown < 0) {
                    clearInterval(timer);
                    this.disabled = false;
                    this.innerText = 'Gửi mã';
                }
            }, 1000);

            alert('Hệ thống đã gửi mã OTP đến số ' + sdt + '\n(Mã giả lập để test: 123456)');
        });
    </script>
</body>
</html>