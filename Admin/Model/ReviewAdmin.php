<?php
class ReviewAdmin {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }
    public function listAllForAdmin($status_filter = 'all', $keyword = '') {
        $sql = "SELECT r.*, sp.TenSP, sp.HinhAnh, kh.TenKH 
                FROM danhgia r 
                JOIN sanpham sp ON r.MaSP = sp.MaSP 
                JOIN khachhang kh ON r.MaKH = kh.MaKH WHERE 1=1";

        // Lọc theo từ khóa
        if (!empty($keyword)) {
            $sql .= " AND (sp.TenSP LIKE :kw OR r.NoiDung LIKE :kw OR kh.TenKH LIKE :kw)";
        }

        // Lọc theo trạng thái phản hồi
        if ($status_filter == 'replied') {
            $sql .= " AND (r.TraLoi IS NOT NULL AND r.TraLoi <> '')";
        } elseif ($status_filter == 'not_replied') {
            $sql .= " AND (r.TraLoi IS NULL OR r.TraLoi = '')";
        }

        $sql .= " ORDER BY r.MaDanhGia DESC";

        $stmt = $this->db->prepare($sql);
        if (!empty($keyword)) {
            $stmt->bindValue(':kw', "%$keyword%");
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật phản hồi của Admin
     */
    public function updateReply($id, $reply_content) {
        $sql = "UPDATE danhgia SET TraLoi = ? WHERE MaDanhGia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$reply_content, $id]);
    }

    /**
     * Xóa đánh giá
     */
    public function delete($id) {
        $sql = "DELETE FROM danhgia WHERE MaDanhGia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}