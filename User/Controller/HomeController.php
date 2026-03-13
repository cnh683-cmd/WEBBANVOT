<?php
// 1. Gọi file Model vào Controller
require_once 'User/Model/ProductModel.php';

// Khởi tạo Model với biến kết nối CSDL 
$productModel = new ProductModel($db); 

// 2. Lấy danh sách Danh mục và Thương hiệu (Nhà cung cấp)
$categories = $productModel->getCategories();
$brands = $productModel->getBrands();

// 3. Xử lý bộ lọc nếu khách hàng bấm vào menu
$madm = (isset($_GET['madm']) && $_GET['madm'] != 'all') ? $_GET['madm'] : null;
$mancc = isset($_GET['mancc']) ? $_GET['mancc'] : null;

// 4. Lấy danh sách tất cả sản phẩm
$products = [];
$allProducts = $productModel->getProducts($madm, $mancc);

if ($allProducts) {
    foreach ($allProducts as $row) {
        if (isset($_POST['keyword']) && trim($_POST['keyword']) != '') {
            $keyword = trim($_POST['keyword']);
            if (mb_stripos($row['TenSP'], $keyword, 0, 'UTF-8') !== false) {
                $products[] = $row;
            }
        } else {
            $products[] = $row;
        }
    }
}

// =========================================================
// 5. XỬ LÝ SẢN PHẨM BÁN CHẠY (ĐÃ THÊM KẾ HOẠCH DỰ PHÒNG)
// =========================================================
$hotProducts = $productModel->getHotProducts();

// Nếu chưa có ai mua hàng (hoặc < 4 sp bán chạy), bốc tạm 4 sản phẩm đầu tiên đắp vào cho đẹp UI
if (empty($hotProducts) || count($hotProducts) < 4) {
    $hotProducts = array_slice($products, 0, 4);
}

// 6. Lấy sản phẩm giảm giá & mới nhất
// Cắt 4 sản phẩm tiếp theo (từ vị trí số 4) để làm phần Giảm Giá (tránh bị trùng với Bán Chạy)
$saleProducts = array_slice($products, 4, 4); 
if (empty($saleProducts)) { // Lỡ web ít sản phẩm quá thì lấy tạm từ đầu
    $saleProducts = array_slice($products, 0, 4);
}

// Lấy 8 sản phẩm cho phần hàng mới về
$recentProducts = array_slice($products, 0, 8); 

// 7. Gọi file View ra để hiển thị
require_once 'User/View/home.php';
?>