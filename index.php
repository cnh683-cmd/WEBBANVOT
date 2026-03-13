<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);


if (file_exists('config/db.php')) require_once 'config/db.php';

// Nạp các Model từ thư mục Admin/Model và User/Model
if (file_exists('Admin/Model/Product.php')) require_once 'Admin/Model/Product.php';
if (file_exists('Admin/Model/Category.php')) require_once 'Admin/Model/Category.php';
if (file_exists('Admin/Model/ReviewAdmin.php')) require_once 'Admin/Model/ReviewAdmin.php';
if (file_exists('Admin/Model/Customer.php')) require_once 'Admin/Model/Customer.php';
if (file_exists('Admin/Model/Supplier.php')) require_once 'Admin/Model/Supplier.php';
if (file_exists('User/Controller/CartController.php')) require_once 'User/Controller/CartController.php';

if (file_exists('User/Model/ReviewUser.php')) require_once 'User/Model/ReviewUser.php';
if (file_exists('User/Model/UserOrderModel.php')) require_once 'User/Model/UserOrderModel.php';
if (file_exists('Admin/Model/Warehouse.php')) require_once 'Admin/Model/Warehouse.php';
if (file_exists('Admin/Controller/WarehouseController.php')) require_once 'Admin/Controller/WarehouseController.php';
// Nạp các Controller từ thư mục Admin/Controller và User/Controller
if (file_exists('User/Controller/AuthController.php')) require_once 'User/Controller/AuthController.php';
if (file_exists('User/Controller/UserOrderController.php')) require_once 'User/Controller/UserOrderController.php';
if (file_exists('User/Controller/ReviewUserController.php')) require_once 'User/Controller/ReviewUserController.php';

if (file_exists('Admin/Controller/AdminOrderController.php')) require_once 'Admin/Controller/AdminOrderController.php';
if (file_exists('Admin/Controller/AdminStatsController.php')) require_once 'Admin/Controller/AdminStatsController.php';
if (file_exists('Admin/Controller/DashboardController.php')) require_once 'Admin/Controller/DashboardController.php';
if (file_exists('Admin/Controller/CustomerController.php')) require_once 'Admin/Controller/CustomerController.php';
if (file_exists('Admin/Controller/SupplierController.php')) require_once 'Admin/Controller/SupplierController.php';
if (file_exists('Admin/Controller/StockController.php')) require_once 'Admin/Controller/StockController.php';
if (file_exists('Admin/Controller/ReviewAdminController.php')) require_once 'Admin/Controller/ReviewAdminController.php';
if (file_exists('Admin/Controller/PhieuNhapController.php')) require_once 'Admin/Controller/PhieuNhapController.php';

$db = null;
if (class_exists('Database')) {
    $database = new Database();
    if(method_exists($database, 'getConnection')) {
        $db = $database->getConnection();
    } elseif(method_exists($database, 'connect')) {
        $db = $database->connect();
    }
}

// ĐÃ COMMENT DÒNG NÀY ĐỂ TRÁNH XUNG ĐỘT VỚI HOME CONTROLLER
// $productModel = new Product($db);

$categoryModel = (class_exists('Category')) ? new Category($db) : null; 
$authController = (class_exists('AuthController')) ? new AuthController($db) : null;

$reviewAdminCtrl = (class_exists('ReviewAdminController')) ? new ReviewAdminController($db) : null;
$reviewUserCtrl = (class_exists('ReviewUserController')) ? new ReviewUserController($db) : null;
$action = $_GET['action'] ?? 'home';
if (isset($_POST['login_submit']) && $authController) {
    if ($authController->login($_POST['user'], $_POST['pass'])) {
        $target = ($_SESSION['user']['VaiTro'] == 'ADMIN') ? 'overview' : 'home';
        header("Location: index.php?action=$target");
        exit();
    } else {
        echo "<script>alert('Sai tài khoản hoặc mật khẩu!');</script>";
    }
}
switch ($action) {
    case 'login':
    include 'login.php'; 
    break;

case 'register':
    include 'register.php';
    break;
case 'forgot_password':
    include 'forgot_password.php'; // File giao diện nhập email
    break;

case 'handle_forgot_password':
    // Kiểm tra xem người dùng có nhấn nút gửi form không
    if (isset($_POST['reset_submit'])) {
        $sdt = trim($_POST['sdt']);
        $otp_user = trim($_POST['otp_code']);
        $pass = $_POST['new_pass'];
        $repass = $_POST['re_new_pass'];

        // 1. Kiểm tra mã OTP (Trong bài tập này giả lập mã là 123456)
        // Nếu làm thật, bạn sẽ so sánh với $_SESSION['otp_code'] đã gửi trước đó
        $otp_system = "123456"; 

        if ($otp_user !== $otp_system) {
            echo "<script>alert('Mã OTP không chính xác!'); window.history.back();</script>";
            break;
        }

        // 2. Kiểm tra mật khẩu mới và nhập lại có khớp nhau không
        if ($pass !== $repass) {
            echo "<script>alert('Mật khẩu nhập lại không trùng khớp!'); window.history.back();</script>";
            break;
        }

        // 3. Kiểm tra độ mạnh mật khẩu (Ví dụ: ít nhất 7 ký tự, 1 chữ hoa, 1 ký tự đặc biệt)
        if (!preg_match('/^(?=.*[A-Z])(?=.*[!@#$%^&*]).{7,}$/', $pass)) {
            echo "<script>alert('Mật khẩu mới phải có ít nhất 7 ký tự, gồm chữ hoa và ký tự đặc biệt!'); window.history.back();</script>";
            break;
        }

        // 4. Gọi Controller để cập nhật mật khẩu dựa trên số điện thoại
        if ($authController && $authController->resetPasswordByPhone($sdt, $pass)) {
            echo "<script>alert('Đổi mật khẩu thành công! Vui lòng đăng nhập lại.'); window.location='index.php?action=login';</script>";
        } else {
            echo "<script>alert('Số điện thoại không tồn tại trong hệ thống!'); window.history.back();</script>";
        }
    }
    break;

case 'register_process':
    if (isset($_POST['register_submit'])) {
        $u = trim($_POST['reg_user']);
        $e = trim($_POST['reg_email']);
        $s = trim($_POST['reg_sdt']);
        $p = $_POST['reg_pass'];
        $rp = $_POST['reg_repass'];

        // Kiểm tra logic mật khẩu và số điện thoại (10 số, hoa, đặc biệt)
        if ($p === $rp && preg_match('/^[0-9]{10}$/', $s) && preg_match('/^(?=.*[A-Z])(?=.*[!@#$%^&*]).{7,}$/', $p)) {
            // Gọi hàm register (bên trong hàm này đã có code password_hash)
            if ($authController && $authController->register($u, $p, $e, $s)) {
                echo "<script>alert('Đăng ký thành công!'); window.location='index.php?action=login';</script>";
            } else {
                echo "<script>alert('Tên đăng nhập đã tồn tại!'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Dữ liệu không hợp lệ!'); window.history.back();</script>";
        }
    }
    break;
    break;
    case 'overview':
        checkAdmin();
        if (class_exists('DashboardController')) { $ctrl = new DashboardController(); $ctrl->index(); }
        else { echo "Chưa có DashboardController"; }
        break;

    case 'dashboard':
        checkAdmin();
        if (class_exists('AdminStatsController')) { $ctrl = new AdminStatsController(); $ctrl->index(); }
        break;

    case 'admin': 
   case 'product_list':
    checkAdmin();
    require_once 'Admin/Controller/ProductController.php';
    $productController = new ProductController($db);
    $productController->handleRequest();
    break;

    case 'admin_category':
    case 'category_list':
        checkAdmin();
        if ($categoryModel) {
            if (isset($_POST['add_dm'])) { $categoryModel->add($_POST['ten']); header("Location: index.php?action=category_list"); exit(); }
            if (isset($_POST['edit_dm'])) { $categoryModel->update($_POST['madm'], $_POST['ten']); header("Location: index.php?action=category_list"); exit(); }
            if (isset($_GET['del_dm'])) { $categoryModel->delete($_GET['del_dm']); header("Location: index.php?action=category_list"); exit(); }
            
            $kw = $_GET['keyword'] ?? '';
            $categories = ($kw != '') ? $categoryModel->search($kw) : $categoryModel->listAll();
            include 'Admin/View/category_list.php'; 
        }
        break;

    case 'stock': checkAdmin(); if (class_exists('StockController')) { $ctrl = new StockController($db); $ctrl->index(); } break;
    case 'stock_update': checkAdmin(); if (class_exists('StockController')) { $ctrl = new StockController($db); $ctrl->update(); } break;
    case 'stock_import':$controller = new StockController($db);$controller->import();break;
    case 'update_import':$controller = new StockController($db);$controller->updateImport();break;
    case 'edit_import':$controller = new StockController($db);$controller->edit();break;
    case 'delete_import':$controller = new StockController($db);$controller->delete();break;
    case 'phieunhap_list':$ctrl = new PhieuNhapController($db);$ctrl->index();break;
    case 'phieunhap_add':$ctrl = new PhieuNhapController($db);$ctrl->add();break;
    case 'phieunhap_edit':$ctrl = new PhieuNhapController($db);$ctrl->edit();break;
    case 'phieunhap_delete':$ctrl = new PhieuNhapController($db);$ctrl->delete();break;
    case 'phieunhap_detail':$ctrl = new PhieuNhapController($db);$ctrl->detail();break;
    case 'phieunhap_addproduct':$ctrl = new PhieuNhapController($db);$ctrl->addProduct();break;
    case 'customer': checkAdmin(); if (class_exists('CustomerController')) { $ctrl = new CustomerController(); $ctrl->index(); } break;
    case 'supplier':checkAdmin();$ctrl = new SupplierController($db);$ctrl->index();break;
    case 'supplier_add':$ctrl = new SupplierController($db);$ctrl->add();break;
    case 'supplier_edit':$ctrl = new SupplierController($db);$ctrl->edit();break;
    case 'supplier_delete':$ctrl = new SupplierController($db);$ctrl->delete();break;
    case 'warehouse_add':checkAdmin();$ctrl = new WarehouseController($db);$ctrl->add();break;

    case 'warehouse_list':
    case 'warehouse_edit':
    case 'warehouse_delete':checkAdmin();$ctrl = new WarehouseController($db);$ctrl->handleRequest();break;
    case 'quanlydonhang':
    case 'order_list': checkAdmin(); if (class_exists('AdminOrderController')) { $ctrl = new AdminOrderController(); $ctrl->index(); } break;
    case 'chitietdonhang': checkAdmin(); if(class_exists('AdminOrderController')){ $ctrl = new AdminOrderController(); $ctrl->detail(); } break;
    case 'capnhatdonhang': checkAdmin(); if(class_exists('AdminOrderController')){ $ctrl = new AdminOrderController(); $ctrl->updateStatus(); } break;
    case 'xoadonhang': checkAdmin(); if(class_exists('AdminOrderController')){ $ctrl = new AdminOrderController(); $ctrl->delete(); } break;
case 'about':
        include 'User/View/gioi-thieu.php'; 
        break;
case 'guide':
            include 'User/View/huong-dan-chon-vot.php';
            break;

        case 'policy':
            include 'User/View/chinhsachdoitra.php';
            break;
    case 'khuyenmai':
    case 'voucher_list':
        checkAdmin();
        if(file_exists('Admin/Model/PromotionModel.php')){
    require_once 'Admin/Model/PromotionModel.php';
            $promoModel = new PromotionModel();
            if (isset($_POST['add_km'])) {
                $data = ['TenKM'=>$_POST['ten'], 'Code'=>$_POST['code'], 'LoaiKM'=>$_POST['loai'], 'GiamGia'=>$_POST['giatri'], 'SoLuong'=>$_POST['SoLuong'], 'NgayBatDau'=>$_POST['bd'], 'NgayKetThuc'=>$_POST['kt']];
                $promoModel->create($data); header("Location: index.php?action=voucher_list"); exit();
            }
            if (isset($_POST['edit_km'])) {
                $id = $_POST['makm'];
                $data = ['TenKM'=>$_POST['ten'], 'Code'=>$_POST['code'], 'LoaiKM'=>$_POST['loai'], 'GiamGia'=>$_POST['giatri'], 'SoLuong'=>$_POST['SoLuong'], 'NgayBatDau'=>$_POST['bd'], 'NgayKetThuc'=>$_POST['kt'], 'TrangThai'=>$_POST['trangthai']??1];
                $promoModel->update($id, $data); header("Location: index.php?action=voucher_list"); exit();
            }
            if (isset($_GET['del_km'])) { $promoModel->delete($_GET['del_km']); header("Location: index.php?action=voucher_list"); exit(); }
            $keyword = $_GET['keyword'] ?? null;
            $promotions = $promoModel->getAll($keyword);
include 'Admin/View/voucher_list.php';        }
        break;
// Tìm đoạn code xử lý warehouse trong index.php của bạn

    
    // --- QUẢN LÝ ĐÁNH GIÁ (ADMIN) CHUYỂN SANG CONTROLLER ---
    case 'manage_reviews':
        checkAdmin();
        if ($reviewAdminCtrl) $reviewAdminCtrl->index();
        break;

    case 'reply_review':
        checkAdmin();
        if ($reviewAdminCtrl) $reviewAdminCtrl->reply();
        break;

    case 'delete_review':
        checkAdmin();
        if ($reviewAdminCtrl) $reviewAdminCtrl->delete();
        break;

    // ===========================
    // KHU VỰC USER
    // ===========================
    case 'search':
        // Ghi chú: Nếu bị lỗi ở phần này, bạn hãy báo lại để mình điều chỉnh nhé!
        if(!isset($productModel) && class_exists('Product')) $productModel = new Product($db);
        
        $keyword = $_POST['keyword'] ?? $_GET['keyword'] ?? '';
        $categories = $productModel->listCategories();
        $brands = $productModel->listAllNCC();
        $products = ($keyword != '') ? $productModel->search($keyword) : $productModel->listAll();
include 'User/View/home.php';
        break;

   case 'profile':
    if (!isset($_SESSION['user'])) { 
        header("Location: index.php"); 
        exit(); 
    }
    
    $maTK = $_SESSION['user']['MaTK'];
    
    if (isset($_POST['update_profile'])) {
        // Lấy dữ liệu từ FORM (Lưu ý: Tên trong $_POST['...'] phải khớp với thuộc tính name trong file HTML)
        $tenKH = $_POST['TenKH'];
        $sdt = $_POST['SoDienThoai'];
        $diaChi = $_POST['DiaChi'];
        $quanHuyen = $_POST['QuanHuyen'];
        $tinhThanh = $_POST['TinhThanh'];

        // Truyền đầy đủ tham số vào hàm updateProfile
        if ($authController->updateProfile($maTK, $tenKH, $sdt, $diaChi, $quanHuyen, $tinhThanh)) {
            header("Location: index.php?action=profile&msg=success"); 
            exit();
        }
    }

    // Lấy thông tin mới nhất từ CSDL để hiển thị ra Form
    $stmt = $db->prepare("SELECT * FROM khachhang WHERE MaTK = ?");
    $stmt->execute([$maTK]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC); 
    
    if (!$user) { 
        $user = [
            'TenKH' => 'Chưa cập nhật', 
            'SoDienThoai' => '', 
            'Email' => $_SESSION['user']['TenDangNhap'], 
            'DiaChi' => '', 
            'QuanHuyen' => '', 
            'TinhThanh' => '', 
            'NgayDangKy' => date('Y-m-d')
        ]; 
    }
    
    include __DIR__ . '/User/View/profile.php';
    break;

  case 'detail':
        if(!isset($productModel) && class_exists('Product')) $productModel = new Product($db);
        
        $id = $_GET['id'] ?? 0;
        $product = $productModel->getDetail($id);
        if (!$product) { header("Location: index.php"); exit(); }

        // Lấy danh sách đánh giá để hiển thị ra View
        $reviews = [];
        if ($reviewUserCtrl) {
            $reviews = $reviewUserCtrl->getReviews($id);
        }

        $related_products = [];
        if(method_exists($productModel, 'getRelated')){ $related_products = $productModel->getRelated($product['MaDanhMuc'], $id); }
        $categories = $productModel->listCategories();
        $brands = $productModel->listAllNCC();
        include 'User/View/product_detail.php';
        break;

    case 'add_to_cart':
        if(!isset($productModel) && class_exists('Product')) $productModel = new Product($db);
        
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (int)($_GET['id'] ?? 0);
        $qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        $product = $productModel->getDetail($id); 
        if ($product) {
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            if (isset($_SESSION['cart'][$id])) { $_SESSION['cart'][$id]['qty'] += $qty; } 
            else { $_SESSION['cart'][$id] = ['id' => $id, 'name' => $product['TenSP'], 'price' => $product['Gia'], 'img' => $product['HinhAnh'], 'qty' => $qty]; }
            
            if (isset($_POST['btn_action']) && $_POST['btn_action'] == 'buy') {header("Location: index.php?action=checkout");exit();} 
            else {echo "<script>alert('Đã thêm sản phẩm vào giỏ!');window.location.href='index.php?action=cart';</script>";
}

        }
        break;

    case 'cart':
        if(!isset($productModel) && class_exists('Product')) $productModel = new Product($db);
        
        $categories = $productModel->listCategories(); 
        $brands = $productModel->listAllNCC();
if(file_exists('User/View/cart.php')) { include 'User/View/cart.php'; }
        break;

    case 'remove_cart': if (isset($_GET['id'])) unset($_SESSION['cart'][$_GET['id']]); header("Location: index.php?action=cart"); break;
    
    case 'update_cart':
        if (isset($_POST['qty']) && is_array($_POST['qty'])) {
            foreach ($_POST['qty'] as $id => $new_qty) {
                if ($new_qty > 0) $_SESSION['cart'][$id]['qty'] = $new_qty; else unset($_SESSION['cart'][$id]);
            }
        }
        header("Location: index.php?action=cart");
        break;

  
   case 'checkout': 
    $ctrl = new UserOrderController();
    $ctrl->checkout(); // Hàm này sẽ lo việc hiển thị trang checkout
    break;

case 'handle_checkout': 
    if (!isset($_SESSION['user'])) { 
        header("Location: index.php?action=login"); 
        exit(); 
    }
    $ctrl = new UserOrderController();
    $ctrl->checkout(); // Controller sẽ tự bắt POST['order_now'] để xử lý
    break;


    case 'momoReturn': if (class_exists('UserOrderController')) { $ctrl = new UserOrderController(); $ctrl->momoReturn(); } break;
    case 'check_code': if (class_exists('UserOrderController')) { $ctrl = new UserOrderController(); $ctrl->checkCode(); } break;
    case 'history': if (!isset($_SESSION['user'])) { header("Location: index.php"); exit(); } $ctrl = new UserOrderController(); $ctrl->history(); break;
case 'orderDetail': 
        $ctrl = new UserOrderController(); 
        $ctrl->orderDetail(); 
        break;
    case 'logout': session_destroy(); header("Location: index.php"); break;
    case 'submit_rating': // <-- THÊM DÒNG NÀY ĐỂ BẮT ACTION TỪ FORM LỊCH SỬ
    case 'add_review':
        if (!isset($_SESSION['user'])) {
            echo "<script>alert('Vui lòng đăng nhập!'); window.location.href='index.php?action=login';</script>";
            exit();
        }
        if ($reviewUserCtrl) {
            $reviewUserCtrl->postReview();
        }
        break;
case 'cancelOrder': // Thêm dòng này để khớp với file View
    if (class_exists('UserOrderController')) {
        $ctrl = new UserOrderController();
        $ctrl->cancelOrder();
    } else {
        echo "Controller không tồn tại!";
    }
    break;
    
    case 'home':
    default:
        // Chuyển toàn bộ công việc xử lý trang chủ sang HomeController
        if (file_exists('User/Controller/HomeController.php')) {
            require_once 'User/Controller/HomeController.php';
        } else {
            echo "Lỗi: Không tìm thấy file HomeController.php";
        }
        break;
        
case 'update_checkout_qty':
    $controller = new UserOrderController();
    $controller->updateCheckoutQty();
    break;
}

function checkAdmin() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 'ADMIN') {
        echo "<script>alert('Bạn không có quyền truy cập!'); window.location.href='index.php';</script>";
        exit();
    }
}

?>