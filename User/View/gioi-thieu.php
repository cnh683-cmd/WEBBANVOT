<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu về ALC Badminton - Uy tín tạo niềm tin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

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
        .about-header {
            background: linear-gradient(rgba(0, 26, 51, 0.85), rgba(0, 26, 51, 0.85)), 
                        url('public/uploads/banner-badminton.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Hiệu ứng Parallax */
            color: white;
            padding: 100px 0 150px;
            text-align: center;
            border-radius: 0 0 50px 50px;
            position: relative;
        }

        .about-header::after {
            content: "";
            position: absolute;
            bottom: 0; left: 0; right: 0; height: 100px;
            background: linear-gradient(to top, var(--bg-main), transparent);
        }

        /* --- Content Layout --- */
        .about-content { margin-top: -80px; position: relative; z-index: 10; }

        .section-title {
            border-left: 6px solid var(--alc-red);
            padding-left: 20px;
            margin-bottom: 30px;
            color: var(--alc-blue-dark);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .content-text {
            line-height: 1.8;
            font-size: 1.05rem;
            color: #475569;
            text-align: justify;
        }

        /* --- Stats Card (Số liệu) --- */
        .stat-box {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-bottom: 4px solid var(--alc-blue);
            transition: 0.3s;
        }
        .stat-box:hover { transform: translateY(-5px); border-bottom-color: var(--alc-red); }
        .stat-number { font-size: 2rem; font-weight: 800; color: var(--alc-blue-dark); display: block; }

        /* --- Highlight Cards (Bento Style) --- */
        .highlight-card {
            border: none;
            border-radius: 30px;
            background: white;
            padding: 40px 30px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            height: 100%;
            border: 1px solid #f1f5f9;
        }

        .highlight-card:hover {
            transform: translateY(-12px);
            background: #fff;
            box-shadow: 0 20px 40px rgba(0, 51, 102, 0.08);
            border-color: var(--alc-accent);
        }

        .icon-circle {
            width: 70px;
            height: 70px;
            background: #fff5f5;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            color: var(--alc-red);
            font-size: 2rem;
            transition: 0.3s;
        }
        .highlight-card:hover .icon-circle {
            background: var(--alc-red);
            color: white;
            transform: rotate(360deg);
        }

        /* --- Image Styling --- */
        .about-img-wrapper {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .about-img-wrapper img { transition: 0.5s; }
        .about-img-wrapper:hover img { transform: scale(1.05); }

        /* --- CTA Section --- */
        .cta-box {
            background: linear-gradient(135deg, var(--alc-blue-dark) 0%, #000 100%);
            padding: 60px;
            border-radius: 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .cta-box::before {
            content: "";
            position: absolute;
            top: -50%; right: -20%; width: 300px; height: 300px;
            background: rgba(208, 2, 27, 0.2);
            filter: blur(80px);
            border-radius: 50%;
        }
    </style>
</head>
<body>

    <div class="about-header">
        <div class="container">
            <span class="badge rounded-pill bg-danger px-3 py-2 mb-3 text-uppercase fw-bold" style="letter-spacing: 2px;">Since 2018</span>
            <h1 class="display-3 fw-bold">GIỚI THIỆU VỀ ALC BADMINTON</h1>
            <p class="lead opacity-75">Hành trình mang đam mê cầu lông đến mọi tay vợt Việt Nam</p>
        </div>
    </div>

    <div class="container about-content pb-5">
        
        <div class="row align-items-center g-5 mb-5 pb-5">
            <div class="col-lg-6">
                <h2 class="section-title">Câu Chuyện Thương Hiệu</h2>
                <div class="content-text">
                    <p>Xuất phát từ niềm đam mê mãnh liệt với bộ môn "cầu trắng", <strong>ALC Badminton</strong> không chỉ đơn thuần là một cửa hàng kinh doanh thiết bị thể thao. Chúng tôi ra đời với sứ mệnh trở thành người bạn đồng hành tin cậy của mọi tay vợt.</p>
                    <p>Tại Hà Nội, chúng tôi đã khẳng định được vị thế là một trong những hệ thống cung cấp vợt cầu lông, giày và phụ kiện chính hãng hàng đầu từ các thương hiệu <strong>Yonex, Victor, Lining, Mizuno...</strong></p>
                </div>
                <div class="row g-3 mt-4">
                    <div class="col-6 col-md-4">
                        <div class="stat-box">
                            <span class="stat-number">6+</span>
                            <small class="fw-bold text-muted">Năm kinh nghiệm</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="stat-box">
                            <span class="stat-number">10k+</span>
                            <small class="fw-bold text-muted">Khách hàng</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-img-wrapper">
                    <img src="public/uploads/image copy 4.png" class="img-fluid" alt="Showroom ALC Badminton">
                </div>
            </div>
        </div>

        <h2 class="section-title text-center mb-5">Tại sao nên chọn ALC Badminton?</h2>
        <div class="row g-4 mb-5 pb-5">
            <div class="col-md-4">
                <div class="highlight-card">
                    <div class="icon-circle"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold">Cam Kết Chính Hãng</h5>
                    <p class="small text-muted mb-0">100% sản phẩm có tem mác rõ ràng. Phát hiện hàng giả, chúng tôi cam kết đền gấp 10 lần giá trị đơn hàng.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="highlight-card">
                    <div class="icon-circle"><i class="bi bi-person-gear"></i></div>
                    <h5 class="fw-bold">Tư Vấn Chuyên Sâu</h5>
                    <p class="small text-muted mb-0">Đội ngũ kỹ thuật am hiểu sâu về thông số (4U, 3U, G5...), hỗ trợ bạn chọn cây vợt "sinh ra để cho bạn".</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="highlight-card">
                    <div class="icon-circle"><i class="bi bi-tools"></i></div>
                    <h5 class="fw-bold">Dịch Vụ Đẳng Cấp</h5>
                    <p class="small text-muted mb-0">Hệ thống máy đan điện tử chuẩn quốc tế cùng chính sách bảo hành "Vàng" bảo vệ quyền lợi khách hàng tối đa.</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-5 shadow-sm mb-5 border">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <h2 class="section-title">Tầm Nhìn và Sứ Mệnh</h2>
                    <div class="content-text">
                        <p><strong>Tầm nhìn:</strong> Trở thành hệ thống cửa hàng cầu lông số 1 tại Việt Nam, mang những công nghệ mới nhất như <em>NANOFLARE, ASTROX hay Power Cushion</em> đến gần hơn với người chơi phong trào.</p>
                        <p><strong>Sứ mệnh:</strong> Thúc đẩy phong trào thể thao, giúp mọi người nâng cao sức khỏe thông qua bộ môn cầu lông bằng những trang thiết bị chất lượng với giá thành hợp lý nhất.</p>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="p-4 bg-light rounded-4">
                        <i class="bi bi-quote fs-1 text-danger opacity-25"></i>
                        <p class="fst-italic text-muted">"Một cây vợt tốt không chỉ là công cụ, nó là niềm tự hào và khát khao chiến thắng của bạn trên sân đấu."</p>
                        <h6 class="fw-bold mb-0">- Đội ngũ ALC -</h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="cta-box text-center shadow-lg">
            <h3 class="display-6 fw-bold mb-4">Bạn đã sẵn sàng nâng tầm trận đấu?</h3>
            <p class="lead mb-5 opacity-75">Hãy để ALC Badminton giúp bạn chọn người bạn đồng hành lý tưởng nhất trên sân đấu.</p>
            <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                <a href="index.php?action=home" class="btn btn-danger btn-lg rounded-pill px-5 fw-bold shadow">MUA SẮM NGAY</a>
                <a href="tel:0364057888" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold">NHẬN TƯ VẤN: 0364057888</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>