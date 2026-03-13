<?php include __DIR__ . '/sidebar.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { font-family: 'Inter', sans-serif; color: #334155; background-color: #f8fafc; }
    .main-content { padding: 30px; }
    .page-title { font-size: 1.5rem; font-weight: 700; display: flex; align-items: center; margin-bottom: 25px; text-transform: uppercase; }
    .action-bar { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .search-box { display: flex; width: 450px; }
    .search-box input { border: 1px solid #e2e8f0; border-radius: 4px 0 0 4px; padding: 8px 15px; flex-grow: 1; outline: none; }
    .btn-search { background-color: #0d6efd; color: white; border: none; border-radius: 0 4px 4px 0; padding: 8px 25px; }
    .btn-add { background-color: #198754; color: white; border: none; border-radius: 6px; padding: 10px 20px; font-weight: 600; }
    .table-container { background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; }
    .table thead th { background-color: #f8fafc; color: #475569; font-weight: 600; text-align: center; padding: 15px; border-bottom: 1px solid #e2e8f0; }
    .table tbody td { padding: 15px; vertical-align: middle; text-align: center; border-bottom: 1px solid #f1f5f9; }
    .db-badge { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 4px 12px; border-radius: 4px; font-weight: 600; color: #475569; }
    .btn-act { width: 32px; height: 32px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; border: none; color: white; transition: 0.2s; }
    .btn-edit { background-color: #ffc107; color: #000; }
    .btn-delete { background-color: #dc3545; }
</style>

<div class="main-content">
    <h3 class="page-title"><i class="fas fa-warehouse me-2 text-primary"></i> QUẢN LÝ KHO HÀNG</h3>

    <div class="action-bar shadow-sm">
        <form method="GET" action="index.php" class="search-box">
            <input type="hidden" name="action" value="warehouse_list">
            <input type="text" name="search" placeholder="Tìm tên hoặc mã kho..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button class="btn-search" type="submit"><i class="fas fa-search"></i> Tìm</button>
        </form>
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#warehouseModal" onclick="prepareAdd()">
            <i class="fas fa-plus me-2"></i> Thêm chi nhánh
        </button>
    </div>
    
    <div class="table-container shadow-sm">
        <table class="table">
            <thead>
                <tr>
                    <th width="70">STT</th>
                    <th class="text-start">Tên kho hàng</th>
                    <th width="120">Mã Kho</th>
                    <th class="text-start">Địa chỉ</th>
                    <th width="130">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $stt = 1;
                if(!empty($warehouses)): foreach($warehouses as $w): ?>
                <tr>
                    <td><?= $stt++ ?></td>
                    <td class="text-start fw-bold"><?= htmlspecialchars($w['TenKho']) ?></td>
                    <td><span class="db-badge">W-<?= $w['MaKho'] ?></span></td>
                    <td class="text-start text-secondary"><?= htmlspecialchars($w['DiaChi']) ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm me-1"
                            data-bs-toggle="modal"
                            data-bs-target="#warehouseModal"
                            onclick="prepareEdit('<?= $w['MaKho'] ?>','<?= $w['TenKho'] ?>','<?= $w['DiaChi'] ?>')">
                            <i class="fas fa-edit"></i> Sửa
                        </button>

                        <a href="index.php?action=warehouse_delete&id=<?= $w['MaKho'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa kho này?')">
                            <i class="fas fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" class="py-5 text-muted">Không tìm thấy dữ liệu kho hàng.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="warehouseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg" method="POST" action="index.php?action=warehouse_add" id="warehouseForm">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalTitle">THÊM KHO MỚI</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="makho" id="form_makho">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Tên kho hàng</label>
                    <input type="text" name="tenkho" id="form_tenkho" class="form-control" placeholder="Nhập tên kho..." required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold">Địa chỉ</label>
                    <textarea name="diachi" id="form_diachi" class="form-control" rows="3" placeholder="Nhập địa chỉ chi tiết..." required></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-primary px-4 fw-bold">Lưu dữ liệu</button>
            </div>
        </form>
    </div>
</div>

<script>
// Khi nhấn nút "Thêm chi nhánh"
function prepareAdd() {
    document.getElementById('modalTitle').innerText = 'THÊM KHO MỚI';
    // Đặt action gửi tới warehouse_add
    document.getElementById('warehouseForm').action = "index.php?action=warehouse_add";
    // Xóa trắng các ô nhập
    document.getElementById('form_makho').value = "";
    document.getElementById('form_tenkho').value = "";
    document.getElementById('form_diachi').value = "";
}

// Khi nhấn nút "Sửa" (Icon bút chì)
function prepareEdit(id, ten, diachi) {
    document.getElementById('modalTitle').innerText = 'CẬP NHẬT KHO';
    // Đặt action gửi tới warehouse_edit
    document.getElementById('warehouseForm').action = "index.php?action=warehouse_edit";
    // Điền dữ liệu cũ vào ô nhập
    document.getElementById('form_makho').value = id;
    document.getElementById('form_tenkho').value = ten;
    document.getElementById('form_diachi').value = diachi;
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>