<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chính sách bảo hành - ALC Badminton</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --alc-blue-dark: #001a33;
            --alc-blue: #003366;
            --alc-red: #d0021b;
            --alc-accent: #00d2ff;
            --bg-main: #f8fafc;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-main);
            color: #1e293b;
        }

        /* --- Header Section --- */
        .warranty-header {
            background: linear-gradient(135deg, var(--alc-blue-dark) 0%, var(--alc-blue) 100%);
            padding: 80px 0 120px;
            border-radius: 0 0 60px 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .warranty-header::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            opacity: 0.1;
        }

        .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.5); }
        .breadcrumb-item a { color: rgba(255,255,255,0.8); text-decoration: none; }

        /* --- Main Content Cards --- */
        .main-content { margin-top: -60px; position: relative; z-index: 10; }
        
        .warranty-main-card {
            background: white;
            border-radius: 35px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.06);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }

        .section-title {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Timeline Flow */
        .timeline-step {
            position: relative;
            padding-left: 45px;
            margin-bottom: 30px;
        }
        .timeline-step::before {
            content: "";
            position: absolute;
            left: 17px;
            top: 35px;
            bottom: -20px;
            width: 2px;
            background: rgba(255, 255, 255, 0.1);
        }
        .timeline-step:last-child::before { display: none; }
        .step-number {
            position: absolute;
            left: 0;
            width: 35px;
            height: 35px;
            background: var(--alc-red);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            box-shadow: 0 0 15px rgba(208, 2, 27, 0.3);
        }

        /* Interactive Items */
        .condition-item {
            background: #f8fafc;
            border-radius: 20px;
            padding: 25px;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid transparent;
        }
        .condition-item:hover {
            background: white;
            border-color: var(--alc-blue);
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.05);
        }

        .denial-box {
            background: #fff5f5;
            border-left: 6px solid var(--alc-red);
            border-radius: 0 20px 20px 0;
        }

        /* Form Styling */
        .form-control {
            padding: 12px 18px;
            border: 1px solid #e2e8f0;
            background-color: #fbfcfd;
        }
        .form-control:focus {
            border-color: var(--alc-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 51, 102, 0.08);
            background-color: white;
        }
        .border-dashed {
            border: 2px dashed #cbd5e1 !important;
            transition: all 0.3s ease;
        }
        .border-dashed:hover {
            border-color: var(--alc-blue) !important;
            background: #f1f5f9 !important;
        }

        .btn-send {
            background: var(--alc-blue);
            color: white;
            padding: 15px 40px;
            border-radius: 100px;
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-send:hover {
            background: var(--alc-red);
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(208, 2, 27, 0.2);
            color: white;
        }
    </style>
</head>
<body>

<header class="warranty-header text-center">
    <div class="container position-relative" style="z-index: 2;">
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Chính sách bảo hành</li>
            </ol>
        </nav>
        <h1 class="display-4 fw-800 mb-3">CHÍNH SÁCH <span style="color: var(--alc-accent);">BẢO HÀNH VÀNG</span></h1>
        <p class="opacity-75 lead mx-auto" style="max-width: 700px;">
            Minh bạch - Tận tâm - Chuyên nghiệp. ALC Badminton cam kết xử lý mọi vấn đề phát sinh nhanh nhất cho khách hàng.
        </p>
    </div>
</header>

<main class="container main-content pb-5">
    <div class="warranty-main-card p-4 p-md-5">
        <div class="row g-5">
            <div class="col-lg-8">
                
                <section class="mb-5">
                    <h4 class="section-title text-primary"><i class="bi bi-clock-history"></i> 1. Thời gian bảo hành</h4>
                    <div class="table-responsive rounded-4 border overflow-hidden">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center text-uppercase small">
                                    <th class="py-3 ps-4 text-start">Sản phẩm</th>
                                    <th class="py-3">Thời hạn</th>
                                    <th class="py-3 pe-4 text-start">Phạm vi bảo hành</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4"><strong>Vợt cầu lông</strong></td>
                                    <td class="text-center"><span class="badge rounded-pill bg-primary-subtle text-primary px-3">3 - 6 Tháng</span></td>
                                    <td class="small">Lỗi khung (sụp gen, nứt tự nhiên). Theo quy định từng hãng.</td>
                                </tr>
                                <tr>
                                    <td class="ps-4"><strong>Giày cầu lông</strong></td>
                                    <td class="text-center"><span class="badge rounded-pill bg-success-subtle text-success px-3">1 - 3 Tháng</span></td>
                                    <td class="small">Lỗi keo đế, nổ da, đường chỉ khâu.</td>
                                </tr>
                                <tr>
                                    <td class="ps-4"><strong>Túi & Balo</strong></td>
                                    <td class="text-center"><span class="badge rounded-pill bg-info-subtle text-info px-3">1 Tháng</span></td>
                                    <td class="small">Lỗi khóa kéo, dây đeo, lỗi gia công đường chỉ.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="mb-5">
                    <h4 class="section-title text-success"><i class="bi bi-shield-check"></i> 2. Điều kiện bảo hành</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="condition-item">
                                <h6 class="fw-bold"><i class="bi bi-check-circle-fill text-success me-2"></i>Sản phẩm chính hãng</h6>
                                <p class="small text-muted mb-0">Sản phẩm được mua trực tiếp tại ALC Badminton, còn nguyên tem bảo hành của shop và nhà phân phối.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="condition-item">
                                <h6 class="fw-bold"><i class="bi bi-check-circle-fill text-success me-2"></i>Lỗi từ nhà sản xuất</h6>
                                <p class="small text-muted mb-0">Áp dụng cho các trường hợp vợt tự nứt ngầm, sụp gen khi đang căng đúng số cân quy định.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mb-5">
                    <h4 class="section-title text-danger"><i class="bi bi-exclamation-octagon"></i> 3. Từ chối bảo hành</h4>
                    <div class="denial-box p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2">❌ Vợt bị va chạm mạnh (đấu kiếm), trầy xước sâu.</li>
                                    <li class="mb-2">❌ Căng quá số ký (lbs) quy định ghi trên cán.</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2">❌ Để vợt trong cốp xe ô tô nóng hoặc phơi nắng.</li>
                                    <li>❌ Đã qua sửa chữa hoặc hàn carbon tại nơi khác.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="warranty-form">
                    <h4 class="section-title text-primary"><i class="bi bi-pencil-square"></i> 4. Đăng ký bảo hành Online</h4>
                    <div class="bg-light rounded-4 p-4 p-md-5 border">
                        <form action="process_warranty.php" method="POST" enctype="multipart/form-data">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Họ tên khách hàng *</label>
                                    <input type="text" class="form-control rounded-3" placeholder="Nhập họ tên" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Số điện thoại *</label>
                                    <input type="tel" class="form-control rounded-3" placeholder="Nhập SĐT liên hệ" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Sản phẩm *</label>
                                    <input type="text" class="form-control rounded-3" placeholder="Ví dụ: Vợt Yonex Astrox 77 Pro" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Ngày mua hàng</label>
                                    <input type="date" class="form-control rounded-3">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Mô tả lỗi gặp phải *</label>
                                    <textarea class="form-control rounded-3" rows="3" placeholder="Mô tả chi tiết tình trạng lỗi của sản phẩm..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small">Đính kèm ảnh lỗi (Nếu có)</label>
                                    <div class="border-dashed rounded-4 p-4 text-center">
                                        <input type="file" id="upload" class="d-none">
                                        <label for="upload" style="cursor: pointer;">
                                            <i class="bi bi-image fs-1 text-muted d-block mb-2"></i>
                                            <span class="text-primary fw-bold">Bấm để chọn ảnh</span> hoặc kéo thả vào đây
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 text-center pt-3">
                                    <button type="submit" class="btn btn-send">
                                        GỬI YÊU CẦU NGAY <i class="bi bi-send-fill ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
            </div>

            <div class="col-lg-4">
                <div class="sticky-top" style="top: 30px;">
                    <div class="card border-0 bg-dark text-white p-4 rounded-4 shadow-lg mb-4">
                        <h5 class="fw-bold mb-4 text-warning"><i class="bi bi-arrow-repeat me-2"></i>QUY TRÌNH XỬ LÝ</h5>
                        
                        <div class="timeline-step">
                            <span class="step-number">1</span>
                            <h6 class="fw-bold mb-1">Tiếp nhận yêu cầu</h6>
                            <p class="small opacity-75 mb-0">Nhận thông tin qua Form Online hoặc trực tiếp tại cửa hàng.</p>
                        </div>

                        <div class="timeline-step">
                            <span class="step-number">2</span>
                            <h6 class="fw-bold mb-1">Kiểm tra & Gửi hãng</h6>
                            <p class="small opacity-75 mb-0">ALC xác định lỗi sơ bộ và gửi sản phẩm về nhà phân phối chính hãng.</p>
                        </div>

                        <div class="timeline-step">
                            <span class="step-number">3</span>
                            <h6 class="fw-bold mb-1">Kết quả từ hãng</h6>
                            <p class="small opacity-75 mb-0">Thời gian xử lý trung bình từ 10 - 20 ngày (theo lịch của hãng).</p>
                        </div>

                        <div class="timeline-step">
                            <span class="step-number">4</span>
                            <h6 class="fw-bold mb-1">Bàn giao</h6>
                            <p class="small opacity-75 mb-0">Trả sản phẩm mới hoặc báo kết luận từ hãng cho khách hàng.</p>
                        </div>

                        <hr class="my-4 opacity-25">
                        
                        <div class="text-center">
                            <p class="small text-secondary mb-3">Bạn cần hỗ trợ trực tiếp?</p>
                            <a href="tel:0364057888" class="btn btn-warning w-100 fw-bold py-3 rounded-pill">
                                <i class="bi bi-telephone-outbound-fill me-2"></i> 0364057888
                            </a>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-4 border shadow-sm">
                        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Lưu ý quan trọng</h6>
                        <ul class="list-unstyled small text-muted mb-0">
                            <li class="mb-3">📌 Vui lòng không tự ý cắt lưới khi vợt bị nứt (giữ nguyên hiện trạng để hãng kiểm tra).</li>
                            <li>📌 Phí vận chuyển chiều đi do khách hàng thanh toán, ALC hỗ trợ chiều gửi lại.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>