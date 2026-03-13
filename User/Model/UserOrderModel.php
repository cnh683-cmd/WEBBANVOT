<?php
$dbConfig = __DIR__ . '/../../config/db.php';
if (file_exists($dbConfig)) { require_once $dbConfig; }

class UserOrderModel {
    private $conn;

    public function __construct() {
        if (!class_exists('Database')) {
            $path = __DIR__ . '/../../config/db.php';
            if (file_exists($path)) require_once $path;
        }
        if (class_exists('Database')) {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
    }

    public function getConnection() { return $this->conn; }

    public function getOrdersByUserId($userId, $status = 'all') {
        $sql = "SELECT * FROM donhang WHERE MaKH = :id ORDER BY NgayDat DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countOrdersByStatus($userId) {
        $sql = "SELECT TrangThai, COUNT(*) as total FROM donhang WHERE MaKH = :id GROUP BY TrangThai";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $counts = [];
        foreach ($results as $row) { $counts[$row['TrangThai']] = $row['total']; }
        return $counts;
    }

    public function getOrderItems($orderId) {
        $sql = "SELECT c.*, s.TenSP, s.HinhAnh FROM chitietdonhang c JOIN sanpham s ON c.MaSP = s.MaSP WHERE c.MaDonHang = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getOrderById($id) {
        $sql = "SELECT * FROM donhang WHERE MaDonHang = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePaymentStatus($orderId, $status) {
        $sql = "UPDATE donhang SET TrangThai = :status, KhachDaXem = 0 WHERE MaDonHang = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $orderId]);
    }

    public function createOrder($data, $cart) {
        try {
            $this->conn->beginTransaction();
            $sql = "INSERT INTO donhang (NgayDat, TongTien, TrangThai, SDT, PhuongThucTT, TenKH, DiaChi, GhiChu, Email, MaKH, PhiShip, GiamGia, CodeVoucher) 
                    VALUES (NOW(), :TongTien, 'ChoDuyet', :SDT, :PhuongThucTT, :TenKH, :DiaChi, :GhiChu, :Email, :MaKH, 30000, :GiamGia, :CodeVoucher)";
            $stmt = $this->conn->prepare($sql);
            $maKH = (!empty($data['MaKH']) && $data['MaKH'] > 0) ? $data['MaKH'] : null;
            $params = [
                ':TongTien' => $data['TongTien'], ':SDT' => $data['SDT'], ':PhuongThucTT' => $data['PhuongThucTT'],
                ':TenKH' => $data['TenKH'], ':DiaChi' => $data['DiaChi'], ':GhiChu' => $data['GhiChu'],
                ':Email' => $data['Email'], ':MaKH' => $maKH, ':GiamGia' => $data['GiamGia'], ':CodeVoucher' => $data['CodeVoucher']
            ];
            if (!$stmt->execute($params)) { $this->conn->rollBack(); return false; }
            $orderId = $this->conn->lastInsertId();
            
            $stmtDetail = $this->conn->prepare("INSERT INTO chitietdonhang (MaDonHang, MaSP, SoLuong, DonGia) VALUES (:MaDonHang, :MaSP, :SoLuong, :DonGia)");
            $stmtTruKho = $this->conn->prepare("UPDATE sanpham SET SoLuong = SoLuong - :qty WHERE MaSP = :id");
            foreach ($cart as $item) {
                $stmtDetail->execute([':MaDonHang' => $orderId, ':MaSP' => $item['id'], ':SoLuong' => $item['qty'], ':DonGia' => $item['price']]);
                $stmtTruKho->execute([':qty' => $item['qty'], ':id' => $item['id']]);
            }
            $this->conn->commit();
            return $orderId;
        } catch (Exception $e) { $this->conn->rollBack(); return false; }
    }

    public function deleteOrderPermanently($orderId) {
        try {
            $this->conn->beginTransaction();
            $items = $this->getOrderItems($orderId);
            $stmtUpdateStock = $this->conn->prepare("UPDATE sanpham SET SoLuong = SoLuong + :qty WHERE MaSP = :id");
            foreach ($items as $item) { $stmtUpdateStock->execute([':qty' => $item['SoLuong'], ':id' => $item['MaSP']]); }
            $this->conn->prepare("DELETE FROM chitietdonhang WHERE MaDonHang = :id")->execute([':id' => $orderId]);
            $this->conn->prepare("DELETE FROM donhang WHERE MaDonHang = :id AND TrangThai = 'ChoDuyet'")->execute([':id' => $orderId]);
            $this->conn->commit();
            return true;
        } catch (Exception $e) { $this->conn->rollBack(); return false; }
    }
    public function decreaseVoucherQuantity($code) {
        $sql = "UPDATE khuyenmai SET SoLuong = SoLuong - 1 WHERE Code = :code AND SoLuong > 0";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':code' => $code]);
    }

    public function checkVoucher($code) {
        $sql = "SELECT * FROM khuyenmai WHERE Code = :code AND TrangThai = 1 AND (SoLuong > 0 OR SoLuong IS NULL)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':code' => $code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getActiveVouchers() {
        $sql = "SELECT * FROM khuyenmai 
                WHERE TrangThai = 1 
                AND (SoLuong > 0 OR SoLuong IS NULL) 
                AND NgayBatDau <= CURDATE() 
                AND NgayKetThuc >= CURDATE()";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // ------------------------------------------------

    public function countUnreadNotifications($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM donhang WHERE MaKH = :id AND KhachDaXem = 0");
            $stmt->execute([':id' => $userId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (Exception $e) { return 0; }
    }

    public function markAsRead($userId, $statusTab) {
        if ($statusTab === 'all') { return; } 

        if ($statusTab === 'ChoDuyet') {
            $sql = "UPDATE donhang SET KhachDaXem = 3 WHERE MaKH = :uid AND TrangThai = 'ChoDuyet' AND KhachDaXem = 0";
        } 
        elseif ($statusTab === 'DangGiao') {
            $sql = "UPDATE donhang SET KhachDaXem = 3 WHERE MaKH = :uid AND TrangThai = 'DangGiao' AND KhachDaXem = 0";
        } 
        elseif ($statusTab === 'Huy') {
            $sql = "UPDATE donhang SET KhachDaXem = 3 WHERE MaKH = :uid AND TrangThai = 'Huy' AND KhachDaXem = 0";
        }

        elseif ($statusTab === 'DaThanhToan') {
            $sql1 = "UPDATE donhang SET KhachDaXem = 3 WHERE MaKH = :uid AND TrangThai = 'DaThanhToan' AND KhachDaXem = 0";
            try { $this->conn->prepare($sql1)->execute([':uid' => $userId]); } catch(Exception $e) {}

            $sql2 = "UPDATE donhang SET KhachDaXem = CASE WHEN KhachDaXem = 0 THEN 1 WHEN KhachDaXem = 2 THEN 3 ELSE KhachDaXem END
                     WHERE MaKH = :uid AND TrangThai = 'DaGiao' AND PhuongThucTT = 'cod' AND KhachDaXem IN (0, 2)";
            try { $this->conn->prepare($sql2)->execute([':uid' => $userId]); } catch(Exception $e) {}
        }

        elseif ($statusTab === 'HoanThanh') {
            $sql1 = "UPDATE donhang SET KhachDaXem = 3 WHERE MaKH = :uid AND TrangThai = 'DaGiao' AND PhuongThucTT != 'cod' AND KhachDaXem = 0";
            try { $this->conn->prepare($sql1)->execute([':uid' => $userId]); } catch(Exception $e) {}

            $sql2 = "UPDATE donhang SET KhachDaXem = CASE WHEN KhachDaXem = 0 THEN 2 WHEN KhachDaXem = 1 THEN 3 ELSE KhachDaXem END
                     WHERE MaKH = :uid AND TrangThai = 'DaGiao' AND PhuongThucTT = 'cod' AND KhachDaXem IN (0, 1)";
            try { $this->conn->prepare($sql2)->execute([':uid' => $userId]); } catch(Exception $e) {}
        }

        if (isset($sql) && $sql !== "") {
            try { $this->conn->prepare($sql)->execute([':uid' => $userId]); } catch(Exception $e) {}
        }
    }
}
?>