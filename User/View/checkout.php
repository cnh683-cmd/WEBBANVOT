<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Thanh Toán - Badminton Shop</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .container-checkout { max-width: 1100px; margin: 40px auto; display: grid; grid-template-columns: 1.8fr 1.2fr; gap: 40px; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; margin-bottom: 15px; border-radius: 5px; }
        .order-summary { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #eee; position: sticky; top: 20px; }
        .cart-item { display: flex; gap: 15px; margin-bottom: 15px; border-bottom: 1px dashed #eee; padding-bottom: 15px; }
        .cart-img { width: 60px; height: 60px; object-fit: contain; border: 1px solid #eee; border-radius: 4px; }
        .btn-checkout { width: 100%; background: #000; color: white; padding: 18px; border: none; font-weight: bold; cursor: pointer; text-transform: uppercase; transition: 0.3s; border-radius: 5px; }
        .btn-checkout:hover { background: #333; transform: translateY(-2px); }
        .payment-label { display: flex; align-items: center; justify-content: center; height: 60px; border: 1px solid #ddd; cursor: pointer; background: white; width: 100%; border-radius: 5px; transition: 0.2s; }
        input[type="radio"]:checked + .payment-label { border: 2px solid #d0021b; background: #fff5f5; color: #d0021b; }
        @media (max-width: 768px) { .container-checkout { grid-template-columns: 1fr; padding: 0 15px; } }
        
        /* Ẩn mũi tên input number */
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
        .form-control-sm { padding: 0.25rem 0.1rem !important; }

        /* CSS MỚI CHO VOUCHER */
        .shopee-voucher-trigger {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px;
            cursor: pointer; background-color: #fff; transition: 0.2s;
        }
        .shopee-voucher-trigger:hover { border-color: #d0021b; }
        .shopee-voucher-left { display: flex; align-items: center; font-weight: bold; }
        .shopee-voucher-right { display: flex; align-items: center; }
        
        /* Modal Voucher */
        .modal-voucher {
            display: none; position: fixed; z-index: 1050; left: 0; top: 0;
            width: 100%; height: 100%; overflow: hidden; background-color: rgba(0,0,0,0.5);
        }
        .modal-voucher-content {
            background-color: #f4f4f4; margin: 5% auto; width: 95%; max-width: 450px;
            border-radius: 8px; display: flex; flex-direction: column; height: 80vh;
            animation: slideUp 0.3s ease-out;
        }
        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .modal-voucher-header {
            padding: 15px 20px; background: #fff; border-bottom: 1px solid #ddd;
            display: flex; justify-content: space-between; align-items: center; border-radius: 8px 8px 0 0;
        }
        .modal-voucher-header h5 { margin: 0; font-weight: bold; }
        .close-voucher { font-size: 24px; cursor: pointer; color: #aaa; line-height: 1; }
        .close-voucher:hover { color: #333; }
        .modal-voucher-body { padding: 15px; overflow-y: auto; flex-grow: 1; }
        
        /* Item Voucher */
        .voucher-item {
            display: flex; background: #fff; margin-bottom: 12px; border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 5px solid #d0021b; position: relative;
        }
        .voucher-icon {
            width: 80px; background: #d0021b; color: #fff; display: flex; flex-direction: column;
            align-items: center; justify-content: center; font-size: 24px;
        }
        .voucher-icon span { font-size: 11px; margin-top: 5px; text-align: center; font-weight: bold;}
        .voucher-info { padding: 12px; flex-grow: 1; }
        .voucher-title { margin: 0 0 5px 0; font-weight: bold; font-size: 15px; }
        .voucher-date { margin: 0; color: #888; font-size: 12px; }
        .voucher-radio { padding: 10px 15px; display: flex; align-items: center; }
        .voucher-radio input[type="radio"] { width: 20px; height: 20px; accent-color: #d0021b; cursor: pointer; }
        
        .modal-voucher-footer { padding: 15px; background: #fff; border-top: 1px solid #ddd; border-radius: 0 0 8px 8px; }
        .btn-apply-voucher { width: 100%; padding: 12px; background: #d0021b; color: white; border: none; border-radius: 4px; font-weight: bold; font-size: 16px; cursor: pointer; }
        .btn-apply-voucher:hover { background: #b00015; }
    </style>
</head>
<body>

    <div class="bg-white py-3 shadow-sm mb-4">
        <div class="container d-flex align-items-center">
            <a href="index.php" class="text-decoration-none text-dark fw-bold fs-4 me-3">ALC BADMINTON</a>
            <span class="text-muted border-start ps-3">Thanh Toán</span>
        </div>
    </div>

    <form action="index.php?action=handle_checkout" method="POST" id="checkoutForm">
    
    <?php 
    $finalBuyNowId = $_GET['id'] ?? ($_POST['buy_now_id'] ?? 0);
    if($finalBuyNowId > 0): 
    ?>
        <input type="hidden" name="buy_now_id" value="<?= (int)$finalBuyNowId ?>">
    <?php endif; ?>

    <div class="container container-checkout">
        <div>
            <h4 class="mb-3 fw-bold">Thông tin giao hàng</h4>
            <?php 
                $u_ho = ''; $u_ten = ''; $u_email = ''; $u_sdt = ''; $u_diachi = '';
                $u_district = ''; $u_city = ''; 

                if(isset($_SESSION['user'])) {
                    $u = $_SESSION['user'];
                    $full_name = trim($u['TenKH'] ?? $u['HoTen'] ?? '');
                    $parts = explode(' ', $full_name);
                    $u_ten = array_pop($parts);
                    $u_ho = implode(' ', $parts);
                    
                    $u_email = $u['Email'] ?? '';
                    $u_sdt = $u['SoDienThoai'] ?? $u['SDT'] ?? '';
                    $u_diachi = $u['DiaChi'] ?? '';
                    $u_district = $u['QuanHuyen'] ?? ''; 
                    $u_city = $u['TinhThanh'] ?? '';    
                }
            ?>
            <div class="row">
                <div class="col-6"><input type="text" name="ho" class="form-control" placeholder="Họ" value="<?= htmlspecialchars($u_ho) ?>" required></div>
                <div class="col-6"><input type="text" name="ten" class="form-control" placeholder="Tên" value="<?= htmlspecialchars($u_ten) ?>" required></div>
            </div>
            <input type="email" name="email" class="form-control" placeholder="Email (Không bắt buộc)" value="<?= htmlspecialchars($u_email) ?>">
            <input type="text" name="phone" class="form-control" placeholder="Số điện thoại" value="<?= htmlspecialchars($u_sdt) ?>" required>
            <input type="text" name="address" class="form-control" placeholder="Địa chỉ nhà (Số nhà, tên đường...)" value="<?= htmlspecialchars($u_diachi) ?>" required>
            
            <div class="row">
                <div class="col-6"><input type="text" name="district" class="form-control" placeholder="Quận / Huyện" value="<?= htmlspecialchars($u_district) ?>" required></div>
                <div class="col-6"><input type="text" name="city" class="form-control" placeholder="Tỉnh / Thành phố" value="<?= htmlspecialchars($u_city) ?>" required></div>
            </div>
            <textarea name="note" class="form-control" rows="3" placeholder="Ghi chú thêm về đơn hàng..."></textarea>
        </div>

        <div class="order-summary">
            <h4 class="mb-3 fw-bold">Đơn hàng của bạn</h4>
            
            <div style="max-height: 350px; overflow-y: auto; padding-right: 5px;">
                <?php if(!empty($cart)): foreach($cart as $item): ?>
                <div class="cart-item">
                    <?php $img = !empty($item['img']) ? "public/uploads/".$item['img'] : "public/uploads/default.png"; ?>
                    <img src="<?= $img ?>" class="cart-img" onerror="this.src='public/uploads/default.png'">
                    <div style="flex-grow: 1;">
                        <div class="fw-bold" style="font-size: 0.95rem;"><?= htmlspecialchars($item['name']); ?></div>
                        <div class="d-flex align-items-center mt-2">
                            <button type="button" class="btn btn-sm btn-light border" onclick="changeQty('<?= $item['id'] ?>', -1)" style="width: 30px;">-</button>
                            <input type="number" id="qty-<?= $item['id'] ?>" class="form-control form-control-sm text-center mx-1" value="<?= $item['qty'] ?>" style="width: 55px; font-weight: bold; border: 1px solid #ddd;" readonly>
                            <button type="button" class="btn btn-sm btn-light border" onclick="changeQty('<?= $item['id'] ?>', 1)" style="width: 30px;">+</button>
                        </div>                    
                    </div>
                    <div class="fw-bold text-end">
                        <?= number_format($item['price'] * $item['qty'], 0, ',', '.'); ?>₫
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <p class="text-center text-muted">Giỏ hàng trống</p>
                <?php endif; ?>
            </div>

            <div class="d-flex justify-content-between mt-3 text-muted">
                <span>Tạm tính</span>
                <span><?= number_format($total ?? 0, 0, ',', '.'); ?> ₫</span>
            </div>
            <div class="d-flex justify-content-between text-muted">
                <span>Phí giao hàng</span>
                <span>30.000 ₫</span>
            </div>
            
            <div id="discountRow" class="justify-content-between text-success fw-bold mt-1" style="display: none;">
                <span>Voucher giảm giá:</span>
                <span id="discountAmount">-0 ₫</span>
            </div>

            <div class="d-flex justify-content-between border-top pt-3 mt-3 fw-bold fs-5 align-items-center mb-4">
                <span>Tổng cộng</span>
                <span id="displayTotal" class="text-danger fs-4"><?= number_format(($total ?? 0) + 30000, 0, ',', '.') ?> ₫</span>

                <input type="hidden" name="real_total" id="realTotalInput" value="<?= ($total ?? 0) + 30000 ?>">
                <input type="hidden" name="coupon_code" id="couponCodeInput" value=""> 
                <input type="hidden" name="discount_amount" id="discountAmountInput" value="0"> 
                <input type="hidden" id="originalTotal" value="<?= $total ?? 0 ?>">
            </div>

            <div class="shopee-voucher-trigger mb-4" onclick="document.getElementById('voucherModal').style.display='block'">
                <div class="shopee-voucher-left">
                    <i class="fas fa-ticket-alt" style="color: #d0021b; font-size: 20px; margin-right: 10px;"></i>
                    <span style="color: #333;">ALC Voucher</span>
                </div>
                <div class="shopee-voucher-right">
                    <span id="applied-voucher-text" style="color: #888; font-size: 14px; margin-right: 8px;">Chọn hoặc nhập mã</span>
                    <i class="fas fa-chevron-right" style="color: #ccc; font-size: 12px;"></i>
                </div>
            </div>

            <h5 class="mb-3 fw-bold">Phương thức thanh toán</h5>
            <div class="d-flex gap-2">
                <div style="flex:1;">
                    <input type="radio" name="payment_method" id="momo" value="momo" hidden>
                    <label for="momo" class="payment-label">
                        <span class="fw-bold" style="color: #a50064;">MoMo</span>
                    </label>
                </div>
                <div style="flex:1;">
                    <input type="radio" name="payment_method" id="cod" value="cod" hidden checked>
                    <label for="cod" class="payment-label">
                        <span class="fw-bold">Tiền mặt (COD)</span>
                    </label>
                </div>
            </div>

<button type="submit" name="order_now" class="btn-checkout">ĐẶT HÀNG NGAY</button>
        </div>
    </div>
    </form>

    <div id="voucherModal" class="modal-voucher">
        <div class="modal-voucher-content">
            <div class="modal-voucher-header">
                <h5>Chọn ALC Voucher</h5>
                <span class="close-voucher" onclick="document.getElementById('voucherModal').style.display='none'">&times;</span>
            </div>
            
            <div class="modal-voucher-body">
                <div class="input-group mb-3">
                    <input type="text" id="manualCouponInput" class="form-control" placeholder="Nhập mã voucher" style="margin-bottom:0;">
                    <button class="btn btn-dark" type="button" onclick="applyManualCode()">Áp dụng</button>
                </div>
                
                <p class="text-muted" style="font-size: 14px; margin-bottom: 10px;">Mã giảm giá có sẵn</p>

                <?php if (!empty($vouchers)): ?>
                    <?php foreach ($vouchers as $v): ?>
                        <label class="voucher-item" for="voucher_<?= $v['Code'] ?>" style="cursor:pointer; display:flex; width:100%;">
                            <div class="voucher-icon">
                                <i class="fas fa-shipping-fast" <?php if($v['LoaiKM']=='phantram') echo 'class="fas fa-percent"'; ?>></i>
                                <span>ALC Shop</span>
                            </div>
                            <div class="voucher-info">
                                <p class="voucher-title">Giảm <?= ($v['LoaiKM'] == 'phantram') ? $v['GiamGia'].'%' : number_format($v['GiamGia'], 0, ',', '.').'k' ?></p>
                                <p class="voucher-date">Đơn tối thiểu 0đ</p>
                                <p class="voucher-date">HSD: <?= date('d/m/Y', strtotime($v['NgayKetThuc'])) ?></p>
                            </div>
                            <div class="voucher-radio">
                                <input type="radio" name="selected_voucher" id="voucher_<?= $v['Code'] ?>" value="<?= htmlspecialchars($v['Code']) ?>">
                            </div>
                        </label>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted mt-4">
                        <i class="fas fa-box-open fs-1 mb-2"></i>
                        <p>Chưa có mã giảm giá nào phù hợp.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="modal-voucher-footer">
                <button type="button" class="btn-apply-voucher" onclick="confirmVoucherSelection()">ĐỒNG Ý</button>
            </div>
        </div>
    </div>

    <script>
        // Lấy mã từ list radio button trong Popup
        function confirmVoucherSelection() {
            const selectedRadio = document.querySelector('input[name="selected_voucher"]:checked');
            if(!selectedRadio) {
                alert("Vui lòng chọn một mã giảm giá!");
                return;
            }
            const code = selectedRadio.value;
            document.getElementById('voucherModal').style.display = 'none';
            processCouponCode(code);
        }

        // Nhập mã tay trực tiếp trong popup
        function applyManualCode() {
            const code = document.getElementById('manualCouponInput').value.trim();
            if(!code) { alert("Vui lòng nhập mã giảm giá!"); return; }
            document.getElementById('voucherModal').style.display = 'none';
            processCouponCode(code);
        }

        // Logic cũ của bạn (Gọi API check_code)
        function processCouponCode(code) {
            const formData = new FormData(); 
            formData.append('coupon', code);

            fetch('index.php?action=check_code', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(res => {
                const total = parseInt(document.getElementById('originalTotal').value);
                const discountRow = document.getElementById('discountRow');
                
                if(res.status) {
                    let discountVal = 0;
                    let displayText = '';

                    if(res.data.LoaiKM === 'phantram') {
                        let percent = parseInt(res.data.GiamGia);
                        discountVal = (total * percent) / 100;
                        displayText = '-' + discountVal.toLocaleString('vi-VN') + ' ₫ (' + percent + '%)';
                    } else {
                        discountVal = parseInt(res.data.GiamGia);
                        displayText = '-' + discountVal.toLocaleString('vi-VN') + ' ₫';
                    }

                    const newTotal = total + 30000 - discountVal;
                    
                    discountRow.style.display = 'flex';
                    document.getElementById('discountAmount').innerText = displayText;
                    document.getElementById('displayTotal').innerText = (newTotal < 0 ? 0 : newTotal).toLocaleString('vi-VN') + ' ₫';
                    
                    // Cập nhật thẻ hiển thị ngoài UI
                    document.getElementById('applied-voucher-text').innerText = "Đã chọn: " + code;
                    document.getElementById('applied-voucher-text').style.color = "#d0021b";

                    // Cập nhật input hidden
                    document.getElementById('realTotalInput').value = newTotal < 0 ? 0 : newTotal;
                    document.getElementById('couponCodeInput').value = code; 
                    document.getElementById('discountAmountInput').value = discountVal; 
                    
                } else { 
                    alert(res.message); 
                    discountRow.style.display = 'none';
                    const defaultTotal = total + 30000;
                    document.getElementById('displayTotal').innerText = defaultTotal.toLocaleString('vi-VN') + ' ₫';
                    document.getElementById('realTotalInput').value = defaultTotal;
                    document.getElementById('couponCodeInput').value = "";
                    document.getElementById('discountAmountInput').value = 0;
                    
                    document.getElementById('applied-voucher-text').innerText = "Chọn hoặc nhập mã";
                    document.getElementById('applied-voucher-text').style.color = "#888";
                }
            })
            .catch(err => { console.error(err); alert("Lỗi kết nối máy chủ."); });
        }

        function changeQty(productId, delta) {
            const qtyInput = document.getElementById('qty-' + productId);
            let newQty = parseInt(qtyInput.value) + delta;

            if (newQty < 1) return; 

            const formData = new FormData();
            formData.append('id', productId);
            formData.append('qty', newQty);

            fetch('index.php?action=update_checkout_qty', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    window.location.reload(); 
                } else {
                    alert('Không thể cập nhật số lượng!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Đóng popup khi bấm ra vùng xám bên ngoài
        window.onclick = function(event) {
            let modal = document.getElementById('voucherModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>