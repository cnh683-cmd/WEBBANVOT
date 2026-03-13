<?php
// Admin/Controller/StockController.php

require_once __DIR__ . '/../Model/Product.php';

class StockController {

    private $model;
    private $db;

    public function __construct($db){
        // lưu kết nối database
        $this->db = $db;
        // gọi model sản phẩm
        $this->model = new Product($db);
    }

    // Hiển thị danh sách kho + tìm kiếm
    public function index(){
        if(isset($_GET['search']) && $_GET['search'] != ""){
            $keyword = $_GET['search'];
            $products = $this->model->search($keyword);
        }else{
            $products = $this->model->listStock();
        }

        // lấy nhà cung cấp
        $nccs = $this->db->query("SELECT * FROM nhacungcap")->fetchAll(PDO::FETCH_ASSOC);

        // lấy kho
        $khos = $this->db->query("SELECT * FROM kho")->fetchAll(PDO::FETCH_ASSOC);

        // lấy sản phẩm
        $spList = $this->db->query("SELECT * FROM sanpham")->fetchAll(PDO::FETCH_ASSOC);

        include __DIR__ . '/../View/stock_list.php';
    }

    // Xuất kho (trừ tồn)
    public function update(){
        if(isset($_POST['id']) && isset($_POST['qty'])){
            $id = (int)$_POST['id'];
            $qty = (int)$_POST['qty'];

            if($qty > 0){
                $this->model->updateStock($id,$qty);
            }
        }
        header("Location:index.php?action=stock");
        exit();
    }

    // Nhập kho
    public function import(){
        $mancc   = $_POST['mancc'] ?? null;
        $makho   = $_POST['makho'] ?? null;
        $masp    = $_POST['masp'] ?? null; // Đã đổi từ tensp sang masp
        $soluong = $_POST['soluong'] ?? 0;
        $gianhap = $_POST['gianhap'] ?? 0;
        $tongtien = $_POST['tongtien'] ?? 0;
        $ghichu  = $_POST['ghichu'] ?? '';
        $ngaynhap = $_POST['ngaynhap'] ?? date("Y-m-d H:i:s");

        if(!$mancc || !$makho || !$masp){
            echo "Thiếu dữ liệu nhà cung cấp, kho hoặc sản phẩm";
            exit();
        }

        try{
            $this->db->beginTransaction();

            // 1. Thêm phiếu nhập
            $sql="INSERT INTO phieunhap (MaNCC,MaKho,NgayNhap,GhiChu) VALUES (?,?,?,?)";
            $stmt=$this->db->prepare($sql);
            $stmt->execute([$mancc,$makho,$ngaynhap,$ghichu]);

            $maphieu = $this->db->lastInsertId();

            // 2. Thêm chi tiết phiếu nhập
            $sql="INSERT INTO chitietphieunhap (MaPhieuNhap,MaSP,SoLuongNhap,DonGiaNhap) VALUES (?,?,?,?)";
            $stmt=$this->db->prepare($sql);
            $stmt->execute([$maphieu,$masp,$soluong,$gianhap]);

            // 3. Cập nhật tồn kho vào bảng sanpham
            $sql="UPDATE sanpham SET SoLuong = SoLuong + ? WHERE MaSP=?";
            $stmt=$this->db->prepare($sql);
            $stmt->execute([$soluong,$masp]);

            $this->db->commit();

            header("Location:index.php?action=stock");
            exit();

        }catch(PDOException $e){
            $this->db->rollBack();
            echo "Lỗi nhập kho: ".$e->getMessage();
        }
    }

    public function updateImport(){
        $id = $_POST['maphieu'];
        $ngay = $_POST['ngaynhap'];
        $ghichu = $_POST['ghichu'];

        $sql="UPDATE phieunhap SET NgayNhap=?, GhiChu=? WHERE MaPhieuNhap=?";
        $stmt=$this->db->prepare($sql);
        $stmt->execute([$ngay,$ghichu,$id]);

        header("Location:index.php?action=stock");
    }

    public function edit(){
        $id = $_GET['id'];
        $sql = "SELECT * FROM phieunhap WHERE MaPhieuNhap=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $phieu = $stmt->fetch(PDO::FETCH_ASSOC);
        include __DIR__ . '/../View/edit_phieunhap.php';
    }

    // Xóa phiếu nhập
    public function delete(){
        $id = $_GET['id'];

        try {
            $this->db->beginTransaction();

            // 1. Lấy thông tin chi tiết phiếu nhập để biết cần trừ đi bao nhiêu hàng
            $sql_get_qty = "SELECT MaSP, SoLuongNhap FROM chitietphieunhap WHERE MaPhieuNhap=?";
            $stmt_get = $this->db->prepare($sql_get_qty);
            $stmt_get->execute([$id]);
            $details = $stmt_get->fetchAll(PDO::FETCH_ASSOC);

            // 2. Trừ lại số lượng trong bảng sanpham
            foreach($details as $item) {
                $updateStock = $this->db->prepare("UPDATE sanpham SET SoLuong = SoLuong - ? WHERE MaSP = ?");
                $updateStock->execute([$item['SoLuongNhap'], $item['MaSP']]);
            }

            // 3. Xóa chi tiết phiếu nhập
            $sql="DELETE FROM chitietphieunhap WHERE MaPhieuNhap=?";
            $stmt=$this->db->prepare($sql);
            $stmt->execute([$id]);

            // 4. Xóa phiếu nhập
            $sql="DELETE FROM phieunhap WHERE MaPhieuNhap=?";
            $stmt=$this->db->prepare($sql);
            $stmt->execute([$id]);

            $this->db->commit();
            header("Location:index.php?action=stock");
            exit();

        } catch(PDOException $e) {
            $this->db->rollBack();
            echo "Lỗi khi xóa phiếu nhập: " . $e->getMessage();
        }
    }
}
?>