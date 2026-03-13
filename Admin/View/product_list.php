<?php include __DIR__ . '/sidebar.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm - ALC Badminton</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .main-content { padding: 20px; background-color: #f4f7f6; min-height: 100vh; }
        .img-preview { 
            width: 120px; height: 120px; 
            object-fit: cover; border-radius: 8px; 
            border: 2px solid #ffc107; margin-bottom: 10px;
            background-color: #fff;
        }
        .table img { object-fit: cover; border-radius: 5px; border: 1px solid #eee; }
        .badge-stock { min-width: 45px; font-size: 0.85rem; }
        .card { border-radius: 12px; }
        .table thead { background-color: #212529; color: white; }
    </style>
</head>
<body>

    <div class="main-content">
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-<?= $_GET['msg'] == 'success' ? 'success' : 'danger' ?> alert-dismissible fade show shadow-sm border-0">
                <i class="fas <?= $_GET['msg'] == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> me-2"></i>
                <?= $_GET['msg'] == 'success' ? 'Thao tác thực hiện thành công!' : 'Lỗi: Không thể hoàn thành yêu cầu.' ?>
                <?php if(isset($_GET['error_detail'])) echo "<br><small>" . htmlspecialchars($_GET['error_detail']) . "</small>"; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-uppercase m-0 text-dark">📦 Quản lý kho sản phẩm</h4>
                <small class="text-muted">Cập nhật và theo dõi hàng hóa của ALC Badminton</small>
            </div>
            <button class="btn btn-success fw-bold shadow-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus-circle me-1"></i> Thêm mới sản phẩm
            </button>
        </div>

        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body">
                <form action="index.php" method="GET" class="row g-2">
                    <input type="hidden" name="action" value="product_list">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="keyword" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm theo tên sản phẩm..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100 shadow-sm"><i class="fas fa-filter me-1"></i> Lọc</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="text-center">
                            <tr>
                                <th width="50">STT</th> <th width="80">ID</th>
                                <th width="100">Ảnh</th>
                                <th class="text-start">Thông tin sản phẩm</th>
                                <th>Giá bán</th>
                                <th>Tồn kho</th>
                                <th>Danh mục</th>
                                <th width="150">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(!empty($products)): 
                            $stt = 1; 
                            foreach($products as $p): ?>
                            <tr>
                                <td class="text-center fw-bold text-primary"><?= $stt++ ?></td> <td class="text-center text-muted">#<?= $p['MaSP'] ?></td>
                                <td class="text-center">
                                    <img src="public/uploads/<?= !empty($p['HinhAnh']) ? $p['HinhAnh'] : 'default.jpg' ?>" width="65" height="65" alt="Sản phẩm">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($p['TenSP']) ?></div>
                                    <small class="text-muted">SKU: SP-<?= str_pad($p['MaSP'], 4, '0', STR_PAD_LEFT) ?></small>
                                </td>
                                <td class="text-center text-danger fw-bold">
                                    <?= number_format((float)$p['Gia'], 0, ',', '.') ?>đ
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $sl = (int)$p['SoLuong']; 
                                        $stockClass = $sl > 10 ? 'success' : ($sl > 0 ? 'warning' : 'danger');
                                    ?>
                                    <span class="badge rounded-pill badge-stock bg-<?= $stockClass ?>">
                                        <?= $sl ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 py-2"><?= htmlspecialchars($p['TenDanhMuc'] ?? 'Chưa phân loại') ?></span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-outline-warning btn-sm me-1 btn-edit shadow-sm" 
                                            data-id="<?= $p['MaSP'] ?>"
                                            data-ten="<?= htmlspecialchars($p['TenSP']) ?>"
                                            data-gia="<?= (int)$p['Gia'] ?>"
                                            data-sl="<?= (int)$p['SoLuong'] ?>"
                                            data-dm="<?= $p['MaDanhMuc'] ?>"
                                            data-ncc="<?= $p['MaNCC'] ?>"
                                            data-kho="<?= $p['MaKho'] ?>"
                                            data-mota="<?= htmlspecialchars($p['MoTa']) ?>"
                                            data-anh="public/uploads/<?= !empty($p['HinhAnh']) ? $p['HinhAnh'] : 'default.jpg' ?>"
                                            data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="index.php?action=product_list&del=<?= $p['MaSP'] ?>" 
                                       class="btn btn-outline-danger btn-sm shadow-sm" 
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm: <?= addslashes($p['TenSP']) ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="8" class="text-center p-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                                    <p class="text-muted">Không tìm thấy sản phẩm nào phù hợp với yêu cầu.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="form_add_product" class="modal-content border-0 shadow-lg" method="POST" enctype="multipart/form-data" action="index.php?action=product_list">
                <div class="modal-header bg-success text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-box-open me-2"></i>Thêm Sản Phẩm Mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Tên sản phẩm mới</label>
                            <input type="text" name="ten" class="form-control border-success" placeholder="Nhập tên sản phẩm (VD: Vợt Yonex Astrox...)" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Danh mục</label>
                            <select name="madm" class="form-select" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php if(!empty($categories)) foreach($categories as $c): ?>
                                    <option value="<?= $c['MaDanhMuc'] ?>"><?= htmlspecialchars($c['TenDanhMuc'] ?? '') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nhà cung cấp</label>
                            <select name="mancc" class="form-select" required>
                                <option value="">-- Chọn NCC --</option>
                                <?php if(!empty($suppliers)) foreach($suppliers as $s): ?>
                                    <option value="<?= $s['MaNCC'] ?>"><?= htmlspecialchars($s['TenNCC'] ?? '') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kho hàng</label>
                            <select name="makho" class="form-select" required>
                                <option value="">-- Chọn kho --</option>
                                <?php if(!empty($warehouses)) foreach($warehouses as $w): ?>
                                    <option value="<?= $w['MaKho'] ?>"><?= htmlspecialchars($w['TenKho'] ?? '') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-primary">Giá nhập kho (VNĐ)</label>
                            <input type="number" name="gia_nhap" id="add_gia_nhap" class="form-control" placeholder="VD: 800000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-danger">Giá bán niêm yết (VNĐ)</label>
                            <input type="number" name="gia" id="add_gia_ban" class="form-control" placeholder="VD: 1200000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Số lượng ban đầu</label>
                            <input type="number" name="sl" class="form-control" value="0" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Hình ảnh sản phẩm</label>
                            <input type="file" name="anh" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea name="mota" class="form-control" rows="3" placeholder="Thông tin chi tiết về sản phẩm..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" name="add_sp" class="btn btn-success px-4 fw-bold shadow-sm">Lưu dữ liệu</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form class="modal-content border-0 shadow-lg" method="POST" enctype="multipart/form-data" action="index.php?action=product_list">
                <div class="modal-header bg-warning py-3">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2"></i>Cập Nhật Thông Tin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="masp" id="edit_id">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Tên sản phẩm</label>
                            <input type="text" name="ten" id="edit_ten" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Danh mục</label>
                            <select name="madm" id="edit_dm" class="form-select" required>
                                <?php if(!empty($categories)) foreach($categories as $c): ?>
                                    <option value="<?= $c['MaDanhMuc'] ?>"><?= htmlspecialchars($c['TenDanhMuc']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nhà cung cấp</label>
                            <select name="mancc" id="edit_ncc" class="form-select" required>
                                <?php if(!empty($suppliers)) foreach($suppliers as $s): ?>
                                    <option value="<?= $s['MaNCC'] ?>"><?= htmlspecialchars($s['TenNCC']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kho hàng</label>
                            <select name="makho" id="edit_kho" class="form-select" required>
                                <?php if(!empty($warehouses)) foreach($warehouses as $w): ?>
                                    <option value="<?= $w['MaKho'] ?>"><?= htmlspecialchars($w['TenKho']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Giá bán</label>
                            <input type="number" name="gia" id="edit_gia" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số lượng tồn</label>
                            <input type="number" name="sl" id="edit_sl" class="form-control" required>
                        </div>
                        <div class="col-md-12 text-center py-2">
                            <p class="small text-muted mb-1">Ảnh hiện tại:</p>
                            <img id="edit_preview" src="" class="img-preview shadow-sm" alt="Preview">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Cập nhật ảnh mới (để trống nếu giữ nguyên)</label>
                            <input type="file" name="anh" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Mô tả</label>
                            <textarea name="mota" id="edit_mota" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="edit_sp" class="btn btn-warning px-4 fw-bold shadow-sm">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validation cho Form Thêm Sản Phẩm (Kiểm tra Giá bán > Giá nhập)
            const formAdd = document.getElementById('form_add_product');
            if(formAdd) {
                formAdd.addEventListener('submit', function(e) {
                    const giaNhap = parseFloat(document.getElementById('add_gia_nhap').value);
                    const giaBan = parseFloat(document.getElementById('add_gia_ban').value);
                    
                    if(giaBan <= giaNhap) {
                        e.preventDefault(); // Chặn gửi form về server
                        alert("LỖI: Giá bán (" + giaBan.toLocaleString('vi-VN') + "đ) phải cao hơn Giá nhập (" + giaNhap.toLocaleString('vi-VN') + "đ) để đảm bảo lợi nhuận!");
                        document.getElementById('add_gia_ban').focus();
                    }
                });
            }

            // Gán dữ liệu cho Modal Sửa
            const editBtns = document.querySelectorAll('.btn-edit');
            editBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('edit_id').value = this.getAttribute('data-id');
                    document.getElementById('edit_ten').value = this.getAttribute('data-ten');
                    document.getElementById('edit_gia').value = this.getAttribute('data-gia');
                    document.getElementById('edit_sl').value = this.getAttribute('data-sl');
                    document.getElementById('edit_mota').value = this.getAttribute('data-mota');
                    document.getElementById('edit_dm').value = this.getAttribute('data-dm');
                    document.getElementById('edit_ncc').value = this.getAttribute('data-ncc');
                    document.getElementById('edit_kho').value = this.getAttribute('data-kho');
                    
                    const anhPath = this.getAttribute('data-anh');
                    document.getElementById('edit_preview').src = anhPath || "public/uploads/default.jpg";
                });
            });
        });
    </script>
</body>
</html>