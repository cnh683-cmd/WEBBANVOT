<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALC Badminton Academy - Cẩm nang chọn vợt</title>
    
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
            --glass: rgba(255, 255, 255, 0.85);
            --transition-soft: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-main);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Background Decor */
        .bg-blur {
            position: fixed;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 51, 102, 0.05) 0%, rgba(208, 2, 27, 0.02) 100%);
            filter: blur(100px);
            z-index: -1;
        }

        /* --- Hero Section --- */
        .hero-guide {
            position: relative;
            background: var(--alc-blue-dark);
            padding: 100px 0 160px;
            border-radius: 0 0 80px 80px;
            clip-path: ellipse(150% 100% at 50% 0%);
            color: white;
        }

        .hero-guide::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            opacity: 0.15;
        }

        .title-badge {
            background: rgba(255,255,255,0.1);
            padding: 10px 25px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 25px;
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* --- Bento Guide Cards --- */
        .guide-container { margin-top: -100px; position: relative; z-index: 10; }

        .guide-card {
            border: none;
            border-radius: 35px;
            background: var(--glass);
            backdrop-filter: blur(25px);
            padding: 40px 30px;
            transition: var(--transition-soft);
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
            border: 1px solid rgba(255,255,255,0.8);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .guide-card:hover {
            transform: translateY(-12px);
            background: #fff;
            box-shadow: 0 40px 80px rgba(0,51,102,0.12);
        }

        .icon-box {
            width: 75px;
            height: 75px;
            background: #f1f5f9;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 25px;
            transition: var(--transition-soft);
        }

        .guide-card:hover .icon-box {
            background: var(--alc-blue);
            color: #fff !important;
            transform: scale(1.1) rotate(-5deg);
        }

        .step-label {
            font-size: 0.7rem;
            font-weight: 800;
            color: var(--alc-red);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        /* Stats & Info Lists */
        .stat-pill {
            background: #f8fafc;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #edf2f7;
        }

        .stat-progress-container {
            height: 6px;
            background: #e2e8f0;
            border-radius: 10px;
            margin-top: 10px;
        }

        .stat-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--alc-blue), var(--alc-accent));
            border-radius: 10px;
            width: 0;
            transition: width 1.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: left;
        }

        .info-list li {
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 10px;
            display: flex;
            gap: 10px;
            line-height: 1.5;
        }

        .info-list li i { color: var(--alc-blue); font-size: 1rem; }

        /* --- Deep Knowledge Section --- */
        .bento-advice {
            background: #fff;
            border-radius: 45px;
            padding: 60px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
        }

        .advice-box {
            padding: 30px;
            border-radius: 28px;
            background: #f8fafc;
            border: 1px solid transparent;
            transition: var(--transition-soft);
            height: 100%;
        }

        .advice-box:hover {
            border-color: var(--alc-blue);
            background: #fff;
            box-shadow: 0 20px 40px rgba(0,51,102,0.05);
        }

        .tension-table {
            background: var(--alc-blue-dark);
            color: white;
            border-radius: 35px;
            padding: 45px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .tension-row {
            display: flex;
            justify-content: space-between;
            padding: 18px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .tech-tag {
            display: inline-block;
            padding: 4px 12px;
            background: rgba(0, 210, 255, 0.1);
            color: var(--alc-accent);
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        /* --- Buttons --- */
        .btn-premium {
            background: var(--alc-blue);
            color: white;
            padding: 22px 55px;
            border-radius: 100px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            border: none;
            transition: var(--transition-soft);
            box-shadow: 0 20px 40px rgba(0,51,102,0.2);
            display: inline-flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .btn-premium:hover {
            background: var(--alc-red);
            color: white;
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 25px 50px rgba(208,2,27,0.3);
        }
    </style>
</head>
<body>

<div class="bg-blur" style="top: 5%; left: -10%;"></div>
<div class="bg-blur" style="bottom: 5%; right: -10%; background: radial-gradient(circle, rgba(208,2,27,0.04) 0%, transparent 100%);"></div>

<div class="hero-guide text-center">
    <div class="container">
        <span class="title-badge">ALC Badminton Encyclopedia</span>
        <h1 class="display-3 fw-800 mb-4">CHỌN VỢT NHƯ <span style="color: var(--alc-accent);">CHUYÊN GIA</span></h1>
        <p class="lead opacity-75 mx-auto mb-0" style="max-width: 850px; font-weight: 300; line-height: 1.8;">
            Đừng chỉ chọn một cây vợt đẹp. Hãy thấu hiểu từng thông số kỹ thuật từ trọng lượng, điểm cân bằng đến cấu trúc vật liệu Carbon Nano để tối ưu hóa 100% sức mạnh của bạn trên sân đấu.
        </p>
    </div>
</div>

<div class="container guide-container pb-5">
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="guide-card">
                <span class="step-label">Thông số 01</span>
                <div class="icon-box text-danger"><i class="bi bi-speedometer2"></i></div>
                <h5 class="fw-bold mb-3 text-center">Trọng lượng (U)</h5>
                <div class="stat-pill">
                    <div class="d-flex justify-content-between small fw-700"><span>4U (80-84g)</span><span class="text-success">Tiêu chuẩn</span></div>
                    <div class="stat-progress-container"><div class="stat-progress-fill" data-width="95%"></div></div>
                    <p class="small text-muted mt-2 mb-0">Dòng vợt linh hoạt, phù hợp cho 90% người chơi phong trào tại VN.</p>
                </div>
                <div class="stat-pill mb-0">
                    <div class="d-flex justify-content-between small fw-700"><span>3U (85-89g)</span><span class="text-warning">Tấn công</span></div>
                    <div class="stat-progress-container"><div class="stat-progress-fill" data-width="60%" style="opacity:0.7"></div></div>
                    <p class="small text-muted mt-2 mb-0">Cần lực cổ tay tốt để phát huy uy lực. Thường dành cho nam giới.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="guide-card">
                <span class="step-label">Thông số 02</span>
                <div class="icon-box text-primary"><i class="bi bi-bullseye"></i></div>
                <h5 class="fw-bold mb-3 text-center">Điểm cân bằng</h5>
                <div class="d-grid gap-2">
                    <div class="p-3 bg-light rounded-4 border-start border-4 border-danger">
                        <span class="d-block fw-bold small">Nặng đầu (>295mm)</span>
                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Trợ lực cho cú Smash, cầu đi đầm và cắm sân.</p>
                    </div>
                    <div class="p-3 bg-light rounded-4 border-start border-4 border-success">
                        <span class="d-block fw-bold small">Cân bằng (285-295mm)</span>
                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Công thủ toàn diện, điều cầu cực kỳ chính xác.</p>
                    </div>
                    <div class="p-3 bg-light rounded-4 border-start border-4 border-primary">
                        <span class="d-block fw-bold small">Nhẹ đầu (<285mm)</span>
                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Phản tạt nhanh, thủ cầu linh hoạt ở vùng lưới.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="guide-card">
                <span class="step-label">Thông số 03</span>
                <div class="icon-box text-warning"><i class="bi bi-activity"></i></div>
                <h5 class="fw-bold mb-3 text-center">Độ cứng thân</h5>
                <div class="advice-box p-3" style="background: #fffcf0; border: 1px solid #ffecb3;">
                    <div class="mb-3">
                        <span class="tech-tag" style="background: #fff;">Thân dẻo (Flexible)</span>
                        <p class="small text-muted mb-0">Giúp phông cầu sâu dễ dàng, ít tốn sức. Phù hợp người mới hoặc phái nữ.</p>
                    </div>
                    <hr class="opacity-10">
                    <div>
                        <span class="tech-tag" style="background: #fff;">Thân cứng (Stiff)</span>
                        <p class="small text-muted mb-0">Truyền tải lực tay tức thì. Cầu đi rất nhanh và chuẩn nhưng yêu cầu kỹ thuật cao.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="guide-card">
                <span class="step-label">Thông số 04</span>
                <div class="icon-box text-success"><i class="bi bi-rulers"></i></div>
                <h5 class="fw-bold mb-3 text-center">Chu vi cán (G)</h5>
                <div class="bg-white shadow-sm p-4 rounded-circle mx-auto d-flex flex-column align-items-center justify-content-center" style="width: 100px; height: 100px; border: 4px solid #f1f5f9;">
                    <span class="h2 fw-800 mb-0">G5</span>
                </div>
                <ul class="info-list mt-4">
                    <li><i class="bi bi-check2-circle"></i> <span><strong>G5 (81mm):</strong> Chuẩn cho tay người Việt.</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span><strong>G4 (84mm):</strong> Cán to cho người tay lớn.</span></li>
                    <li><i class="bi bi-info-circle"></i> <span>Lưu ý: Quấn thêm lớp cốt hoặc băng quấn cán sẽ làm tăng kích thước G.</span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bento-advice shadow-lg">
        <div class="row g-5">
            <div class="col-lg-7">
                <h3 class="fw-800 mb-4 text-dark"><i class="bi bi-cpu-fill text-primary me-2"></i> Công nghệ & Vật liệu Carbon</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="advice-box border">
                            <h6 class="fw-bold mb-2"><i class="bi bi-bounding-box-circles me-2 text-primary"></i>Khung Isometric</h6>
                            <p class="small text-muted mb-0">Mở rộng diện tích tiếp xúc cầu tối ưu (Sweet Spot). Giúp đường cầu ổn định ngay cả khi bạn đánh lệch tâm vợt.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="advice-box border">
                            <h6 class="fw-bold mb-2"><i class="bi bi-gem me-2 text-primary"></i>Nano Carbon</h6>
                            <p class="small text-muted mb-0">Liên kết các sợi Carbon ở cấp độ phân tử, giúp khung vợt cứng hơn 30% và giảm tối đa độ rung sau va chạm.</p>
                        </div>
                    </div>
                </div>

                <h3 class="fw-800 mt-5 mb-4 text-dark"><i class="bi bi-soundwave text-danger me-2"></i> Chọn dây cước (Strings)</h3>
                <div class="p-4 rounded-4 border bg-light">
                    <div class="row text-center g-3">
                        <div class="col-4">
                            <span class="d-block fw-bold h6 mb-1">Dây mỏng</span>
                            <code class="text-primary small">0.61 - 0.65mm</code>
                            <p class="x-small text-muted mt-1 mb-0">Nảy cực tốt, tiếng nổ đanh. Dễ đứt.</p>
                        </div>
                        <div class="col-4 border-start border-end">
                            <span class="d-block fw-bold h6 mb-1">Dây vừa</span>
                            <code class="text-success small">0.66 - 0.68mm</code>
                            <p class="x-small text-muted mt-1 mb-0">Cân bằng độ nảy và độ bền. Phổ biến nhất.</p>
                        </div>
                        <div class="col-4">
                            <span class="d-block fw-bold h6 mb-1">Dây dày</span>
                            <code class="text-danger small">0.69 - 0.70mm</code>
                            <p class="x-small text-muted mt-1 mb-0">Siêu bền, kiểm soát cầu tốt. Hơi cứng.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="tension-table shadow-lg">
                    <h5 class="fw-bold mb-4"><i class="bi bi-graph-up-arrow me-2"></i>Sức căng đề xuất (Kg/Lbs)</h5>
                    <div class="tension-row">
                        <div class="d-flex flex-column">
                            <span class="fw-bold">Nhập môn</span>
                            <small class="opacity-50">Lực tay còn yếu</small>
                        </div>
                        <span class="h5 fw-800 mb-0">9.0 - 10kg</span>
                    </div>
                    <div class="tension-row">
                        <div class="d-flex flex-column">
                            <span class="fw-bold">Phong trào</span>
                            <small class="opacity-50">Đã chơi trên 6 tháng</small>
                        </div>
                        <span class="h5 fw-800 mb-0">10.5 - 11.5kg</span>
                    </div>
                    <div class="tension-row">
                        <div class="d-flex flex-column">
                            <span class="fw-bold">Bán chuyên</span>
                            <small class="opacity-50">Kỹ thuật & tay khỏe</small>
                        </div>
                        <span class="h5 fw-800 mb-0">12kg - 13kg</span>
                    </div>
                    <div class="tension-row border-0">
                        <div class="d-flex flex-column">
                            <span class="fw-bold text-warning">Chuyên nghiệp</span>
                            <small class="opacity-50">Vận động viên thi đấu</small>
                        </div>
                        <span class="h5 fw-800 mb-0 text-warning">13.5kg+</span>
                    </div>
                    
                    <div class="mt-4 p-3 rounded-4" style="background: rgba(255,255,255,0.05); border: 1px dashed rgba(255,255,255,0.2);">
                        <p class="small mb-0 opacity-75 italic">
                            <i class="bi bi-lightbulb-fill text-warning me-1"></i>
                            <strong>Mẹo:</strong> Đừng căng quá số Kg khuyến nghị của nhà sản xuất ghi trên khung vợt để tránh nguy cơ sập khung khi va chạm cầu lệch tâm.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 pt-4">
        <a href="index.php?action=home" class="btn-premium">
            TÌM VŨ KHÍ CỦA BẠN NGAY <i class="bi bi-arrow-right-circle-fill"></i>
        </a>
        <p class="mt-4 text-muted small">Hỗ trợ tư vấn trực tiếp 24/7 tại ALC Badminton Store</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Animation khởi chạy cho các thanh Progress
        setTimeout(() => {
            const fills = document.querySelectorAll('.stat-progress-fill');
            fills.forEach(fill => {
                const targetWidth = fill.getAttribute('data-width');
                fill.style.width = targetWidth;
            });
        }, 400);

        // Hiệu ứng Hover 3D nhẹ cho các Card
        const cards = document.querySelectorAll('.guide-card');
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const xc = rect.width / 2;
                const yc = rect.height / 2;
                const dx = x - xc;
                const dy = y - yc;
                card.style.transform = `perspective(1000px) rotateX(${-dy / 25}deg) rotateY(${dx / 25}deg) translateY(-12px)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0)`;
            });
        });
    });
</script>

</body>
</html>