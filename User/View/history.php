<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Đơn hàng của tôi | ACL BADMINTON</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #003366; --accent: #ee4d2d; --bg: #f4f7fa; --glass: rgba(255, 255, 255, 0.95); }
        body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; }
        .animate-in { animation: slideUp 0.8s cubic-bezier(0.2, 1, 0.3, 1); }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .navbar { background: var(--primary) !important; }
        .order-tabs { display: flex; background: var(--glass); backdrop-filter: blur(10px); margin-bottom: 25px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow-x: auto; border: 1px solid rgba(255,255,255,0.4); padding: 5px; }
        .tab-item { flex: 1; min-width: 120px; text-align: center; padding: 12px 10px; color: #64748b; text-decoration: none; border-radius: 12px; transition: 0.3s; font-size: 0.85rem; font-weight: 600; position: relative; }
        .tab-item i { display: block; font-size: 1.2rem; margin-bottom: 4px; }
        .tab-item.active { background: white; color: var(--primary); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .badge-count { position: absolute; top: 8px; right: 12px; background: var(--accent); color: white; border-radius: 20px; padding: 2px 7px; font-size: 0.65rem; font-weight: 800; border: 2px solid white; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .order-content { background: var(--glass); padding: 30px; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.4); }
        .history-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 25px; }
        .history-header h5 { font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 12px; }
        .table tbody td { vertical-align: middle; padding: 20px 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; }
        .stt-pill { padding: 6px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
        .stt-pill.waiting { background: #fffbeb; color: #b45309; } 
        .stt-pill.success { background: #f0fdf4; color: #16a34a; }
        .stt-pill.danger { background: #fef2f2; color: #dc2626; }
        .stt-pill.shipping { background: #eff6ff; color: #2563eb; }
        .btn-detail { background: #f1f5f9; color: #475569; padding: 8px 16px; border-radius: 10px; font-weight: 600; font-size: 0.8rem; text-decoration: none; transition: 0.3s; display: inline-block; border: none; }
        .btn-detail:hover { background: var(--primary); color: white; }
        .btn-cancel { color: #ef4444; font-size: 0.8rem; font-weight: 600; text-decoration: none; margin-left: 10px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">ACL BADMINTON</a>
            <div class="ms-auto"><a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3"><i class="bi bi-house-door me-1"></i> Trang chủ</a></div>
        </div>
    </nav>

    <div class="container py-4 animate-in">
        <?php 
            $current_tab = $_GET['status'] ?? 'all'; 
            $counts = ['ChoDuyet' => 0, 'DaThanhToan' => 0, 'DangGiao' => 0, 'HoanThanh' => 0, 'Huy' => 0];
            $filtered_orders = [];

            if (isset($orders) && is_array($orders)) {
                foreach ($orders as $data) {
                    $o = $data['info'];
                    $stt = trim($o['TrangThai'] ?? '');
                    $pttt = strtolower(trim($o['PhuongThucTT'] ?? ''));
                    $daXem = isset($o['KhachDaXem']) ? (int)$o['KhachDaXem'] : 3; 

                    if ($stt == 'ChoDuyet' && $daXem == 0) $counts['ChoDuyet']++;
                    if ($stt == 'DangGiao' && $daXem == 0) $counts['DangGiao']++;
                    if ($stt == 'Huy' && $daXem == 0) $counts['Huy']++;
                    if (($stt == 'DaThanhToan' && $daXem == 0) || ($stt == 'DaGiao' && $pttt == 'cod' && ($daXem == 0 || $daXem == 2))) $counts['DaThanhToan']++;
                    if (($stt == 'DaGiao' && $pttt != 'cod' && $daXem == 0) || ($stt == 'DaGiao' && $pttt == 'cod' && ($daXem == 0 || $daXem == 1))) $counts['HoanThanh']++;

                    $show = ($current_tab == 'all') || ($current_tab == $stt) || ($current_tab == 'HoanThanh' && $stt == 'DaGiao');
                    if ($show) $filtered_orders[] = $data;
                }
            }
        ?>

        <div class="order-tabs">
            <?php 
                $tabs = [
                    'all' => ['Tất cả', 'bi-collection'],
                    'ChoDuyet' => ['Chờ duyệt', 'bi-credit-card'],
                    'DaThanhToan' => ['Đã thanh toán', 'bi-check2-circle'],
                    'DangGiao' => ['Đang giao', 'bi-truck'],
                    'HoanThanh' => ['Thành công', 'bi-bag-check'],
                    'Huy' => ['Đã hủy', 'bi-x-circle']
                ];
                foreach ($tabs as $key => $val):
            ?>
                <a href="index.php?action=history&status=<?= $key ?>" class="tab-item <?= $current_tab == $key ? 'active' : '' ?>">
                    <i class="bi <?= $val[1] ?>"></i> <?= $val[0] ?>
                    <?php if(isset($counts[$key]) && $counts[$key] > 0) echo '<span class="badge-count">'.$counts[$key].'</span>'; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="order-content">
            <div class="history-header d-flex justify-content-between align-items-center">
                <div>
                    <h5><i class="bi bi-clock-history"></i> Lịch sử đơn hàng</h5>
                </div>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?= count($filtered_orders) ?> đơn hàng</span>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th class="text-center">Mã đơn</th><th>Ngày đặt</th><th>Tổng tiền</th><th class="text-center">Trạng thái</th><th class="text-end">Thao tác</th></tr>
                    </thead>
                    <tbody>
                        <?php if(empty($filtered_orders)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Không tìm thấy đơn hàng nào.</td></tr>
                        <?php else: ?>
                            <?php foreach($filtered_orders as $data): 
                                $o = $data['info']; 
                                $dbStatus = trim($o['TrangThai'] ?? '');
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-primary">#<?= $o['MaDonHang'] ?></td>
                                <td><?= date('d/m/Y', strtotime($o['NgayDat'])) ?></td>
                                <td><span class="fw-bold text-dark"><?= number_format($o['TongTien']) ?>₫</span></td>
                                <td class="text-center">
                                    <?php 
                                        $stt_map = ['DaGiao'=>['Thành công','success'], 'Huy'=>['Đã hủy','danger'], 'DangGiao'=>['Đang giao','shipping'], 'DaThanhToan'=>['Đã thanh toán','success'], 'ChoDuyet'=>['Chờ duyệt','waiting']];
                                        $cur = $stt_map[$dbStatus] ?? ['Không xác định','waiting'];
                                    ?>
                                    <span class="stt-pill <?= $cur[1] ?>"><i class="bi bi-dot"></i> <?= $cur[0] ?></span>
                                </td>
                                <td class="text-end">
                                    <a href="index.php?action=orderDetail&id=<?= $o['MaDonHang'] ?>" class="btn-detail">CHI TIẾT</a>
                                    
                                    <?php if($dbStatus == 'ChoDuyet'): ?>
                                        <a href="javascript:void(0)" onclick="confirmCancel(<?= $o['MaDonHang'] ?>)" class="btn-cancel">HỦY</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmCancel(orderId) {
            if(confirm('Bạn có chắc chắn muốn hủy đơn hàng #' + orderId + ' không?')) {
                window.location.href = 'index.php?action=cancelOrder&id=' + orderId;
            }
        }
    </script>
</body>
</html>