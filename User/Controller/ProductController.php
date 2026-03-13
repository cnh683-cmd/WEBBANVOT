<?php
include_once 'Model/ProductModel.php';

class ProductController {
    private $model;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->model = new ProductModel($db);
    }

    public function showHome() {
        // Nhận tham số từ bộ lọc trên menu
        $madm = isset($_GET['madm']) ? $_GET['madm'] : null;
        $mancc = isset($_GET['mancc']) ? $_GET['mancc'] : null;

        // Lấy dữ liệu để đổ vào các menu dropdown
        $categories = $this->model->getCategories();
        $brands = $this->model->getBrands();
        
        // Lấy danh sách sản phẩm theo bộ lọc
        $products = $this->model->getProducts($madm, $mancc);

        // Gọi View để hiển thị
        include 'View/home.php';
    }
}
?>