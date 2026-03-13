<?php
// Tải Model dựa trên đường dẫn tuyệt đối
include_once __DIR__ . '/../Model/Warehouse.php';

class WarehouseController {
    private $warehouseModel;

    public function __construct($db) {
        if (!$db) {
            die("Lỗi: Kết nối CSDL không tồn tại trong WarehouseController.");
        }
        $this->warehouseModel = new Warehouse($db);
    }

    public function handleRequest() {
        // Lấy action từ URL, mặc định là list
        $action = $_GET['action'] ?? 'warehouse_list';

        switch ($action) {
            case 'warehouse_list':
                $this->list();
                break;
            case 'warehouse_add':
                $this->add();
                break;
            case 'warehouse_edit':
                $this->edit();
                break;
            case 'warehouse_delete':
                $this->delete();
                break;
            default:
                $this->list();
                break;
        }
    }

    private function list() {
        $keyword = $_GET['search'] ?? ''; // Lấy từ ô tìm kiếm
        $warehouses = $this->warehouseModel->getAllWarehouses($keyword);
        // Kiểm tra file tồn tại trước khi include để tránh lỗi trắng trang
        $viewPath = __DIR__ . '/../View/warehouse_list.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            echo "Không tìm thấy file View tại: " . $viewPath;
        }
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $tenkho = $_POST['tenkho'] ?? '';
            $diachi = $_POST['diachi'] ?? '';

            if ($this->warehouseModel->addWarehouse($tenkho, $diachi)) {
            header("Location: index.php?action=warehouse_list&status=added");
            } else {
                header("Location: index.php?action=warehouse_list&status=error");
            }

            exit();
        }
    }

    private function edit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['makho'];
            $ten = $_POST['tenkho'];
            $diachi = $_POST['diachi'];

            if ($this->warehouseModel->updateWarehouse($id, $ten, $diachi)) {
            header("Location: index.php?action=warehouse_list");
            } else {
                echo "Cập nhật thất bại";
            }

            exit();
        }
    }

    private function delete() {

        $id = $_GET['id'] ?? 0;

        if ($id > 0) {

            $this->warehouseModel->deleteWarehouse($id);

            header("Location: index.php?action=warehouse_list");

            exit();
        }
    }
}