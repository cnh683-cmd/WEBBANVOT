<?php
class ReviewUser {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    /**
     * Lấy danh sách đánh giá
     */
    public function getReviewsByProduct($maSP) {
        $sql = "SELECT d.*, k.TenKH 
                FROM danhgia d 
                LEFT JOIN khachhang k ON d.MaKH = k.MaKH 
                WHERE d.MaSP = :maSP 
                ORDER BY d.NgayDanhGia DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':maSP' => $maSP]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lưu đánh giá mới vào Database
     */
    public function postReview($maKH, $maSP, $soSao, $noiDung, $hinhAnh = null) {
        try {
            $sql = "INSERT INTO danhgia (MaKH, MaSP, SoSao, NoiDung, HinhAnh, NgayDanhGia, TrangThai) 
                    VALUES (:maKH, :maSP, :soSao, :noiDung, :hinhAnh, NOW(), 1)"; 
            
            $stmt = $this->db->prepare($sql);
            
            // Gán giá trị cụ thể
            $params = [
                ':maKH'    => (int)$maKH,
                ':maSP'    => (int)$maSP,
                ':soSao'   => (int)$soSao,
                ':noiDung' => $noiDung,
                ':hinhAnh' => $hinhAnh
            ];
            
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Lỗi SQL Review: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Tính điểm trung bình cộng
     */
    public function getAverageRating($maSP) {
        $sql = "SELECT AVG(SoSao) as AverageRating FROM danhgia WHERE MaSP = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$maSP]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['AverageRating'] ? round((float)$result['AverageRating'], 1) : 0;
    }
}
?>