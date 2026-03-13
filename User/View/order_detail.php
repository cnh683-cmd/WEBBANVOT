<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Chi tiết đơn hàng #<?= $order['MaDonHang'] ?></title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; font-size: 14px; }
        .container { max-width: 900px; margin: 40px auto; }
        .invoice-card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e5e5e5; }
        .invoice-header { background: #003366; color: white; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center; }
        .invoice-title { font-weight: 700; font-size: 1.1rem; text-transform: uppercase; margin: 0; }
        .invoice-body { padding: 30px; }
        .info-box { margin-bottom: 25px; }
        .info-title { font-weight: 700; color: #003366; border-bottom: 2px solid #f0f0f0; padding-bottom: 8px; margin-bottom: 15px; font-size: 1rem; }
        .row-info { display: flex; margin-bottom: 8px; }
        .label-info { width: 130px; font-weight: 600; color: #666; }
        .val-info { flex: 1; color: #333; font-weight: 500; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-custom th { background: #f8f9fa; text-align: left; padding: 12px; color: #555; font-weight: 600; border-bottom: 2px solid #eee; }
        .table-custom td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .prod-img-small { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; margin-right: 10px; }
        .total-section { background: #f9f9f9; padding: 20px; text-align: right; border-top: 1px solid #eee; }
        .total-row { display: flex; justify-content: flex-end; align-items: center; margin-bottom: 8px; font-size: 0.95rem; }
        .total-label-sm { width: auto; padding-right: 20px; color: #666; text-align: right; }
        .total-amount-sm { width: 150px; font-weight: 600; color: #333; text-align: right; }
        .final-total { margin-top: 15px; padding-top: 15px; border-top: 1px dashed #ccc; display: flex; justify-content: flex-end; align-items: center; }
        .total-label { font-size: 1.1rem; color: #333; margin-right: 15px; font-weight: 800; text-transform: uppercase; }
        .total-amount { font-size: 1.5rem; color: #d0021b; font-weight: 800; }
        
        /* Badge trạng thái */
        .status-badge { padding: 6px 15px; border-radius: 50px; font-size: 0.85rem; font-weight: bold; }
        .stt-choduyet { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .stt-dathanhtoan { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .stt-danggiao { background: #cce5ff; color: #004085; border: 1px solid #b8daff; }
        .stt-dagiao { background: #28a745; color: #fff; }
        .stt-huy { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        /* Style Đánh giá */
        .btn-rating { background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 0.8rem; transition: 0.3s; }
        .btn-rating:hover { background: #ea580c; color: white; }
        .star-rating i { font-size: 1.8rem; color: #cbd5e1; cursor: pointer; transition: 0.2s; margin: 0 4px; }
        .star-rating i.active { color: #f59e0b; }
    </style>
</head>
<body>

    <nav class="navbar navbar-light bg-white shadow-sm mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-dark fw-bold" href="index.php?action=history">
                <i class="fa fa-arrow-left me-2"></i> Quay lại lịch sử đơn hàng
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="invoice-card">
            <div class="invoice-header">
                <div>
                    <h5 class="invoice-title">Hóa đơn #<?= $order['MaDonHang'] ?></h5>
                    <small style="opacity: 0.8;">Ngày đặt: <?= date('d/m/Y - H:i', strtotime($order['NgayDat'])) ?></small>
                </div>
                <div>
                    <?php 
                        $stt = $order['TrangThai'];
                        $class = "stt-choduyet";
                        $txt = "Chờ duyệt";
                        switch($stt) {
                            case 'ChoDuyet': $txt = 'Đã đặt hàng'; $class = 'stt-choduyet'; break;
                            case 'DaThanhToan': $txt = 'Đã thanh toán'; $class = 'stt-dathanhtoan'; break;
                            case 'DangGiao': $txt = 'Đang giao hàng'; $class = 'stt-danggiao'; break;
                            case 'DaGiao': $txt = 'Giao thành công'; $class = 'stt-dagiao'; break;
                            case 'Huy': $txt = 'Đã hủy'; $class = 'stt-huy'; break;
                        }
                    ?>
                    <span class="status-badge <?= $class ?>"><?= $txt ?></span>
                </div>
            </div>

            <div class="invoice-body">
                <div class="row">
                    <div class="col-md-6 info-box">
                        <h6 class="info-title"><i class="fa fa-user me-2"></i>Thông tin nhận hàng</h6>
                        <div class="row-info">
                            <span class="label-info">Người nhận:</span>
                            <span class="val-info"><?= htmlspecialchars($order['TenKH']) ?></span>
                        </div>
                        <div class="row-info">
                            <span class="label-info">Số điện thoại:</span>
                            <span class="val-info"><?= htmlspecialchars($order['SDT']) ?></span>
                        </div>
                        <div class="row-info">
                            <span class="label-info">Địa chỉ:</span>
                            <span class="val-info"><?= htmlspecialchars($order['DiaChi']) ?></span>
                        </div>
                    </div>

                    <div class="col-md-6 info-box">
                        <h6 class="info-title"><i class="fa fa-credit-card me-2"></i>Thanh toán & Ghi chú</h6>
                        <div class="row-info">
                            <span class="label-info">Phương thức:</span>
                            <span class="val-info">
                                <?= ($order['PhuongThucTT'] == 'momo') ? 'Ví điện tử MoMo' : 'Thanh toán khi nhận hàng (COD)' ?>
                            </span>
                        </div>
                        <div class="row-info">
                            <span class="label-info">Trạng thái TT:</span>
                            <span class="val-info">
                                <?php if($order['PhuongThucTT'] == 'momo' || $order['TrangThai'] == 'DaGiao' || $order['TrangThai'] == 'DaThanhToan'): ?>
                                    <span class="text-success fw-bold"><i class="fa fa-check-circle me-1"></i>Đã thanh toán</span>
                                <?php else: ?>
                                    <span class="text-warning fw-bold"><i class="fa fa-clock me-1"></i>Chưa thanh toán</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="row-info">
                            <span class="label-info">Ghi chú:</span>
                            <span class="val-info fst-italic text-muted small">
                                <?= !empty($order['GhiChu']) ? htmlspecialchars($order['GhiChu']) : 'Không có ghi chú' ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="info-box mt-2">
                    <h6 class="info-title"><i class="fa fa-box-open me-2"></i>Chi tiết sản phẩm</h6>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Đơn giá</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                    <?php if($order['TrangThai'] == 'DaGiao'): ?>
                                        <th class="text-center">Thao tác</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $tamTinh = 0;
                                foreach($items as $item): 
                                    $thanhTien = $item['DonGia'] * $item['SoLuong'];
                                    $tamTinh += $thanhTien;
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php $img = !empty($item['HinhAnh']) ? "public/uploads/".$item['HinhAnh'] : "public/uploads/default.png"; ?>
                                            <img src="<?= $img ?>" class="prod-img-small">
                                            <span class="fw-bold text-dark"><?= htmlspecialchars($item['TenSP']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center"><?= number_format($item['DonGia']) ?> ₫</td>
                                    <td class="text-center">x<?= $item['SoLuong'] ?></td>
                                    <td class="text-end fw-bold"><?= number_format($thanhTien) ?> ₫</td>
                                    
                                    <?php if($order['TrangThai'] == 'DaGiao'): ?>
                                    <td class="text-center">
                                        <button type="button" class="btn-rating" 
                                                onclick="openRatingModal(<?= $item['MaSP'] ?>, '<?= htmlspecialchars($item['TenSP'], ENT_QUOTES) ?>')">
                                            ĐÁNH GIÁ
                                        </button>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="total-section">
                <div class="total-row">
                    <span class="total-label-sm">Tạm tính:</span>
                    <span class="total-amount-sm"><?= number_format($tamTinh) ?> ₫</span>
                </div>

                <?php $phiShip = $order['PhiShip'] ?? 30000; ?>
                <div class="total-row">
                    <span class="total-label-sm">Phí vận chuyển:</span>
                    <span class="total-amount-sm"><?= number_format($phiShip) ?> ₫</span>
                </div>

                <?php 
                    $giamGia = $order['GiamGia'] ?? 0;
                    if($giamGia > 0): 
                ?>
                <div class="total-row text-success">
                    <span class="total-label-sm">
                        Voucher giảm <?= !empty($order['CodeVoucher']) ? "({$order['CodeVoucher']})" : "" ?>:
                    </span>
                    <span class="total-amount-sm">-<?= number_format($giamGia) ?> ₫</span>
                </div>
                <?php endif; ?>

                <div class="final-total">
                    <span class="total-label">Tổng thanh toán:</span>
                    <span class="total-amount"><?= number_format($order['TongTien']) ?> ₫</span>
                </div>
            </div>
        </div>
        
        <?php if($order['TrangThai'] == 'ChoDuyet'): ?>
        <div class="text-center mt-4">
             <a href="index.php?action=cancel_order&id=<?= $order['MaDonHang'] ?>" 
                onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?')" 
                class="btn btn-danger btn-sm px-4">Hủy đơn hàng</a>
        </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="ratingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-primary" id="ratingTitle" style="color: #003366 !important;">Đánh giá sản phẩm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="index.php?action=submit_rating&from=detail" method="POST" enctype="multipart/form-data">
                    <div class="modal-body text-center">
                        <input type="hidden" name="maSP" id="modal_ma_sp">
                        <input type="hidden" name="maDonHang" value="<?= $order['MaDonHang'] ?>">
                        
                        <p class="text-muted small mb-2">Sản phẩm: <span id="display_product_name" class="fw-bold text-dark"></span></p>
                        
                        <div class="star-rating mb-3" id="starContainer">
                            <i class="bi bi-star-fill active" data-value="1"></i>
                            <i class="bi bi-star-fill active" data-value="2"></i>
                            <i class="bi bi-star-fill active" data-value="3"></i>
                            <i class="bi bi-star-fill active" data-value="4"></i>
                            <i class="bi bi-star-fill active" data-value="5"></i>
                            <input type="hidden" name="soSao" id="rating_value" value="5">
                        </div>
                        
                        <textarea class="form-control border-0 bg-light p-3 mb-3" name="noiDung" rows="3" 
                                  placeholder="Sản phẩm rất tuyệt vời, chất lượng tốt..." style="border-radius: 12px;" required></textarea>
                        
                        <div class="text-start">
                            <label class="form-label small fw-bold text-secondary"><i class="bi bi-camera me-1"></i> Thêm ảnh thực tế (không bắt buộc)</label>
                            <input type="file" name="hinhAnh" class="form-control form-control-sm" accept="image/*" style="border-radius: 8px;">
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn rounded-pill px-4 fw-bold" style="background: #003366; color: white;">GỬI ĐÁNH GIÁ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openRatingModal(productId, productName) {
            document.getElementById('modal_ma_sp').value = productId;
            document.getElementById('display_product_name').innerText = productName;

            var myModal = new bootstrap.Modal(document.getElementById('ratingModal'));
            myModal.show();
        }

        const stars = document.querySelectorAll('#starContainer i');
        stars.forEach(star => {
            star.onclick = function() {
                let val = this.getAttribute('data-value');
                document.getElementById('rating_value').value = val;
                stars.forEach(s => {
                    if(parseInt(s.getAttribute('data-value')) <= parseInt(val)) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            }
        });
    </script>
</body>
</html>