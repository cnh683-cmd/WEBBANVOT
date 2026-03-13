<?php
class ProductModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy sản phẩm lọc theo Danh mục và Nhà cung cấp
    public function getProducts($madm = null, $mancc = null) {
        $sql = "SELECT * FROM sanpham WHERE 1=1";
        $params = [];
        
        if ($madm) {
            $sql .= " AND MaDanhMuc = ?";
            $params[] = $madm;
        }
        
        if ($mancc) {
            $sql .= " AND MaNCC = ?";
            $params[] = $mancc;
        }
        
        $sql .= " ORDER BY MaSP DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách thương hiệu (Yonex, Lining...) từ bảng nhacungcap
    public function getBrands() {
        $sql = "SELECT * FROM nhacungcap";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách danh mục (Vợt, Giày...)
    public function getCategories() {
        $sql = "SELECT * FROM danhmuc";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy 4 sản phẩm bán chạy nhất (dựa trên TỔNG SỐ LƯỢNG đã bán của các đơn Đã Giao)
    public function getHotProducts() {
        $sql = "SELECT s.*, SUM(ct.SoLuong) as TongSoLuongBan 
                FROM sanpham s
                JOIN chitietdonhang ct ON s.MaSP = ct.MaSP
                JOIN donhang dh ON ct.MaDonHang = dh.MaDonHang
                WHERE dh.TrangThai = 'DaGiao' 
                GROUP BY s.MaSP
                ORDER BY TongSoLuongBan DESC
                LIMIT 4";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * LẤY SỐ LƯỢNG TỒN KHO CỦA SẢN PHẨM
     * Dùng để kiểm tra trước khi khách đặt hàng
     */
    public function getStockQuantity($maSP) {
        $sql = "SELECT SoLuong FROM sanpham WHERE MaSP = :maSP"; 
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':maSP' => $maSP]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? (int)$result['SoLuong'] : 0;
    }
}
?>