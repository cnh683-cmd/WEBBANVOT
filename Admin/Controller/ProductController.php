<?php
// Gọi file Model vào để tương tác với Database
require_once __DIR__ . '/../Model/Product.php';
class ProductController {
    private $db;
    private $productModel;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
        $this->productModel = new Product($this->db);
    }

    // Hàm xử lý chính cho các thao tác liên quan đến Sản phẩm
    public function handleRequest() {
        // Mặc định action là product_list
        $action = $_GET['action'] ?? 'product_list';

        // ==========================================
        // 1. XỬ LÝ THÊM MỚI SẢN PHẨM
        // ==========================================
        if (isset($_POST['add_sp'])) {
            $ten = trim($_POST['ten']);
            $giaBan = (float)$_POST['gia'];
            $slBan = (int)$_POST['sl'];
            $madm = $_POST['madm'];
            $mancc = $_POST['mancc'];
            $makho = $_POST['makho'];
            $mota = trim($_POST['mota']);
            
            // Lấy dữ liệu ẩn từ Phiếu nhập (được gán bằng Javascript ở View)
            $giaNhap = isset($_POST['gia_nhap_hidden']) ? (float)$_POST['gia_nhap_hidden'] : 0;
            $slNhap = isset($_POST['sl_nhap_hidden']) ? (int)$_POST['sl_nhap_hidden'] : 0;

            // KIỂM TRA ĐIỀU KIỆN
            // Giá bán phải lớn hơn giá nhập
            if ($giaBan <= $giaNhap) {
                echo "<script>alert('Lỗi: Giá bán phải cao hơn giá nhập ({$giaNhap}đ)!'); history.back();</script>";
                exit;
            }
            
            // ĐÃ BỎ KIỂM TRA SỐ LƯỢNG Ở ĐÂY
            // Số lượng bán không được vượt quá số lượng nhập
            // if ($slBan > $slNhap) {
            //     echo "<script>alert('Lỗi: Số lượng xuất bán ({$slBan}) không được lớn hơn số lượng đã nhập ({$slNhap})!'); history.back();</script>";
            //     exit;
            // }

            // Xử lý upload ảnh
            $anh = "";
            if (isset($_FILES['anh']['name']) && $_FILES['anh']['name'] != "") {
                $anh = time() . '_' . basename($_FILES['anh']['name']);
                $target_dir = "public/uploads/";
                // Tạo thư mục nếu chưa có
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                move_uploaded_file($_FILES['anh']['tmp_name'], $target_dir . $anh);
            }

            // Gọi Model để lưu vào Database
            $result = $this->productModel->add($ten, $giaBan, $slBan, $mota, $anh, $madm, $mancc, $makho);

            if ($result) {
                header("Location: index.php?action=product_list&msg=success");
            } else {
                header("Location: index.php?action=product_list&msg=error");
            }
            exit;
        }

        // ==========================================
        // 2. XỬ LÝ CẬP NHẬT (SỬA) SẢN PHẨM
        // ==========================================
        if (isset($_POST['edit_sp'])) {
            $id = $_POST['masp'];
            $ten = trim($_POST['ten']);
            $giaBan = (float)$_POST['gia'];
            $slBan = (int)$_POST['sl'];
            $madm = $_POST['madm'];
            $mancc = $_POST['mancc'];
            $makho = $_POST['makho'];
            $mota = trim($_POST['mota']);

            // Xử lý upload ảnh mới (nếu có)
            $anh = "";
            if (isset($_FILES['anh']['name']) && $_FILES['anh']['name'] != "") {
                $anh = time() . '_' . basename($_FILES['anh']['name']);
                $target_dir = "public/uploads/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                move_uploaded_file($_FILES['anh']['tmp_name'], $target_dir . $anh);
            }

            // Gọi Model để cập nhật
            $result = $this->productModel->update($id, $ten, $giaBan, $slBan, $mota, $anh, $madm, $mancc, $makho);

            if ($result) {
                header("Location: index.php?action=product_list&msg=success");
            } else {
                header("Location: index.php?action=product_list&msg=error");
            }
            exit;
        }

        // ==========================================
        // 3. XỬ LÝ XÓA SẢN PHẨM
        // ==========================================
        if (isset($_GET['del'])) {
            $idDel = $_GET['del'];
            $result = $this->productModel->delete($idDel);
            
            if ($result) {
                header("Location: index.php?action=product_list&msg=success");
            } else {
                echo "<script>alert('Không thể xóa sản phẩm này vì đã phát sinh giao dịch!'); window.location.href='index.php?action=product_list';</script>";
            }
            exit;
        }
        $keyword = $_GET['keyword'] ?? '';
        
        if ($keyword != '') {
            $products = $this->productModel->search($keyword);
        } else {
            $products = $this->productModel->listAll();
        }

        // Lấy dữ liệu cho các thẻ <select>
        $categories = $this->productModel->listCategories();
        $suppliers = $this->productModel->listAllNCC();
        $warehouses = $this->productModel->listAllKho();
        
        $pendingImports = $this->productModel->getPendingImports();
        include __DIR__ . '/../View/product_list.php';    
    }
}
?>