<?php
require_once __DIR__ . '/../Model/AdminOrderModel.php';

class AdminOrderController {
    private $model;

    public function __construct() {
        if (class_exists('AdminOrderModel')) {
            $this->model = new AdminOrderModel();
        }
    }

    public function index() {
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        
        // Model đã tự động xử lý được biến $status = 'ChoDuyet'
        $rawOrders = $this->model->getAllOrders($keyword, $status);

        $orders = [];
        if (!empty($rawOrders)) {
            foreach ($rawOrders as $order) {
                $id = isset($order['MaDonHang']) ? $order['MaDonHang'] : ($order['id'] ?? 0);
                $items = $this->model->getOrderItems($id);
                $orders[] = [
                    'info' => $order,
                    'items' => $items
                ];
            }
        }
        
        require_once __DIR__ . '/../View/order_list.php';    
    }
    
    public function detail() {
        if (isset($_GET['id'])) {
            $order = $this->model->getOrderById($_GET['id']);
            $items = $this->model->getOrderItems($_GET['id']);
            require_once __DIR__ . '/../View/order_detail.php';
        } else { 
            header('Location: index.php?action=quanlydonhang'); 
        }
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id']; 
            $status = $_POST['TrangThai']; 
            
            // Cập nhật trạng thái vào Database (hỗ trợ cả 'ChoDuyet')
            $this->model->updateStatus($id, $status);
            
            // Thông báo cho khách hàng là có thay đổi mới
            try {
                // Sử dụng luôn kết nối từ Model để tiết kiệm tài nguyên thay vì tạo Database mới
                $conn = $this->model->getConnection(); 
                if ($conn) {
                    $stmt = $conn->prepare("UPDATE donhang SET KhachDaXem = 0 WHERE MaDonHang = ?");
                    $stmt->execute([$id]);
                }
            } catch (Exception $e) {
                // Bỏ qua nếu lỗi
            }

            // Quay lại trang trước đó và giữ đúng vị trí dòng vừa sửa
            if(isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
                $url = strtok($_SERVER['HTTP_REFERER'], '#'); 
                header("Location: " . $url . "#order-" . $id);
            } else {
                header("Location: index.php?action=quanlydonhang#order-" . $id);
            }
            exit;
        }
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->deleteOrder($_GET['id']);
        }
        header("Location: index.php?action=quanlydonhang");
        exit;
    }
}
?>