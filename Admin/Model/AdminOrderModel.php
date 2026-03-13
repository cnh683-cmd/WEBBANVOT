<?php
// Kiểm tra và nạp file cấu hình Database
if (!class_exists('Database')) {
    // Sử dụng __DIR__ để xác định đường dẫn tuyệt đối từ thư mục hiện tại
    $dbPath = __DIR__ . '/../../config/db.php';
    if (file_exists($dbPath)) {
        require_once $dbPath;
    }
}

class AdminOrderModel {
    private $conn;

    public function __construct() {
        // Khởi tạo kết nối thông qua lớp Database
        if (class_exists('Database')) {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
    }

    // --- [THÊM MỚI] Hàm này giúp Controller dùng chung kết nối với Model ---
    public function getConnection() {
        return $this->conn;
    }

    /**
     * Lấy danh sách đơn hàng có lọc theo từ khóa và trạng thái
     */
    public function getAllOrders($keyword = null, $status = null) {
        $sql = "SELECT * FROM donhang WHERE 1=1"; 
        
        // 1. Tìm kiếm theo từ khóa
        if ($keyword && !empty($keyword)) {
            $sql .= " AND (MaDonHang LIKE :kw OR TenKH LIKE :kw OR SDT LIKE :kw)";
        }
        
        // 2. Lọc theo trạng thái (Nhận giá trị 'ChoDuyet' từ View gửi sang)
        if ($status && !empty($status) && $status != 'all') {
            $sql .= " AND TrangThai = :status";
        }
        
        $sql .= " ORDER BY NgayDat DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if ($keyword && !empty($keyword)) {
            $stmt->bindValue(':kw', "%$keyword%");
        }
        if ($status && !empty($status) && $status != 'all') {
            $stmt->bindValue(':status', $status);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy chi tiết các sản phẩm trong một đơn hàng
     */
    public function getOrderItems($orderId) {
        $sql = "SELECT c.*, s.TenSP, s.HinhAnh 
                FROM chitietdonhang c 
                JOIN sanpham s ON c.MaSP = s.MaSP 
                WHERE c.MaDonHang = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Lấy thông tin tổng quát của một đơn hàng
     */
    public function getOrderById($id) {
        $sql = "SELECT * FROM donhang WHERE MaDonHang = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE donhang SET TrangThai = :status WHERE MaDonHang = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    /**
     * Xóa đơn hàng và chi tiết đơn hàng
     */
    public function deleteOrder($id) {
        try {
            if (!$this->conn) return false;
            
            $this->conn->beginTransaction();
            
            $stmt1 = $this->conn->prepare("DELETE FROM chitietdonhang WHERE MaDonHang = :id");
            $stmt1->execute([':id' => $id]);
            
            $stmt2 = $this->conn->prepare("DELETE FROM donhang WHERE MaDonHang = :id");
            $stmt2->execute([':id' => $id]);
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            if ($this->conn) $this->conn->rollBack();
            return false;
        }
    }
}
?>