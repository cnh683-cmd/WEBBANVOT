<?php

require_once __DIR__ . '/../Model/PhieuNhap.php';

class PhieuNhapController{

private $db;
private $model;

public function __construct($db){

$this->db = $db;
$this->model = new PhieuNhap($db);

}

public function index(){

if(isset($_GET['search']) && $_GET['search']!=""){

$phieunhaps = $this->model->search($_GET['search']);

}else{

$phieunhaps = $this->model->listAll();

}

include __DIR__.'/../View/phieunhap_list.php';

}

public function add(){

$mancc = $_POST['mancc'];
$masp = $_POST['masp'];
$soluong = $_POST['soluong'];
$dongia = $_POST['dongia'];
$tongtien = $soluong * $dongia;
$ghichu = $_POST['ghichu'];


// tạo phiếu

$sql="INSERT INTO phieunhap(MaNCC,NgayNhap,TongTien,GhiChu)
VALUES(?,NOW(),?,?)";

$stmt=$this->db->prepare($sql);
$stmt->execute([$mancc,$tongtien,$ghichu]);

$maphieu = $this->db->lastInsertId();


// chi tiết phiếu

$sql="INSERT INTO chitietphieunhap
(MaPhieuNhap,MaSP,SoLuongNhap,DonGiaNhap)
VALUES(?,?,?,?)";

$stmt=$this->db->prepare($sql);
$stmt->execute([$maphieu,$masp,$soluong,$dongia]);


// cập nhật tồn kho

$sql="UPDATE sanpham
SET SoLuong = SoLuong + ?
WHERE MaSP=?";

$stmt=$this->db->prepare($sql);
$stmt->execute([$soluong,$masp]);


header("Location:index.php?action=phieunhap_list");

}
public function edit(){

$id = $_POST['id'];
$mancc = $_POST['mancc'];
$tongtien = $_POST['tongtien'];
$ghichu = $_POST['ghichu'];

$sql="UPDATE phieunhap
SET MaNCC=?, TongTien=?, GhiChu=?
WHERE MaPhieuNhap=?";

$stmt=$this->db->prepare($sql);
$stmt->execute([$mancc,$tongtien,$ghichu,$id]);

header("Location:index.php?action=phieunhap_list");

}
public function delete(){

$this->model->delete($_GET['id']);

header("Location:index.php?action=phieunhap_list");

}

public function detail(){

$id = $_GET['id'];

$sql="SELECT ct.*, sp.TenSP
FROM chitietphieunhap ct
JOIN sanpham sp ON ct.MaSP = sp.MaSP
WHERE ct.MaPhieuNhap=?";

$stmt=$this->db->prepare($sql);
$stmt->execute([$id]);

$details=$stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__.'/../View/phieunhap_detail.php';

}

public function addProduct(){

$maphieu = $_POST['maphieu'];
$masp = $_POST['masp'];
$soluong = $_POST['soluong'];
$dongia = $_POST['dongia'];

// thêm chi tiết phiếu

$sql="INSERT INTO chitietphieunhap
(MaPhieuNhap,MaSP,SoLuongNhap,DonGiaNhap)
VALUES(?,?,?,?)";

$stmt=$this->db->prepare($sql);
$stmt->execute([$maphieu,$masp,$soluong,$dongia]);

// tính thành tiền

$thanhtien = $soluong * $dongia;


// cập nhật tổng tiền phiếu nhập

$sql="UPDATE phieunhap
SET TongTien = TongTien + ?
WHERE MaPhieuNhap=?";

$stmt=$this->db->prepare($sql);
$stmt->execute([$thanhtien,$maphieu]);


// cập nhật tồn kho

$sql="UPDATE sanpham
SET SoLuong = SoLuong + ?
WHERE MaSP=?";

$stmt=$this->db->prepare($sql);
$stmt->execute([$soluong,$masp]);

header("Location:index.php?action=phieunhap_detail&id=".$maphieu);

}

}