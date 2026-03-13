<?php
class Supplier {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    // Lấy danh sách
    public function listAll(){
        $sql = "SELECT * FROM nhacungcap ORDER BY MaNCC DESC";
        return $this->db->query($sql);
    }

    // Tìm kiếm
    public function search($keyword){
        $sql = "SELECT * FROM nhacungcap 
                WHERE TenNCC LIKE ?
                ORDER BY MaNCC DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(["%$keyword%"]);

        return $stmt;
    }

    // Thêm
    public function add($ten,$sdt,$diachi,$email){

        $sql = "INSERT INTO nhacungcap
        (TenNCC,SoDienThoai,DiaChi,Email)
        VALUES (?,?,?,?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$ten,$sdt,$diachi,$email]);
    }

    // Sửa
    public function update($id,$ten,$sdt,$diachi,$email){

        $sql = "UPDATE nhacungcap
        SET TenNCC=?, SoDienThoai=?, DiaChi=?, Email=?
        WHERE MaNCC=?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$ten,$sdt,$diachi,$email,$id]);
    }

    // Xóa
    public function delete($id){

        $sql = "DELETE FROM nhacungcap WHERE MaNCC=?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$id]);
    }
}
?>