<?php

class PhieuNhap{

private $db;

public function __construct($db){
$this->db = $db;
}

public function listAll(){

$sql="SELECT * FROM phieunhap ORDER BY MaPhieuNhap DESC";

return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

}

public function search($keyword){

$sql="SELECT * FROM phieunhap 
WHERE MaPhieuNhap LIKE ?
ORDER BY MaPhieuNhap DESC";

$stmt=$this->db->prepare($sql);
$stmt->execute(["%$keyword%"]);

return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

public function add($mancc,$tongtien,$ghichu){

$sql="INSERT INTO phieunhap(MaNCC,NgayNhap,TongTien,GhiChu)
VALUES(?,NOW(),?,?)";

$stmt=$this->db->prepare($sql);

return $stmt->execute([$mancc,$tongtien,$ghichu]);

}

public function update($id,$mancc,$tongtien,$ghichu){

$sql="UPDATE phieunhap 
SET MaNCC=?, TongTien=?, GhiChu=? 
WHERE MaPhieuNhap=?";

$stmt=$this->db->prepare($sql);

return $stmt->execute([$mancc,$tongtien,$ghichu,$id]);

}

public function delete($id){

$sql="DELETE FROM phieunhap WHERE MaPhieuNhap=?";

$stmt=$this->db->prepare($sql);

return $stmt->execute([$id]);

}

}