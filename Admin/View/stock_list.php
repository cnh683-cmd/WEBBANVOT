<?php include __DIR__ . '/sidebar.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Quản lý phiếu nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .table thead { background:#1f2937; color:white; font-weight:600; }
        .table tbody tr:hover { background:#f5f7fa; transition:0.2s; }
        .badge-stock { background:#22c55e; padding:6px 10px; border-radius:6px; font-size:13px; color: white; }
        .badge-phieu { background:#3b82f6; padding:6px 10px; border-radius:6px; font-size:13px; color: white; }
        .img-product { width:45px; height:45px; object-fit:cover; border-radius:6px; border:1px solid #ddd; }
        .table td { vertical-align:middle; }
    </style>
</head>

<body>
<div class="main-content">
    <h3 class="mb-4 fw-bold text-uppercase">
        <i class="fas fa-warehouse me-2"></i>Quản lý phiếu nhập
    </h3>

    <div style="display:flex;gap:10px;margin-bottom:20px;background:#f8f9fa;padding:12px;border-radius:8px;">
        <form method="GET" style="display:flex;width:100%;gap:10px;">
            <input type="hidden" name="action" value="stock">
            <input type="text" name="search" placeholder="Tìm kiếm theo tên sản phẩm..." value="<?= $_GET['search'] ?? '' ?>" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;outline:none;font-size:14px;">
            <button type="submit" style="background:#1a73e8;color:white;border:none;padding:10px 20px;border-radius:6px;cursor:pointer;font-weight:500;">
                Tìm Kiếm
            </button>
        </form>
    </div>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addImport">
        <i class="fas fa-file-import"></i> Thêm phiếu nhập
    </button>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0 align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Mã phiếu</th>
                        <th>Ngày nhập</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Tồn kho</th>
                        <th>Ghi chú</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                    <tr>
                        <td class="text-center"><?= $p['MaSP'] ?></td>
                        <td class="text-center">
                            <span class="badge-phieu"><?= $p['MaPhieuNhap'] ?? '-' ?></span>
                        </td>
                        <td class="text-center"><?= $p['NgayNhap'] ?? '-' ?></td>
                        <td class="text-center">
                            <img src="public/uploads/<?= $p['HinhAnh'] ?>" class="img-product" onerror="this.src='public/uploads/default.png'">
                        </td>
                        <td class="fw-semibold text-primary"><?= $p['TenSP'] ?></td>
                        <td class="text-center">
                            <span class="badge-stock">
                                <?= $p['SoLuong'] ?? $p['TonKho'] ?? 0 ?>
                            </span>
                        </td>
                        <td><?= $p['GhiChu'] ?? '-' ?></td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $p['MaPhieuNhap'] ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="index.php?action=delete_import&id=<?= $p['MaPhieuNhap'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa phiếu này? Tồn kho sẽ được trừ lại tương ứng!')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach($products as $p): ?>
<div class="modal fade" id="edit<?= $p['MaPhieuNhap'] ?>">
    <div class="modal-dialog">
        <form method="POST" action="index.php?action=update_import">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Sửa phiếu nhập</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="maphieu" value="<?= $p['MaPhieuNhap'] ?>">
                    <label class="mb-1">Ngày nhập</label>
                    <input type="datetime-local" name="ngaynhap" class="form-control mb-3" value="<?= date('Y-m-d\TH:i',strtotime($p['NgayNhap'] ?? 'now')) ?>" required>
                    <label class="mb-1">Ghi chú</label>
                    <input type="text" name="ghichu" value="<?= $p['GhiChu'] ?? '' ?>" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button class="btn btn-warning">Lưu thay đổi</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="addImport">
    <div class="modal-dialog">
        <form method="POST" action="index.php?action=stock_import">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-file-import me-2"></i> Thêm phiếu nhập</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="mb-1">Nhà cung cấp</label>
                    <select name="mancc" class="form-control mb-3" required>
                        <option value="">-- Chọn nhà cung cấp --</option>
                        <?php foreach($nccs as $ncc): ?>
                            <option value="<?= $ncc['MaNCC'] ?>"><?= $ncc['TenNCC'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label class="mb-1">Kho</label>
                    <select name="makho" class="form-control mb-3" required>
                        <option value="">-- Chọn kho --</option>
                        <?php foreach($khos as $kho): ?>
                            <option value="<?= $kho['MaKho'] ?>"><?= $kho['TenKho'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label class="mb-1">Sản phẩm</label>
                    <select name="masp" class="form-control mb-3" required>
                        <option value="">-- Chọn sản phẩm cần nhập --</option>
                        <?php foreach($spList as $sp): ?>
                            <option value="<?= $sp['MaSP'] ?>"><?= $sp['TenSP'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label class="mb-1">Ngày nhập</label>
                    <input type="datetime-local" name="ngaynhap" class="form-control mb-3" value="<?= date('Y-m-d\TH:i') ?>" required>

                    <label class="mb-1">Số lượng</label>
                    <input type="number" name="soluong" id="soluong" class="form-control mb-3" min="1" required>

                    <label class="mb-1">Giá nhập</label>
                    <input type="number" name="gianhap" id="gianhap" class="form-control mb-3" min="0" required>

                    <label class="mb-1">Tổng tiền</label>
                    <input type="number" name="tongtien" id="tongtien" class="form-control mb-3" readonly>

                    <label class="mb-1">Ghi chú</label>
                    <input type="text" name="ghichu" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button class="btn btn-success">Lưu phiếu nhập</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function tinhTien(){
        let sl = document.getElementById("soluong").value;
        let gia = document.getElementById("gianhap").value;
        if(sl && gia){
            document.getElementById("tongtien").value = sl * gia;
        }else{
            document.getElementById("tongtien").value = "";
        }
    }
    document.getElementById("soluong").addEventListener("input", tinhTien);
    document.getElementById("gianhap").addEventListener("input", tinhTien);
</script>
</body>
</html>