<?php
class Product {

    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    // 1. Danh sách tất cả sản phẩm (kèm thông tin Danh mục, NCC, Kho)
    public function listAll(){
        $sql = "SELECT p.*, d.TenDanhMuc, n.TenNCC, k.TenKho 
                FROM sanpham p 
                LEFT JOIN danhmuc d ON p.MaDanhMuc = d.MaDanhMuc
                LEFT JOIN nhacungcap n ON p.MaNCC = n.MaNCC
                LEFT JOIN kho k ON p.MaKho = k.MaKho
                ORDER BY p.MaSP DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Tìm kiếm sản phẩm theo tên
    public function search($keyword){
        $sql = "SELECT p.*, d.TenDanhMuc, n.TenNCC, k.TenKho
                FROM sanpham p 
                LEFT JOIN danhmuc d ON p.MaDanhMuc = d.MaDanhMuc
                LEFT JOIN nhacungcap n ON p.MaNCC = n.MaNCC
                LEFT JOIN kho k ON p.MaKho = k.MaKho
                WHERE p.TenSP LIKE ?
                ORDER BY p.MaSP DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["%$keyword%"]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Chi tiết một sản phẩm
    public function getDetail($id){
        $sql = "SELECT p.*, d.TenDanhMuc, n.TenNCC 
                FROM sanpham p 
                LEFT JOIN danhmuc d ON p.MaDanhMuc = d.MaDanhMuc 
                LEFT JOIN nhacungcap n ON p.MaNCC = n.MaNCC
                WHERE p.MaSP = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 4. Lấy sản phẩm bán chạy (7 ngày qua)
    public function getBestSelling($limit = 4){
        $sql = "SELECT s.*, SUM(ct.SoLuong) as TongBan
                FROM sanpham s
                JOIN chitietdonhang ct ON s.MaSP = ct.MaSP
                JOIN donhang dh ON ct.MaDonHang = dh.MaDonHang
                WHERE dh.NgayDat >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                AND dh.TrangThai != 'Huy'
                GROUP BY s.MaSP
                ORDER BY TongBan DESC
                LIMIT " . (int)$limit;

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Lấy sản phẩm mới nhất
    public function getNewArrivals($limit = 8){
        $sql = "SELECT * FROM sanpham ORDER BY MaSP DESC LIMIT " . (int)$limit;

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Thêm sản phẩm mới (Đã thêm Try Catch để xử lý trùng lặp)
    public function add($ten, $gia, $sl, $mota, $anh, $madm, $mancc, $makho){
        try {
            $sql = "INSERT INTO sanpham (TenSP, Gia, SoLuong, MoTa, HinhAnh, MaDanhMuc, MaNCC, MaKho)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$ten, $gia, $sl, $mota, $anh, $madm, $mancc, $makho]);
        } catch(PDOException $e) {
            // Lỗi 23000 (1062) là lỗi trùng lặp dữ liệu (Duplicate entry)
            if($e->getCode() == "23000"){ 
                return false;
            }
            // Ném lỗi ra nếu là lỗi khác để dễ gỡ lỗi
            throw $e; 
        }
    }

    // 7. Cập nhật sản phẩm
    public function update($id, $ten, $gia, $sl, $mota, $anh, $madm, $mancc, $makho){
        if($anh != ""){
            $sql = "UPDATE sanpham SET TenSP=?, Gia=?, SoLuong=?, MoTa=?, HinhAnh=?, MaDanhMuc=?, MaNCC=?, MaKho=?
                    WHERE MaSP=?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$ten, $gia, $sl, $mota, $anh, $madm, $mancc, $makho, $id]);
        } else {
            $sql = "UPDATE sanpham SET TenSP=?, Gia=?, SoLuong=?, MoTa=?, MaDanhMuc=?, MaNCC=?, MaKho=?
                    WHERE MaSP=?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$ten, $gia, $sl, $mota, $madm, $mancc, $makho, $id]);
        }
    }

    // 8. Xóa sản phẩm
    public function delete($id){
        try {
            $stmt = $this->conn->prepare("DELETE FROM sanpham WHERE MaSP=?");
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            if($e->getCode() == "23000"){ 
                return false;
            }
            throw $e;
        }
    }

    // 9. Lấy danh sách phiếu nhập (Đã sửa lỗi hiển thị dòng trống)
    public function listStock(){
        // Lấy từ bảng phieunhap làm gốc, chỉ lấy những dòng có phiếu nhập thực sự
        $sql = "SELECT sp.MaSP, sp.TenSP, sp.HinhAnh, sp.SoLuong as TonKho, pn.MaPhieuNhap, pn.NgayNhap, pn.GhiChu, ct.DonGiaNhap
                FROM phieunhap pn
                JOIN chitietphieunhap ct ON pn.MaPhieuNhap = ct.MaPhieuNhap
                JOIN sanpham sp ON ct.MaSP = sp.MaSP
                ORDER BY pn.MaPhieuNhap DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 10. Lấy danh sách kho đơn thuần
    public function listAllKho(){
        return $this->conn->query("SELECT * FROM kho")->fetchAll(PDO::FETCH_ASSOC);
    }

    // 11. Lấy danh mục sản phẩm
    public function listCategories(){
        return $this->conn->query("SELECT MaDanhMuc, TenDanhMuc FROM danhmuc")->fetchAll(PDO::FETCH_ASSOC);
    }

    // 12. Lấy sản phẩm liên quan
    public function getRelated($madm, $excludeId){
        $sql = "SELECT * FROM sanpham WHERE MaDanhMuc=? AND MaSP!=? LIMIT 4";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$madm, $excludeId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 13. Lọc sản phẩm
    public function listByCategory($madm){
        $stmt = $this->conn->prepare("SELECT * FROM sanpham WHERE MaDanhMuc=?");
        $stmt->execute([$madm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listByFilter($madm, $mancc){
        $stmt = $this->conn->prepare("SELECT * FROM sanpham WHERE MaDanhMuc=? AND MaNCC=?");
        $stmt->execute([$madm, $mancc]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 14. Đánh giá
    public function getReviews($maSP){
        $sql = "SELECT dg.*, kh.TenKH FROM danhgia dg
                JOIN khachhang kh ON dg.MaKH = kh.MaKH
                WHERE dg.MaSP = ? ORDER BY dg.NgayDanhGia DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$maSP]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 15. Lấy danh sách Nhà cung cấp
    public function listAllNCC(){
        return $this->conn->query("SELECT * FROM nhacungcap")->fetchAll(PDO::FETCH_ASSOC);
    }

    // 16. Lấy sản phẩm từ phiếu nhập
    public function getPendingImports() {
        $sql = "SELECT ct.MaPhieuNhap, sp.TenSP, ct.DonGiaNhap, ct.SoLuongNhap 
                FROM chitietphieunhap ct
                JOIN sanpham sp ON ct.MaSP = sp.MaSP
                ORDER BY ct.MaPhieuNhap DESC";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>