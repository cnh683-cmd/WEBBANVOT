<?php
class Warehouse {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllWarehouses($search = '') {
        if ($search != '') {
            $sql = "SELECT * FROM kho WHERE TenKho LIKE ? OR MaKho LIKE ? ORDER BY MaKho DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(["%$search%", "%$search%"]);
        } else {
            $sql = "SELECT * FROM kho ORDER BY MaKho DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addWarehouse($tenkho, $diachi){
        $sql = "INSERT INTO kho (TenKho, DiaChi) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$tenkho, $diachi]);
    }

    public function updateWarehouse($id, $ten, $diachi) {
        $sql = "UPDATE kho SET TenKho=?, DiaChi=? WHERE MaKho=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$ten, $diachi, $id]);
    }

    public function deleteWarehouse($id) {

        $sql = "DELETE FROM kho WHERE MaKho=?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$id]);
    }
}