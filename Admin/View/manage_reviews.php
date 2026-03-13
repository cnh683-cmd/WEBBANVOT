<?php include __DIR__ . '/sidebar.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đánh giá - ALC BADMINTON</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        
        /* Sidebar fix */
        .sidebar { width: 250px; background: #263544; min-height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000; color: #b7c0cd; }
        .sidebar-header { background: #1e88e5; padding: 20px; text-align: center; color: white; font-weight: bold; text-transform: uppercase; }
        .sidebar ul { list-style: none; padding: 0; margin: 0; }
        .sidebar ul li a { display: block; padding: 15px 20px; color: #b7c0cd; text-decoration: none; transition: 0.3s; font-size: 0.95rem; }
        .sidebar ul li a:hover, .sidebar ul li.active a { background: #1a252f; color: white; border-left: 4px solid #1e88e5; }
        .sidebar ul li a i { margin-right: 10px; width: 20px; text-align: center; }

        /* Nội dung chính */
        .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }

        /* Table & Card */
        .card { border-radius: 12px; border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); margin-bottom: 2rem; }
        .table thead { background-color: #263544; color: white; }
        .table thead th { font-weight: 500; text-transform: uppercase; font-size: 13px; padding: 15px; border: none; }
        
        /* Trạng thái phản hồi */
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 11px; font-weight: 600; display: inline-block; }
        .status-replied { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .status-pending { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        
        /* Buttons */
        .btn-edit { background-color: #ffc107; color: #000; border: none; transition: 0.2s; }
        .btn-edit:hover { background-color: #e0a800; color: #000; }
        .btn-delete { background-color: #dc3545; color: #fff; border: none; transition: 0.2s; }
        .btn-delete:hover { background-color: #bb2d3b; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-shield-alt me-2"></i> ALC BADMINTON
    </div>
    <ul>
        <li><a href="index.php?action=overview"><i class="fas fa-tachometer-alt"></i> Tổng quan hệ thống</a></li>
        <li><a href="index.php?action=product_list"><i class="fas fa-box"></i> Quản lý sản phẩm</a></li>
        <li class="active"><a href="index.php?action=manage_reviews"><i class="fas fa-star"></i> Quản lý đánh giá</a></li>
        <li><a href="index.php?action=order_list"><i class="fas fa-file-invoice-dollar"></i> Quản lý đơn hàng</a></li>
        <li><a href="index.php?action=customer"><i class="fas fa-users"></i> Khách hàng</a></li>
        <li><a href="index.php?action=logout"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="container-fluid">
        <h3 class="fw-bold mb-4 text-uppercase">
            <i class="bi bi-star-fill text-warning me-2"></i> QUẢN LÝ ĐÁNH GIÁ
        </h3>

        <div class="card">
            <div class="card-body p-4">
                <form action="index.php" method="GET" class="row g-3 align-items-end">
                    <input type="hidden" name="action" value="manage_reviews">
                    
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-muted">TÌM KIẾM</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="keyword" class="form-control bg-light border-start-0" 
                                   placeholder="Tên sản phẩm hoặc nội dung..." 
                                   value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">TRẠNG THÁI PHẢN HỒI</label>
                        <select name="status_filter" class="form-select bg-light">
                            <option value="all" <?= ($_GET['status_filter'] ?? '') == 'all' ? 'selected' : '' ?>>Tất cả đánh giá</option>
                            <option value="replied" <?= ($_GET['status_filter'] ?? '') == 'replied' ? 'selected' : '' ?>>Đã phản hồi</option>
                            <option value="not_replied" <?= ($_GET['status_filter'] ?? '') == 'not_replied' ? 'selected' : '' ?>>Chưa phản hồi</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="fas fa-filter me-2"></i> LỌC DỮ LIỆU
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 text-center">ID</th>
                            <th>Ảnh</th>
                            <th style="width: 20%;">Sản phẩm</th>
                            <th class="text-center">Sao</th>
                            <th style="width: 30%;">Nội dung & Phản hồi</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($reviews)): foreach($reviews as $r): 
                            $isReplied = !empty($r['TraLoi']);
                        ?>
                        <tr>
                            <td class="text-center text-muted fw-bold ps-4">#<?= $r['MaDanhGia'] ?></td>
                            <td>
                                <img src="public/uploads/<?= $r['HinhAnh'] ?>" width="55" height="55" 
                                     class="rounded shadow-sm border" style="object-fit: cover;" 
                                     onerror="this.src='public/uploads/default.jpg'">
                            </td>
                            <td>
                                <div class="fw-bold text-dark mb-0"><?= $r['TenSP'] ?></div>
                                <small class="text-primary fw-medium"><i class="fas fa-user me-1"></i><?= $r['TenKH'] ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-warning border px-2 py-1">
                                    <?= $r['SoSao'] ?> <i class="fas fa-star"></i>
                                </span>
                            </td>
                            <td>
                                <div class="p-2 rounded bg-light mb-2 border-start border-3 border-warning" style="font-size: 13px;">
                                    <strong>Khách viết:</strong> <em>"<?= htmlspecialchars($r['NoiDung']) ?>"</em>
                                </div>
                                
                                <form action="index.php?action=reply_review" method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="id" value="<?= $r['MaDanhGia'] ?>">
                                    <input type="text" name="reply_content" class="form-control form-control-sm" 
                                           placeholder="Viết phản hồi của shop..." 
                                           value="<?= htmlspecialchars($r['TraLoi'] ?? '') ?>">
                                    <button type="submit" class="btn btn-sm btn-dark px-3" title="Lưu phản hồi">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <?php if($isReplied): ?>
                                    <span class="status-badge status-replied">Đã phản hồi</span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">Chưa phản hồi</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="index.php?action=edit_review&id=<?= $r['MaDanhGia'] ?>" class="btn btn-sm btn-edit" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?action=delete_review&id=<?= $r['MaDanhGia'] ?>" 
                                       class="btn btn-sm btn-delete" 
                                       onclick="return confirm('Bạn chắc chắn muốn xóa đánh giá này?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Không tìm thấy đánh giá nào phù hợp.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>