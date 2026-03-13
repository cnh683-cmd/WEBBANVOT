<?php
class AuthController {
    private $conn;

    public function __construct($db) { 
        $this->conn = $db; 
    }

    public function login($user, $pass) {
        // 1. Tìm tài khoản theo tên đăng nhập
        $sql = "SELECT tk.MaTK, tk.TenDangNhap, tk.MatKhau, tk.VaiTro, tk.TrangThai, 
                       kh.MaKH, kh.TenKH, kh.Email, kh.SoDienThoai, kh.DiaChi, kh.QuanHuyen, kh.TinhThanh, kh.NgayDangKy 
                FROM taikhoan tk
                LEFT JOIN khachhang kh ON tk.MaTK = kh.MaTK 
                WHERE tk.TenDangNhap = ?";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($userData) {
            $isPasswordCorrect = false;

            // 2. Kiểm tra mật khẩu dựa trên VaiTro
            if ($userData['VaiTro'] === 'KHACHHANG') {
                // Khách hàng: Kiểm tra bằng password_verify (vì đã hash)
                if (password_verify($pass, $userData['MatKhau'])) {
                    $isPasswordCorrect = true;
                }
            } else {
                // Admin hoặc vai trò khác: So sánh chuỗi trực tiếp (như cũ)
                if ($pass === $userData['MatKhau']) {
                    $isPasswordCorrect = true;
                }
            }

            // 3. Nếu mật khẩu đúng, thiết lập Session
            if ($isPasswordCorrect) {
                // Xóa mật khẩu khỏi mảng để bảo mật Session
                unset($userData['MatKhau']); 
                $_SESSION['user'] = $userData; 
                return true;
            }
        }
        return false;
    }

    /**
     * Đăng ký tài khoản mới cho Khách Hàng
     * Mật khẩu sẽ được Hash tự động
     */
    public function register($user, $pass, $email, $sdt) {
        try {
            $this->conn->beginTransaction();

            // Kiểm tra trùng tên đăng nhập
            $check = $this->conn->prepare("SELECT MaTK FROM taikhoan WHERE TenDangNhap = ?");
            $check->execute([$user]);
            if ($check->fetch()) return false;

            // --- MÃ HÓA MẬT KHẨU ---
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

            // 1. Chèn vào bảng taikhoan (Vai trò luôn là KHACHHANG)
            $sqlTK = "INSERT INTO taikhoan (TenDangNhap, MatKhau, VaiTro, TrangThai) VALUES (?, ?, 'KHACHHANG', 1)";
            $stmtTK = $this->conn->prepare($sqlTK);
            $stmtTK->execute([$user, $hashedPassword]); 
            
            $maTK = $this->conn->lastInsertId();

            // 2. Chèn vào bảng khachhang
            $sqlKH = "INSERT INTO khachhang (MaTK, TenKH, Email, SoDienThoai, NgayDangKy) VALUES (?, ?, ?, ?, NOW())";
            $stmtKH = $this->conn->prepare($sqlKH);
            $stmtKH->execute([$maTK, $user, $email, $sdt]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
public function forgotPassword($email) {
    // 1. Kiểm tra email có tồn tại trong bảng taikhoan hoặc khachhang không
    $sql = "SELECT * FROM taikhoan tk 
            JOIN khachhang kh ON tk.MaTK = kh.MaTK 
            WHERE kh.Email = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // 2. Logic đơn giản: Đổi mật khẩu về mặc định (Ví dụ: 123456Ab@)
        // Trong thực tế bạn nên dùng PHPMailer để gửi link reset
        $newPass = "123456Ab@"; 
        $hashedPass = password_hash($newPass, PASSWORD_DEFAULT);
        
        $updateSql = "UPDATE taikhoan SET MatKhau = ? WHERE MaTK = ?";
        $updateStmt = $this->db->prepare($updateSql);
        return $updateStmt->execute([$hashedPass, $user['MaTK']]);
    }
    return false;
}
public function resetPasswordByPhone($sdt, $newPassword) {
    // Tìm MaTK dựa trên số điện thoại trong bảng khachhang
    $sql = "SELECT MaTK FROM khachhang WHERE SoDienThoai = ?";
    $stmt = $this->conn->prepare($sql); // Sử dụng conn cho đúng với constructor
    $stmt->execute([$sdt]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $maTK = $user['MaTK'];
        // Mã hóa mật khẩu mới trước khi lưu
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Cập nhật vào bảng taikhoan
        $updateSql = "UPDATE taikhoan SET MatKhau = ? WHERE MaTK = ?";
        $updateStmt = $this->conn->prepare($updateSql);
        return $updateStmt->execute([$hashedPassword, $maTK]);
    }
    return false;
}
    public function updateProfile($id, $ten, $sdt, $diachi, $quanHuyen, $tinhThanh) {
        try {
            $sql = "UPDATE khachhang SET 
                    TenKH = ?, 
                    SoDienThoai = ?, 
                    DiaChi = ?, 
                    QuanHuyen = ?, 
                    TinhThanh = ? 
                    WHERE MaTK = ?";
            
            $stmt = $this->conn->prepare($sql);
            
            if ($stmt->execute([$ten, $sdt, $diachi, $quanHuyen, $tinhThanh, $id])) {
                // Cập nhật Session ngay lập tức
                $_SESSION['user']['TenKH'] = $ten;
                $_SESSION['user']['SoDienThoai'] = $sdt;
                $_SESSION['user']['DiaChi'] = $diachi;
                $_SESSION['user']['QuanHuyen'] = $quanHuyen;
                $_SESSION['user']['TinhThanh'] = $tinhThanh;
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>