<?php
require_once __DIR__ . '/../Model/UserOrderModel.php';

class UserOrderController {
    private $model;
    private $db; 

    public function __construct($db = null) {
        $this->model = new UserOrderModel();
        
        if ($db == null) {
             $this->db = $this->model->getConnection(); 
        } else {
             $this->db = $db;
        }

        if (session_status() === PHP_SESSION_NONE) { session_start(); }
    }

    // Hàm tiện ích nội bộ để lấy chính xác MaKH từ MaTK đang đăng nhập
    private function getRealMaKH() {
        $maTK = $_SESSION['user']['MaTK'] ?? 0;
        $maKH_ThucTe = $maTK; // Mặc định dự phòng
        try {
            $stmtKH = $this->db->prepare("SELECT MaKH FROM khachhang WHERE MaTK = ?");
            $stmtKH->execute([$maTK]);
            $kh = $stmtKH->fetch(PDO::FETCH_ASSOC);
            if($kh) { $maKH_ThucTe = $kh['MaKH']; }
        } catch(Exception $e) {}
        return $maKH_ThucTe;
    }

    public function history() {
        if (!isset($_SESSION['user'])) { header("Location: index.php?action=login"); exit; }

        $maKH_ThucTe = $this->getRealMaKH(); // Lấy đúng Mã Khách Hàng

        $current_tab = $_GET['status'] ?? 'all';
        if(method_exists($this->model, 'markAsRead')) {
            $this->model->markAsRead($maKH_ThucTe, $current_tab);
        }

        // Truyền đúng MaKH vào để tìm đơn hàng
        $rawOrders = $this->model->getOrdersByUserId($maKH_ThucTe, 'all');
        $counts = $this->model->countOrdersByStatus($maKH_ThucTe);

        $orders = [];
        if (!empty($rawOrders)) {
            foreach ($rawOrders as $order) {
                $oid = $order['MaDonHang'] ?? 0;
                $items = $this->model->getOrderItems($oid);
                $orders[] = ['info' => $order, 'items' => $items];
            }
        }
        require_once __DIR__ . '/../View/history.php';
    }

    public function checkout() {
        $buyNowId = 0;
        if (isset($_GET['id']) && !empty($_GET['id'])) $buyNowId = (int)$_GET['id'];
        elseif (isset($_POST['buy_now_id']) && !empty($_POST['buy_now_id'])) $buyNowId = (int)$_POST['buy_now_id'];

        $cart = $_SESSION['cart'] ?? [];

        if ($buyNowId > 0) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM sanpham WHERE MaSP = ?");
                $stmt->execute([$buyNowId]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product) {
                    $qty = $_SESSION['buy_now_qty'][$buyNowId] ?? 1; 
                    $cart = [$buyNowId => ['id' => $buyNowId, 'name' => $product['TenSP'], 'price' => $product['Gia'], 'img' => $product['HinhAnh'], 'qty' => $qty]];
                }
            } catch(Exception $e) {}
        }

        if (empty($cart)) {
            header("Location: index.php?action=cart");
            exit;
        }
        
        $total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['qty']; 

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_now'])) {
            
            foreach ($cart as $maSP => $item) {
                $soLuongMua = $item['qty']; 
                $tenSP = $item['name'];
                
                $stmtStock = $this->db->prepare("SELECT SoLuong FROM sanpham WHERE MaSP = ?");
                $stmtStock->execute([$maSP]);
                $stockResult = $stmtStock->fetch(PDO::FETCH_ASSOC);
                $soLuongKho = $stockResult ? (int)$stockResult['SoLuong'] : 0;

                if ($soLuongMua > $soLuongKho) {
                    echo "<script>
                        alert('Rất tiếc! Sản phẩm \"$tenSP\" chỉ còn $soLuongKho chiếc trong kho. Vui lòng giảm số lượng.');
                        " . ($buyNowId > 0 ? "window.location.href = 'index.php?action=detail&id=$buyNowId';" : "window.location.href = 'index.php?action=cart';") . "
                    </script>";
                    exit(); 
                }
            }

            $maKH_ThucTe = $this->getRealMaKH();
             
            $data = [
                'MaKH' => $maKH_ThucTe,
                'TenKH' => trim(($_POST['ho'] ?? '') . ' ' . ($_POST['ten'] ?? '')),
                'SDT' => $_POST['phone'] ?? '',
                'Email' => $_POST['email'] ?? '',
                'DiaChi' => ($_POST['address'] ?? '') . ', ' . ($_POST['district'] ?? '') . ', ' . ($_POST['city'] ?? ''),
                'TongTien' => $_POST['real_total'] ?? $total,
                'PhuongThucTT' => $_POST['payment_method'] ?? 'cod',
                'GhiChu' => $_POST['note'] ?? '',
                'CodeVoucher' => $_POST['coupon_code'] ?? null,
                'GiamGia' => $_POST['discount_amount'] ?? 0
            ];
            
            $orderId = $this->model->createOrder($data, $cart);

            if ($orderId) {
                if (!empty($data['CodeVoucher'])) {
                    $this->model->decreaseVoucherQuantity($data['CodeVoucher']);
                }

                if ($buyNowId == 0) unset($_SESSION['cart']); 
                unset($_SESSION['buy_now_qty']);
                
                if ($data['PhuongThucTT'] == 'momo') {
                    $this->momoPayment($orderId, $data['TongTien']); 
                    exit; 
                } else {
                    echo "<script>alert('Đặt hàng thành công!'); window.location.href='index.php?action=history';</script>";
                }
                exit;
            }
        }
        
        $vouchers = $this->model->getActiveVouchers();
        require_once __DIR__ . '/../View/checkout.php';
    }

    public function updateCheckoutQty() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
if ($id > 0 && $qty > 0) {
                $stmtStock = $this->db->prepare("SELECT SoLuong FROM sanpham WHERE MaSP = ?");
                $stmtStock->execute([$id]);
                $stockResult = $stmtStock->fetch(PDO::FETCH_ASSOC);
                $soLuongKho = $stockResult ? (int)$stockResult['SoLuong'] : 0;
                
                if ($qty > $soLuongKho) {
                     echo json_encode(['status' => false, 'message' => "Chỉ còn $soLuongKho sản phẩm."]);
                     exit;
                }

                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['qty'] = $qty;
                    echo json_encode(['status' => true]);
                    exit;
                }
                
                $_SESSION['buy_now_qty'][$id] = $qty;
                echo json_encode(['status' => true]);
                exit;
            }
            echo json_encode(['status' => false]);
            exit;
        }
    }

    public function momoPayment($orderId, $amount) {
        $amount = (string)round((float)$amount); 
        if ((int)$amount < 10000) $amount = "10000"; 
        
        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
        $partnerCode = "MOMOBKUN20180529";
        $accessKey = "klm05TvNBzhg7h7j";
        $secretKey = "at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa";
        $requestId = time() . "";
        
        $redirectUrl = "http://localhost/web_banhang7749/index.php?action=momoReturn";
        $ipnUrl = "http://localhost/web_banhang7749/index.php?action=momoReturn";
        
        $momoOrderId = $orderId . '_' . time(); 
        $rawHash = "accessKey=$accessKey&amount=$amount&extraData=&ipnUrl=$ipnUrl&orderId=$momoOrderId&orderInfo=Thanh toan don hang #$orderId&partnerCode=$partnerCode&redirectUrl=$redirectUrl&requestId=$requestId&requestType=captureWallet";
        $signature = hash_hmac("sha256", $rawHash, $secretKey);
        
        $data = [
            'partnerCode' => $partnerCode, 'partnerName' => "Test MoMo", "storeId" => "MomoTestStore",
            'requestId' => $requestId, 'amount' => $amount, 'orderId' => $momoOrderId,
            'orderInfo' => "Thanh toan don hang #$orderId", 'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl, 'lang' => 'vi', 'extraData' => "",
            'requestType' => 'captureWallet', 'signature' => $signature
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $result = curl_exec($ch);
        curl_close($ch);
        
        $jsonResult = json_decode($result, true);
        if(isset($jsonResult['payUrl'])) {
header('Location: ' . $jsonResult['payUrl']); 
            exit;
        } else {
            $errorMsg = $jsonResult['message'] ?? 'Lỗi không xác định từ MoMo';
            echo "<script>alert('Lỗi MoMo: $errorMsg'); window.history.back();</script>";
            exit;
        }
    }

    public function momoReturn() {
        if(isset($_GET['resultCode']) && $_GET['resultCode'] == '0') {
            $realOrderId = explode('_', $_GET['orderId'])[0];
            $this->model->updatePaymentStatus($realOrderId, 'DaThanhToan');
            echo "<script>alert('Thanh toán MoMo thành công!'); window.location.href = 'index.php?action=history';</script>";
        } else {
            echo "<script>alert('Thanh toán MoMo thất bại hoặc đã bị hủy!'); window.location.href = 'index.php?action=history';</script>";
        }
    }
    
    public function checkCode() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $voucher = $this->model->checkVoucher($_POST['coupon'] ?? '');
            echo json_encode(['status' => (bool)$voucher, 'data' => $voucher, 'message' => $voucher ? 'Áp dụng mã thành công!' : 'Mã không tồn tại hoặc đã hết hạn!']);
            exit;
        }
    }

    public function orderDetail() {
        if (!isset($_GET['id'])) { header("Location: index.php?action=history"); exit; }
        try {
            $conn = $this->model->getConnection();
            $stmt = $conn->prepare("UPDATE donhang SET KhachDaXem = 3 WHERE MaDonHang = ?");
            $stmt->execute([$_GET['id']]);
        } catch(Exception $e) {}
        
        $order = $this->model->getOrderById($_GET['id']);
        $items = $this->model->getOrderItems($_GET['id']);
        require_once __DIR__ . '/../View/order_detail.php';
    }

    public function cancelOrder() {
        if (!isset($_SESSION['user'])) { header("Location: index.php?action=login"); exit(); }
        
        $orderId = $_GET['id'] ?? 0;
        $maKH_ThucTe = $this->getRealMaKH(); // Sửa lại logic kiểm tra người dùng được phép hủy
        $order = $this->model->getOrderById($orderId);

        if ($order && $order['MaKH'] == $maKH_ThucTe && (trim($order['TrangThai']) == 'ChoDuyet' || trim($order['TrangThai']) == 'DaThanhToan')) {
            try {
                $conn = $this->model->getConnection(); 
                $conn->beginTransaction();
                $items = $this->model->getOrderItems($orderId);
                foreach ($items as $item) {
                    $conn->prepare("UPDATE sanpham SET SoLuong = SoLuong + ? WHERE MaSP = ?")->execute([$item['SoLuong'], $item['MaSP']]);
                }
                $conn->prepare("DELETE FROM chitietdonhang WHERE MaDonHang = ?")->execute([$orderId]);
                $conn->prepare("DELETE FROM donhang WHERE MaDonHang = ?")->execute([$orderId]);
                $conn->commit();
echo "<script>alert('Đã hủy đơn hàng thành công!'); window.location.href='index.php?action=history';</script>";
            } catch (Exception $e) {
                if(isset($conn)) $conn->rollBack();
                echo "<script>alert('Lỗi: " . $e->getMessage() . "'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Thao tác không hợp lệ hoặc đơn hàng đã được xử lý!'); window.history.back();</script>";
        }
    }
}
?>