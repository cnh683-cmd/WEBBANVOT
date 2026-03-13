<?php
// check_db.php
require_once 'config/db.php'; // Đường dẫn đến file cấu hình DB của bạn

try {
    $database = new Database();
    $conn = $database->getConnection();

    echo "<h3>1. Code đang kết nối vào Database tên là: <span style='color:red'>";
    // Lệnh này sẽ in ra tên Database mà code đang thực sự dùng
    echo $conn->query("SELECT DATABASE()")->fetchColumn();
    echo "</span></h3>";

    echo "<hr>";

    echo "<h3>2. Đơn hàng mới nhất trong Database này là:</h3>";
    $stmt = $conn->query("SELECT * FROM donhang ORDER BY NgayDat DESC LIMIT 1");
    $latestOrder = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($latestOrder) {
        echo "<pre>";
        print_r($latestOrder);
        echo "</pre>";
    } else {
        echo "Không tìm thấy đơn hàng nào!";
    }

} catch (Exception $e) {
    echo "Lỗi kết nối: " . $e->getMessage();
}
?>