<?php
// Nạp Model ReviewUser
require_once __DIR__ . '/../Model/ReviewUser.php';

class ReviewUserController {
    private $model;

    public function __construct($db) {
        $this->model = new ReviewUser($db);
    }

    /**
     * Hiển thị đánh giá trong trang chi tiết sản phẩm
     */
    public function showProductReviews($maSP) {
        $product_reviews = $this->model->getReviewsByProduct($maSP);
        $avgRating = $this->model->getAverageRating($maSP);
        
        $review_view = __DIR__ . '/../View/components/review_section.php';
        if (file_exists($review_view)) {
            include $review_view;
        }
    }

    /**
     * API lấy dữ liệu reviews (dùng cho AJAX nếu cần)
     */
    public function getReviews($maSP) {
        return $this->model->getReviewsByProduct($maSP);
    }

    /**
     * Xử lý gửi đánh giá từ Form (Cả từ trang Chi tiết & Lịch sử)
     */
    public function postReview() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Kiểm tra đăng nhập
            if (!isset($_SESSION['user'])) {
                header("Location: index.php?action=login");
                exit();
            }

            // 2. Lấy và làm sạch dữ liệu
            $maKH = $_SESSION['user']['MaKH'] ?? ($_SESSION['user']['MaTK'] ?? null); 
            $maSP = isset($_POST['maSP']) ? (int)$_POST['maSP'] : 0;
            $soSao = isset($_POST['soSao']) ? (int)$_POST['soSao'] : 5;
            $noiDung = htmlspecialchars(trim($_POST['noiDung'] ?? ''));
            $hinhAnhLuuDB = null;

            // Kiểm tra mã khách hàng
            if (!$maKH) {
                die("<script>alert('Lỗi: Không tìm thấy thông tin khách hàng trong Session!'); history.back();</script>");
            }

            // Kiểm tra mã sản phẩm bắt buộc
            if (!$maSP || $maSP <= 0) {
                die("<script>alert('Lỗi: Không tìm thấy mã sản phẩm hợp lệ (Mã SP = $maSP). Vui lòng kiểm tra lại mảng dữ liệu ở View!'); history.back();</script>");
            }

            // 3. Xử lý Upload ảnh (nếu có)
            if (isset($_FILES['hinhAnh']) && $_FILES['hinhAnh']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['hinhAnh']['tmp_name'];
                $fileName = $_FILES['hinhAnh']['name'];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
                if (in_array($fileExt, $allowedExts)) {
                    $newFileName = 'rev_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
                    
                    // ĐÃ SỬA LẠI ĐƯỜNG DẪN Ở ĐÂY: Lưu thẳng vào public/uploads/
                    $uploadDir = __DIR__ . '/../public/uploads/'; 
                    
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    if (move_uploaded_file($fileTmpPath, $uploadDir . $newFileName)) {
                        $hinhAnhLuuDB = $newFileName;
                    }
                }
            }

            // 4. Lưu vào Database thông qua Model
            $isSuccess = $this->model->postReview($maKH, $maSP, $soSao, $noiDung, $hinhAnhLuuDB);

            // 5. Điều hướng thông minh
            $redirectAction = (isset($_GET['from']) && $_GET['from'] == 'history') ? 'history&status=HoanThanh' : "detail&id=$maSP";
            
            if ($isSuccess) {
                echo "<script>alert('Cảm ơn bạn đã đánh giá sản phẩm!'); window.location.href='index.php?action=$redirectAction';</script>";
            } else {
                echo "<script>alert('Lỗi hệ thống: Không thể lưu đánh giá vào Database. Vui lòng thử lại!'); history.back();</script>";
            }
            exit();
        }
    }
}
?>