<?php
require_once __DIR__ . '/../Model/ReviewAdmin.php';

class ReviewAdminController {
    private $model;

    public function __construct($db) {
        $this->model = new ReviewAdmin($db);
    }

    // Hiển thị danh sách đánh giá
    public function index() {
        // Đồng nhất tên biến tham số với index.php: 'status' và 'keyword'
        $keyword = $_GET['keyword'] ?? '';
        $status = $_GET['status'] ?? 'all'; 
        
        // Gọi đúng tên hàm listAllForAdmin trong Model ReviewAdmin
        $reviews = $this->model->listAllForAdmin($status, $keyword);
        
        // Gọi view quản trị
include __DIR__ . '/../View/manage_reviews.php';    }

    // Xử lý phản hồi đánh giá
    public function reply() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $content = $_POST['reply_content'];
            
            // Gọi hàm updateReply trong Model
            if ($this->model->updateReply($id, $content)) {
                header("Location: index.php?action=manage_reviews&msg=success");
            } else {
                header("Location: index.php?action=manage_reviews&msg=error");
            }
            exit();
        }
    }

    // Xử lý xóa đánh giá
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            // Gọi đúng tên hàm delete trong Model (vì Model đặt tên là delete)
            $this->model->delete($id);
        }
        header("Location: index.php?action=manage_reviews");
        exit();
    }
}