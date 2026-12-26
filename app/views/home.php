<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KN247 - Vận Tải Toàn Diện</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/hero.css?v=12">
    <link rel="stylesheet"
      href="/kn247/public/css/smart-tracking-extra.css">
</head>
<body>

<!-- HEADER KN247 DÙNG CHUNG -->

<?php require __DIR__ . '/partials/site-header.php'; ?>
    

    <!-- 1. HERO SECTION CHÍNH -->
    <main class="hero">
        
        <!-- HIỆU ỨNG NỀN KỸ THUẬT & QUẦNG SÁNG AMBIENT GÓC PHẢI -->
        <div class="tech-grid-bg"></div>
        <div class="ambient-glow"></div>

     

<?php
// Mặc định sử dụng video gốc
$heroType = 'video';
$heroSrc = BASE_URL . 'images/341087.mp4';
$heroMime = 'video/mp4';

// Kết nối database được truyền từ Controller
$mediaPdo = $pdo ?? ($GLOBALS['pdo'] ?? null);

if ($mediaPdo instanceof PDO) {
    try {
        // Chọn tài nguyên được cập nhật gần nhất
        $stmt = $mediaPdo->query(
            "SELECT slot, file_path, mime_type
             FROM kn247_site_media
             WHERE slot IN (
                 'home_hero_image',
                 'home_hero_video'
             )
             ORDER BY updated_at DESC,
                 CASE
                     WHEN slot = 'home_hero_image' THEN 0
                     ELSE 1
                 END ASC
             LIMIT 1"
        );

        $media = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($media && !empty($media['file_path'])) {
            $heroType = $media['slot'] === 'home_hero_image'
                ? 'image'
                : 'video';

            $heroSrc = BASE_URL .
                ltrim($media['file_path'], '/');

            $heroMime = $media['mime_type'];
        }
    } catch (Throwable $e) {
        error_log('KN247 Hero: ' . $e->getMessage());
    }
}

$heroEsc = static fn($value) =>
    htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>

<div class="video-background">

    <?php if ($heroType === 'image'): ?>

        <!-- Chỉ hiển thị hình -->
        <img
            class="kn247-hero-static-image"
            src="<?= $heroEsc($heroSrc) ?>"
            alt=""
            aria-hidden="true">

    <?php else: ?>

        <!-- Chỉ hiển thị video -->
        <video autoplay muted loop playsinline>
            <source
                src="<?= $heroEsc($heroSrc) ?>"
                type="<?= $heroEsc($heroMime) ?>">
        </video>

    <?php endif; ?>

</div>



<?php

// =========================================
// KN247 - VIDEO / IMAGE HERO
// =========================================

// Tài nguyên mặc định
$homeHeroVideo = BASE_URL . 'images/341087.mp4';
$homeHeroMime = 'video/mp4';

$homeHeroImage = '';
$homeHeroPoster = '';

$videoUpdated = -1;
$imageUpdated = -1;

// Đọc tài nguyên đã tải từ SuperAdmin
if (isset($pdo) && $pdo instanceof PDO) {

    try {

        $stmt = $pdo->query(
            "SELECT
                slot,
                file_path,
                mime_type,
                updated_at

             FROM kn247_site_media

             WHERE slot IN (
                'home_hero_video',
                'home_hero_image'
             )"
        );

        while ($media = $stmt->fetch(PDO::FETCH_ASSOC)) {

            if (empty($media['file_path'])) {
                continue;
            }

            $url = BASE_URL .
                ltrim($media['file_path'], '/');

            $updated = strtotime(
                (string)$media['updated_at']
            );

            $updated = $updated !== false
                ? $updated
                : 0;

            // Video được tải lên
            if ($media['slot'] === 'home_hero_video') {

                $homeHeroVideo = $url;
                $homeHeroMime = $media['mime_type'];
                $videoUpdated = $updated;

            }

            // Hình được tải lên
            if ($media['slot'] === 'home_hero_image') {

                $homeHeroImage = $url;
                $homeHeroPoster = $url;
                $imageUpdated = $updated;

            }

        }

    } catch (Throwable $e) {

        error_log(
            'KN247 Hero: ' . $e->getMessage()
        );

    }
}

// Tài nguyên cập nhật sau cùng được ưu tiên.
// Nếu hai mốc thời gian giống nhau thì ưu tiên ảnh.

$showHomeImage = (
    $homeHeroImage !== '' &&
    $imageUpdated >= $videoUpdated
);

// Hàm escape dữ liệu khi xuất HTML
$heroEscape = static fn($value) =>
    htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
);

?>

<!-- NỀN HERO: HÌNH HOẶC VIDEO -->

<div class="video-background">

    <?php if ($showHomeImage): ?>

        <!-- HIỂN THỊ HÌNH TĨNH -->

        <img
            class="kn247-hero-static-image"
            src="<?= $heroEscape($homeHeroImage) ?>"
            alt=""
            aria-hidden="true">

    <?php else: ?>

        <!-- HIỂN THỊ VIDEO -->

        <video
            autoplay
            loop
            muted
            playsinline
            preload="metadata"
            poster="<?= $heroEscape($homeHeroPoster) ?>">

            <source
                src="<?= $heroEscape($homeHeroVideo) ?>"
                type="<?= $heroEscape($homeHeroMime) ?>">

        </video>

    <?php endif; ?>

</div>


        <div class="video-overlay-gradient"></div>

        <div class="hero-container">
            
            <!-- HÀNG TRÊN: TIÊU ĐỀ + KHỐI BÁO GIÁ ĐƯỜNG BỘ GÓC TRÊN BÊN PHẢI -->
            <div class="hero-top-row">
                <div class="hero-header-text">
                    <!-- Tag nhỏ định hình phía trên giúp tiêu đề cân đối -->
                    <div class="hero-eyebrow">
                        <span class="eyebrow-line"></span>
                        <span>KN247 SMART LOGISTICS</span>
                    </div>

                    <h1 class="hero-title">
                        Giải pháp logistics <span class="text-highlight">linh hoạt</span><br>
                        xây dựng riêng cho bạn.
                    </h1>
                </div>

                <!-- KHỐI BÁO GIÁ ĐƯỜNG BỘ NỀN NÂU NHẸ -->
                <div class="hero-sub-text" id="quote-box">
                    <div class="badge-wrapper">
                        <div class="desc-badge">Vận Tải Đường Bộ</div>
                        <span class="live-pill"><span class="live-blink"></span> Hệ thống Online</span>
                    </div>

                    <!-- LỘ TRÌNH ĐANG CHẠY MINH HỌA -->
                    <div class="live-route-card">
                        <div class="route-info">
                            <span class="route-node">Hà Nội (Hub 01)</span>
                            <span class="route-line"></span>
                            <span class="route-node">TP. HCM (Hub 04)</span>
                        </div>
                        <div class="route-status">Vận đơn KN-9921: Đang luân chuyển</div>
                    </div>


                    <!-- MINI FORM BÁO GIÁ XE TẢI -->
                    <form class="truck-quote-form" action="<?php echo BASE_URL; ?>pricing" method="POST">
                        <div class="input-field">
                            <label>Điểm gửi hàng</label>
                            <input type="text" name="origin" placeholder="Nhập điểm gửi (VD: Hà Nội)" value="Hà Nội" required>
                        </div>
                        
                        <div class="input-field">
                            <label>Điểm nhận hàng</label>
                            <input type="text" name="destination" placeholder="Nhập điểm nhận (VD: TP. HCM)" value="TP. HCM" required>
                        </div>

                        <div class="input-row">
                            <div class="input-field flex-1">
                                <label>Số kiện</label>
                                <input type="number" name="packages" value="1" min="1">
                            </div>
                            <div class="input-field flex-2">
                                <label>Loại xe vận chuyển</label>
                                <select name="truck_type">
                                    <option value="1.5t">Xe tải 1.5 Tấn</option>
                                    <option value="2.5t">Xe tải 2.5 Tấn</option>
                                    <option value="5t" selected>Xe tải 5 Tấn</option>
                                    <option value="10t">Xe tải 10 Tấn</option>
                                    <option value="cont">Xe Container</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn-instant-quote">
                            Báo giá thời gian thực ➔
                        </button>
                    </form>

                </div>
            </div>

            <!-- PHẦN DƯỚI ĐÁY HERO ĐỂ THOÁNG NỀN -->
            <div class="hero-bottom-spacer"></div>

        </div>

    </main>

    <!-- 2. SECTION GIỚI THIỆU THÀNH TỰU (ĐÃ ĐÓNG THẺ CHUẨN XÁC) -->
    <section class="achievements-section" id="about">
        <div class="achieve-container">
            
            <div class="achieve-heading">
                <h2>Nền tảng logistics vận tải đường bộ thông minh KN247</h2>
                <p>KN247 cung cấp các dịch vụ vận tải linh hoạt, tối ưu chi phí và hành trình thông qua mạng lưới xe tải liên tỉnh toàn diện.</p>
            </div>

            <div class="stats-showcase">
                <!-- Cột 1: 98% Đúng hạn -->
                <div class="stat-col">
                    <div class="number-wrap">
                        <span class="num">98</span>
                        <span class="unit">%</span>
                        <span class="accent-box"></span>
                    </div>
                    <h4>Tỷ lệ đúng hạn</h4>
                    <p>Chuẩn xác về thời gian giao nhận trên toàn bộ các tuyến đường trục Bắc - Nam.</p>
                </div>

                <!-- Cột 2: 24/7 Giám sát -->
                <div class="stat-col">
                    <div class="number-wrap">
                        <span class="num">24/7</span>
                        <span class="unit">Giờ</span>
                        <span class="accent-box"></span>
                    </div>
                    <h4>Theo dõi thực tế</h4>
                    <p>Hệ thống giám sát định vị GPS chính xác, kết nối dữ liệu đơn hàng liên tục từng phút.</p>
                </div>

                <!-- Cột 3: Độ phủ 63 tỉnh -->
                <div class="stat-col">
                    <div class="number-wrap">
                        <span class="num">63</span>
                        <span class="unit">Tỉnh thành</span>
                        <span class="accent-box"></span>
                    </div>
                    <h4>Mạng lưới phủ rộng</h4>
                    <p>Đội ngũ xe tải phủ kín các tuyến liên tỉnh, sẵn sàng vận chuyển mọi lúc mọi nơi.</p>
                </div>
            </div>

        </div>
    </section> <!-- ĐÃ ĐÓNG THẺ ĐÚNG CHỖ -->

    <!-- 3. SECTION NỀN TẢNG TẤT CẢ TRONG MỘT (ALL-IN-ONE PLATFORM) -->
    <section class="platform-section" id="services">
        <div class="platform-container">
            
            <!-- CỘT TRÁI: HÌNH MÔ PHỎNG DASHBOARD & QUY TRÌNH 5 BƯỚC -->
            <div class="platform-visual">
                <!-- Mô phỏng màn hình Dashboard nền -->
                <div class="mockup-dashboard">
                    <div class="mockup-header">
                        <span class="mock-dot red"></span>
                        <span class="mock-dot yellow"></span>
                        <span class="mock-dot green"></span>
                        <span class="mock-title">KN247 Dispatch Portal • Quản Trị Vận Hành</span>
                    </div>
                    <div class="mockup-body">
                        <div class="mock-sidebar">
                            <div class="mock-line short"></div>
                            <div class="mock-line"></div>
                            <div class="mock-line"></div>
                        </div>
                        <div class="mock-cards">
                            <div class="mock-metric-card">
                                <span>Chuyến xe active</span>
                                <strong>42 Xe</strong>
                            </div>
                            <div class="mock-metric-card">
                                <span>Doanh thu ngày</span>
                                <strong>128.5 Tr</strong>
                            </div>
                        </div>
                    </div>
                </div>

              
<!-- QUY TRÌNH 5 BƯỚC KN247 - FORMAT MỚI -->
<div class="floating-process-card kn-flow-card">

    <!-- TIÊU ĐỀ -->
    <div class="kn-flow-header">

        <div class="kn-flow-label">
            <span class="kn-flow-live"></span>
            QUY TRÌNH VẬN CHUYỂN KN247
        </div>

        <span class="kn-flow-count">05 BƯỚC</span>

    </div>

    <!-- THANH QUY TRÌNH -->
    <div class="kn-flow-steps">

        <!-- ĐƯỜNG CHẠY -->
        <div class="kn-flow-rail" aria-hidden="true">

            <div class="kn-flow-progress"></div>

            <!-- XE TẢI DI CHUYỂN -->
            <div class="kn-flow-truck">🚚</div>

        </div>

        <!-- BƯỚC 1 -->
        <div class="kn-flow-step kn-flow-step--1">

            <span class="kn-flow-node">01</span>

            <strong>Báo giá</strong>

            <small>Nhận giá dự kiến</small>

        </div>

        <!-- BƯỚC 2 -->
        <div class="kn-flow-step kn-flow-step--2">

            <span class="kn-flow-node">02</span>

            <strong>Đặt xe</strong>

            <small>Xác nhận yêu cầu</small>

        </div>

        <!-- BƯỚC 3 -->
        <div class="kn-flow-step kn-flow-step--3">

            <span class="kn-flow-node">03</span>

            <strong>Vận chuyển</strong>

            <small>Điều phối xe tải</small>

        </div>

        <!-- BƯỚC 4 -->
        <div class="kn-flow-step kn-flow-step--4">

            <span class="kn-flow-node">04</span>

            <strong>Theo dõi</strong>

            <small>Giám sát hành trình</small>

        </div>

        <!-- BƯỚC 5 -->
        <div class="kn-flow-step kn-flow-step--5">

            <span class="kn-flow-node">05</span>

            <strong>Thanh toán</strong>

            <small>Hoàn tất giao dịch</small>

        </div>

    </div>

</div>
<!-- KẾT THÚC QUY TRÌNH 5 BƯỚC -->

            </div> <!-- ĐÃ BỔ SUNG THẺ ĐÓNG CỦA PLATFORM-VISUAL -->

            <!-- CỘT PHẢI: NỘI DUNG & NÚT BẬT VIDEO -->
            <div class="platform-content">
                <h2 class="platform-title">
                    Tất cả các dịch vụ đều được cung cấp trong một nền tảng, từ báo giá tức thì đến đặt xe và thanh toán.
                </h2>
                
                <p class="platform-desc">
                    Khám phá bảng điều khiển tùy chỉnh với các tính năng thiết yếu, tự động cảnh báo sự cố hành trình và trao đổi trực tiếp theo thời gian thực với tài xế và điều phối viên.<br><br>
                    Giúp toàn bộ hoạt động vận chuyển đường bộ phức tạp trở nên tinh gọn, minh bạch và tiện lợi ngay trên hệ thống KN247.
                </p>

                <!-- Nút bật Popup Video có icon mũi tên và hiệu ứng -->
                <button class="btn-video-trigger" id="openVideoBtn" type="button">
                    <span>Xem video hướng dẫn</span>
                    <span class="btn-arrow">❯</span>
                </button>
            </div>

        </div>
    </section>
    

<!-- =========================================
     SECTION - VÌ SAO CHỌN KN247
========================================= -->

<section class="kn-why-section" id="why">

    <div class="kn-why-container">

        <!-- TIÊU ĐỀ SECTION -->

        <div class="kn-why-header">

            <span class="kn-why-label">
                WHY CHOOSE KN247
            </span>

            <h2>
                Vì sao nên chọn
                <span>KN247?</span>
            </h2>

            <p>
                KN247 kết nối các hoạt động
                đặt hàng, quản lý vận đơn,
                điều phối giao nhận và theo dõi
                hành trình trên cùng một nền tảng.
            </p>

        </div>


        <!-- BỐ CỤC NỘI DUNG -->

        <div class="kn-why-layout">

            <!-- KHỐI GIỚI THIỆU BÊN TRÁI -->

            <div class="kn-why-featured">

                <div class="kn-why-featured-tag">
                    <span class="kn-why-live-dot"></span>
                    KN247 SMART LOGISTICS
                </div>

                <h3>
                    Vận chuyển
                    <span>đơn giản hơn</span>
                    khi mọi thứ được kết nối.
                </h3>

                <p>
                    Từ khâu tiếp nhận đơn hàng
                    đến khi hoàn tất giao nhận,
                    KN247 hỗ trợ quản lý quy trình
                    vận chuyển một cách trực quan
                    và có tổ chức.
                </p>


                <!-- QUY TRÌNH MINH HỌA -->

                <div class="kn-why-process">

                    <div class="kn-why-process-item">
                        <span class="kn-why-process-dot"></span>
                        <div>
                            <strong>01. Tiếp nhận đơn hàng</strong>
                            <small>Khởi tạo yêu cầu vận chuyển</small>
                        </div>
                    </div>

                    <div class="kn-why-process-item">
                        <span class="kn-why-process-dot"></span>
                        <div>
                            <strong>02. Phân công shipper</strong>
                            <small>Điều phối nhân sự giao nhận</small>
                        </div>
                    </div>

                    <div class="kn-why-process-item">
                        <span class="kn-why-process-dot"></span>
                        <div>
                            <strong>03. Theo dõi vận chuyển</strong>
                            <small>Cập nhật trạng thái vận đơn</small>
                        </div>
                    </div>

                    <div class="kn-why-process-item">
                        <span class="kn-why-process-dot"></span>
                        <div>
                            <strong>04. Hoàn tất giao hàng</strong>
                            <small>Ghi nhận kết quả giao nhận</small>
                        </div>
                    </div>

                </div>

            </div>


            <!-- 4 LÝ DO BÊN PHẢI -->

            <div class="kn-why-grid">

                <!-- LÝ DO 1 -->
                <article class="kn-why-card">

                    <div class="kn-why-card-top">
                        <span class="kn-why-icon">📦</span>
                        <span class="kn-why-number">01</span>
                    </div>

                    <h3>Quản lý tập trung</h3>

                    <p>
                        Quản lý thông tin vận đơn,
                        khách hàng và hoạt động
                        giao nhận trên một hệ thống
                        thống nhất.
                    </p>

                </article>


                <!-- LÝ DO 2 -->
                <article class="kn-why-card">

                    <div class="kn-why-card-top">
                        <span class="kn-why-icon">📍</span>
                        <span class="kn-why-number">02</span>
                    </div>

                    <h3>Theo dõi minh bạch</h3>

                    <p>
                        Khách hàng dễ dàng tra cứu
                        vận đơn, xem trạng thái
                        và lịch sử cập nhật
                        của đơn hàng.
                    </p>

                </article>


                <!-- LÝ DO 3 -->
                <article class="kn-why-card">

                    <div class="kn-why-card-top">
                        <span class="kn-why-icon">🚚</span>
                        <span class="kn-why-number">03</span>
                    </div>

                    <h3>Điều phối linh hoạt</h3>

                    <p>
                        Hỗ trợ quản lý shipper,
                        phân công vận đơn
                        và kiểm soát tiến độ
                        giao nhận hàng hóa.
                    </p>

                </article>


                <!-- LÝ DO 4 -->
                <article class="kn-why-card">

                    <div class="kn-why-card-top">
                        <span class="kn-why-icon">🔐</span>
                        <span class="kn-why-number">04</span>
                    </div>

                    <h3>Phân quyền rõ ràng</h3>

                    <p>
                        Phân chia chức năng
                        giữa khách hàng, Admin
                        và SuperAdmin, giúp
                        quản lý quyền truy cập.
                    </p>

                </article>

            </div>

        </div>


        <!-- NÚT CHUYỂN ĐẾN TRACKING -->

        <div class="kn-why-bottom">

            <p>
                Trải nghiệm khả năng
                quản lý và theo dõi vận đơn của KN247.
            </p>

            <a href="#tracking">
                Khám phá Smart Tracking
                <span>→</span>
            </a>

        </div>

    </div>

</section>

<!-- KẾT THÚC SECTION WHY KN247 -->


<!-- =====================================
     KN247 - NGÀNH NGHỀ PHỤC VỤ
====================================== -->

<section class="kn-industries-section" id="industries">

    <div class="kn-industries-container">

        <div class="kn-industries-heading">

            <span class="kn-industries-tag">
                KN247 INDUSTRIES
            </span>

            <h2>
                Giải pháp vận chuyển cho
                <span>mọi ngành nghề.</span>
            </h2>

            <p>
                Từ thương mại điện tử đến sản xuất,
                KN247 mang đến giải pháp giao nhận
                linh hoạt cho nhiều lĩnh vực kinh doanh.
            </p>

        </div>

        <div class="kn-industries-grid">

            <article class="kn-industry-card">
                <span class="kn-industry-icon">📦</span>
                <span class="kn-industry-number">01</span>
                <h3>Thương mại điện tử</h3>
                <p>
                    Vận chuyển hàng hóa cho cửa hàng
                    trực tuyến, bán lẻ và hệ thống
                    phân phối.
                </p>
            </article>

            <article class="kn-industry-card">
                <span class="kn-industry-icon">🏭</span>
                <span class="kn-industry-number">02</span>
                <h3>Sản xuất & Công nghiệp</h3>
                <p>
                    Giao nhận nguyên vật liệu,
                    linh kiện và thành phẩm
                    giữa nhà máy và kho hàng.
                </p>
            </article>

            <article class="kn-industry-card">
                <span class="kn-industry-icon">🛒</span>
                <span class="kn-industry-number">03</span>
                <h3>Hàng tiêu dùng</h3>
                <p>
                    Hỗ trợ phân phối hàng tiêu dùng,
                    thực phẩm đóng gói và sản phẩm
                    gia dụng.
                </p>
            </article>

            <article class="kn-industry-card">
                <span class="kn-industry-icon">💻</span>
                <span class="kn-industry-number">04</span>
                <h3>Điện tử & Công nghệ</h3>
                <p>
                    Giải pháp vận chuyển thiết bị
                    điện tử, máy tính và linh kiện
                    với thông tin vận đơn rõ ràng.
                </p>
            </article>

            <article class="kn-industry-card">
                <span class="kn-industry-icon">🏗️</span>
                <span class="kn-industry-number">05</span>
                <h3>Vật liệu xây dựng</h3>
                <p>
                    Vận chuyển vật tư, thiết bị
                    và hàng hóa phục vụ
                    công trình xây dựng.
                </p>
            </article>

            <article class="kn-industry-card">
                <span class="kn-industry-icon">🌾</span>
                <span class="kn-industry-number">06</span>
                <h3>Nông sản & Hàng hóa</h3>
                <p>
                    Hỗ trợ giao nhận nông sản đóng gói
                    và hàng hóa giữa kho tập kết
                    và điểm phân phối.
                </p>
            </article>

        </div>

        <div class="kn-industries-bottom">

            <p>
                Bạn đang tìm kiếm giải pháp
                vận chuyển phù hợp?
            </p>

            <a href="#services">
                Khám phá dịch vụ →
            </a>

        </div>

    </div>

</section>

    <!-- =====================================================
         SECTION 4: THEO DÕI LÔ HÀNG - KN247
         ===================================================== -->
    <section class="kn-track-section" id="tracking">
        <div class="kn-track-container">

            <!-- NỘI DUNG BÊN TRÁI -->
            <div class="kn-track-content kn-track-reveal">

                <div class="kn-track-eyebrow">
                    <span class="kn-track-eyebrow-line"></span>
                    KN247 SMART TRACKING
                </div>

                <h2>
                    Kiểm tra khả năng giám sát
                    <span>theo thời gian thực</span>
                    cho mọi tuyến vận chuyển.
                </h2>

                <p>
                    KN247 cung cấp giải pháp giám sát hành trình
                    trên bản đồ trực quan, giúp khách hàng nắm bắt
                    vị trí và trạng thái vận đơn một cách dễ dàng.
                </p>

                <p>
                    Bạn có thể theo dõi tiến độ vận chuyển,
                    kiểm tra thời gian giao hàng dự kiến
                    và chia sẻ thông tin hành trình chỉ với
                    một cú nhấp chuột.
                </p>

                <!-- NÚT MỞ VIDEO CŨ -->
                
<!-- NÚT XEM VIDEO ĐỒNG BỘ SECTION 3 -->
<button class="btn-video-trigger"
        id="knTrackVideoBtn"
        type="button">

    <span>Xem video về khả năng giám sát</span>

    <span class="btn-arrow">❯</span>

</button>


            </div>

            <!-- NỘI DUNG BÊN PHẢI -->
            <div class="kn-track-visual kn-track-reveal">

                <!-- BADGE XANH -->
                <div class="kn-track-heading-badge">

                    <span class="kn-track-live-dot"></span>

                    Theo dõi lô hàng theo thời gian thực

                </div>

                <div class="kn-track-stage">

                    <!-- BẢN ĐỒ MÔ PHỎNG -->
                    <div class="kn-track-map">

                        <svg viewBox="0 0 660 380"
                             xmlns="http://www.w3.org/2000/svg"
                             role="img"
                             aria-label="Bản đồ mô phỏng hành trình Hà Nội đến Thành phố Hồ Chí Minh">

                            <defs>
                                <pattern id="knMapGrid"
                                         width="36"
                                         height="36"
                                         patternUnits="userSpaceOnUse">

                                    <path d="M36 0H0V36"
                                          fill="none"
                                          stroke="#ffffff"
                                          stroke-width="1"
                                          opacity=".45"/>
                                </pattern>
                            </defs>

                            <!-- NỀN BIỂN -->
                            <rect width="660"
                                  height="380"
                                  fill="#cbe9f6"/>

                            <rect width="660"
                                  height="380"
                                  fill="url(#knMapGrid)"/>

                            <!-- ĐẤT LIỀN MINH HỌA -->
                            <path
                                d="M0 0H300
                                   C285 35 308 60 286 90
                                   C258 126 300 143 285 181
                                   C272 212 305 237 337 258
                                   C370 280 374 330 390 380
                                   H0Z"
                                fill="#d7e6ce"
                                stroke="#a8c8b1"
                                stroke-width="2"/>

                            <path
                                d="M540 0H660V380H610
                                   C570 340 590 292 564 256
                                   C540 219 574 174 550 132
                                   C526 94 558 48 540 0Z"
                                fill="#d7e6ce"
                                stroke="#a8c8b1"
                                stroke-width="2"/>

                            <!-- ĐƯỜNG GIAO THÔNG MÔ PHỎNG -->
                            <g fill="none"
                               stroke="#ffffff"
                               stroke-width="3"
                               opacity=".8">

                                <path d="M20 60 Q130 100 245 75"/>
                                <path d="M0 170 Q150 130 285 190"/>
                                <path d="M20 280 Q170 245 350 295"/>
                                <path d="M100 0 Q140 170 200 380"/>
                                <path d="M250 0 Q200 145 320 380"/>

                            </g>

                            <!-- NHÃN BẢN ĐỒ -->
                            <g fill="#62848d"
                               font-family="Arial, sans-serif"
                               font-size="12"
                               font-weight="600">

                                <text x="65" y="45">MIỀN BẮC</text>

                                <text x="52" y="220">MIỀN TRUNG</text>

                                <text x="225" y="350">MIỀN NAM</text>

                                <text x="450" y="100"
                                      fill="#7cb8d3"
                                      opacity=".8">
                                    BIỂN ĐÔNG
                                </text>

                            </g>

                            <!-- ĐƯỜNG VẬN CHUYỂN NỀN -->
                            <path
                                d="M170 90
                                   C175 145 255 160 290 205
                                   S370 280 415 305"
                                fill="none"
                                stroke="#ffffff"
                                stroke-width="9"
                                stroke-linecap="round"/>

                            <!-- ĐƯỜNG VẬN CHUYỂN ANIMATION -->
                            <path
                                id="knTrackRoute"
                                class="kn-track-route-line"
                                d="M170 90
                                   C175 145 255 160 290 205
                                   S370 280 415 305"
                                fill="none"
                                stroke="#0d9488"
                                stroke-width="4"
                                stroke-linecap="round"
                                stroke-dasharray="9 8"/>

                            <!-- ĐIỂM BẮT ĐẦU -->
                            <circle cx="170" cy="90"
                                    r="13"
                                    fill="#0d9488"
                                    opacity=".2"
                                    class="kn-track-pulse"/>

                            <circle cx="170" cy="90"
                                    r="6"
                                    fill="#0d9488"
                                    stroke="#ffffff"
                                    stroke-width="3"/>

                            <text x="185" y="78"
                                  font-size="13"
                                  font-weight="700"
                                  fill="#0f172a">
                                Hà Nội
                            </text>

                            <!-- ĐIỂM GIỮA -->
                            <circle cx="290" cy="205"
                                    r="5"
                                    fill="#ffffff"
                                    stroke="#0d9488"
                                    stroke-width="3"/>

                            <text x="304" y="196"
                                  font-size="12"
                                  font-weight="600"
                                  fill="#334155">
                                Đà Nẵng
                            </text>

                            <!-- ĐIỂM ĐÍCH -->
                            <circle cx="415" cy="305"
                                    r="9"
                                    fill="#f59e0b"
                                    stroke="#ffffff"
                                    stroke-width="3"/>

                            <text x="428" y="327"
                                  font-size="12"
                                  font-weight="700"
                                  fill="#0f172a">
                                TP. HCM
                            </text>

                            <!-- XE TẢI CHẠY THEO TUYẾN -->
                            <g class="kn-track-moving-truck">

                                <circle r="20"
                                        fill="#ffffff"
                                        stroke="#0d9488"
                                        stroke-width="3"/>

                                <rect x="-12" y="-7"
                                      width="16" height="11"
                                      rx="2"
                                      fill="#142f9e"/>

                                <path d="M4 -4H10L15 2V5H4Z"
                                      fill="#0d9488"/>

                                <circle cx="-7" cy="7"
                                        r="3"
                                        fill="#0f172a"/>

                                <circle cx="10" cy="7"
                                        r="3"
                                        fill="#0f172a"/>

                                <animateMotion
                                    dur="9s"
                                    repeatCount="indefinite"
                                    rotate="0">

                                    <mpath href="#knTrackRoute"/>

                                </animateMotion>

                            </g>

                        </svg>

                        <!-- THÔNG TIN TRÊN BẢN ĐỒ -->
                        <div class="kn-track-map-footer">

                            <span class="kn-track-map-signal"></span>

                            GPS Tracking Demo

                        </div>

                    </div>

                    <!-- VÙNG ÁNH SÁNG XANH -->
                    <div class="kn-track-aura"></div>


<!-- BẢNG THÔNG TIN NỔI -->
<div class="kn-track-info-card">

    <!-- HEADER -->
    <div class="kn-track-card-header">
        <span>KN247 TRACKING PORTAL</span>
        <h3>Giám sát hành trình vận chuyển</h3>
    </div>

    <div class="kn-track-card-body">

        <!-- TRA CỨU VẬN ĐƠN -->
        <div class="kn-track-search-area">
<form id="smart-track-form"
      class="smart-track-search"
      action="/kn247/public/index.php"
      method="GET">

    <input type="hidden" name="page" value="track-shipment">

    <input
        type="text"
        id="smart-track-input"
        name="code"
        placeholder="Nhập mã vận đơn KN247..."
        maxlength="32"
        required
    >

    <button type="submit">Tra cứu ➜</button>

</form>

<p id="smart-track-error" role="alert"></p>

        </div>

        <!-- CHUYỂN TAB -->
        <div class="kn-track-tabs"
             role="tablist"
             aria-label="Thông tin hành trình">

            <button
                type="button"
                class="kn-track-tab"
                id="knTabInfo"
                role="tab"
                aria-selected="true"
                aria-controls="knPanelInfo">
                Thông tin
            </button>

            <button
                type="button"
                class="kn-track-tab"
                id="knTabRoute"
                role="tab"
                aria-selected="false"
                aria-controls="knPanelRoute">
                Lộ trình
            </button>

        </div>

        <!-- TAB THÔNG TIN -->
        <div id="knPanelInfo"
             class="kn-track-tab-panel"
             role="tabpanel"
             aria-labelledby="knTabInfo">

            <div class="kn-track-info-grid">

                <div class="kn-track-field">
                    <small>Mã vận đơn</small>
                    <strong id="st-code">
                        KN247-DEMO-001
                    </strong>
                </div>

                <div class="kn-track-field">
                    <small>Dịch vụ</small>
                    <strong>Chuyển phát nhanh</strong>
                </div>

                <div class="kn-track-field">
                    <small>Điểm gửi</small>
                    <strong id="st-origin">
                        Hà Nội
                    </strong>
                </div>

                <div class="kn-track-field">
                    <small>Điểm nhận</small>
                    <strong id="st-destination">
                        TP. Hồ Chí Minh
                    </strong>
                </div>

                <div class="kn-track-field">
                    <small>Trạng thái</small>
                    <strong id="st-status" class="kn-track-green">
                        Đang vận chuyển
                    </strong>
                </div>

                <div class="kn-track-field">
                    <small>Thời gian dự kiến</small>
                    <strong id="st-eta">
                        1 - 2 ngày (Demo)
                    </strong>
                </div>

                <div class="kn-track-field">
                    <small>Phương tiện</small>
                    <strong>Xe tải đường bộ</strong>
                </div>

                <div class="kn-track-field">
                    <small>Đơn vị vận chuyển</small>
                    <strong>KN247 Express</strong>
                </div>

            </div>

            <!-- TRẠNG THÁI GIÁM SÁT -->
            <div class="kn-track-status-box">

                <span class="kn-track-status-dot"></span>

                <span id="st-summary-note">
                    Hành trình đang được mô phỏng
                </span>

            </div>

            <!-- XEM CHI TIẾT -->
            <a
                id="st-detail-link"
                href="#"
                class="kn-track-detail-btn"
                hidden>
                Xem chi tiết vận đơn ➜
            </a>

        </div>

        <!-- TAB LỘ TRÌNH -->
        <div id="knPanelRoute"
             class="kn-track-tab-panel"
             role="tabpanel"
             aria-labelledby="knTabRoute"
             hidden>

            <ol id="st-history" class="kn-track-timeline">

                <li class="completed">
                    <strong>Hà Nội</strong>
                    <span>Đã tiếp nhận đơn hàng</span>
                </li>

                <li class="completed">
                    <strong>Trung tâm phân loại</strong>
                    <span>Đã xử lý kiện hàng</span>
                </li>

                <li class="current">
                    <strong>Đà Nẵng</strong>
                    <span>Đang vận chuyển</span>
                </li>

                <li>
                    <strong>TP. Hồ Chí Minh</strong>
                    <span>Chờ giao hàng</span>
                </li>

            </ol>

        </div>

    </div>

        </div> <!-- .kn-track-card-body -->

    </div> <!-- .kn-track-info-card -->

</div> <!-- .kn-track-stage -->

<div class="kn-track-demo-note">
    * Bản đồ và vị trí xe hiện là mô phỏng,
    không phải GPS thực tế.
</div>

</div> <!-- .kn-track-visual -->

</div> <!-- .kn-track-container -->

</section>

    <!-- JAVASCRIPT RIÊNG CHO SECTION TRACKING -->
    <script>
    (function () {

        // 1. MỞ LẠI POPUP VIDEO ĐÃ CÓ
        const trackingVideoBtn =
            document.getElementById('knTrackVideoBtn');

        trackingVideoBtn.addEventListener('click', function () {

            const oldVideoBtn =
                document.getElementById('openVideoBtn');

            if (oldVideoBtn) {
                oldVideoBtn.click();
            }

        });


        // 2. CHUYỂN TAB THÔNG TIN / LỘ TRÌNH
        const trackingTabs =
            document.querySelectorAll('.kn-track-tab');

        trackingTabs.forEach(function (tab) {

            tab.addEventListener('click', function () {

                trackingTabs.forEach(function (item) {

                    const isActive = item === tab;

                    item.setAttribute(
                        'aria-selected',
                        String(isActive)
                    );

                    const panelId =
                        item.getAttribute('aria-controls');

                    const panel =
                        document.getElementById(panelId);

                    if (panel) {
                        panel.hidden = !isActive;
                    }

                });

            });

        });


        // 3. HIỆU ỨNG XUẤT HIỆN KHI CUỘN TRANG
        const trackingSection =
            document.querySelector('.kn-track-section');

        const revealItems =
            trackingSection.querySelectorAll(
                '.kn-track-reveal'
            );

        const reduceMotion =
            window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

        if ('IntersectionObserver' in window && !reduceMotion) {

            trackingSection.classList.add('kn-track-js');

            const observer = new IntersectionObserver(
                function (entries) {

                    entries.forEach(function (entry) {

                        if (entry.isIntersecting) {

                            entry.target.classList.add(
                                'kn-track-visible'
                            );

                            observer.unobserve(entry.target);

                        }

                    });

                },
                { threshold: 0.15 }
            );

            revealItems.forEach(function (item) {
                observer.observe(item);
            });

        }

        if (reduceMotion) {
            const mapSvg =
                trackingSection.querySelector('.kn-track-map svg');

            if (mapSvg) {
                mapSvg.pauseAnimations();
            }
        }

    })();
    </script>


    <!-- POPUP MODAL VIDEO (ĐÃ SỬA CÚ PHÁP IFRAME HỢP LỆ) -->
    <div class="video-modal-overlay" id="videoModal">
        <div class="video-modal-box">
            <!-- Nút đóng (X) -->
            <button class="btn-close-modal" id="closeVideoBtn" type="button">&times;</button>
            
            <div class="iframe-responsive">
                <!-- GẮN LINK VIDEO YOUTUBE CỦA BẠN VÀO ĐÂY (VÍ DỤ ĐANG ĐỂ VIDEO DEMO) -->
                <iframe id="videoPlayer" 
                    src="https://www.youtube.com/embed/dQw4w9WgXcQ?enablejsapi=1" 
                    title="KN247 Video Giới Thiệu" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT ĐIỀU KHIỂN POPUP VIDEO -->
    <script>
        const modal = document.getElementById('videoModal');
        const openBtn = document.getElementById('openVideoBtn');
        const closeBtn = document.getElementById('closeVideoBtn');
        const iframe = document.getElementById('videoPlayer');
        const videoSrc = iframe.src;

        openBtn.addEventListener('click', () => {
            modal.classList.add('active');
            if (!iframe.src.includes('autoplay=1')) {
                iframe.src = videoSrc + '&autoplay=1';
            }
        });

        function closeModal() {
            modal.classList.remove('active');
            iframe.src = videoSrc;
        }

        closeBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal();
            }
        });
    </script>

<script>
/* =====================================================
   KN247 - GLOBAL SCROLL REVEAL
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // Các phần tử cần animation
    const revealSelectors = [

        // SECTION 1 - HERO
        '.hero-header-text',
        '.hero-sub-text',

        // SECTION 2 - THÀNH TỰU
        '.achieve-heading',
        '.stat-col',

        // SECTION 3 - NỀN TẢNG
'.platform-visual',
'.platform-content',

// SECTION VÌ SAO CHỌN KN247
'.kn-why-header',
'.kn-why-card'

        // SECTION 4 đã có animation riêng

    ];

    // Lấy tất cả phần tử
    const revealElements = document.querySelectorAll(
        revealSelectors.join(',')
    );

    // Kiểm tra trình duyệt hỗ trợ hay không
    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (
        !('IntersectionObserver' in window) ||
        reduceMotion
    ) {
        return;
    }

    // Thêm class animation
    revealElements.forEach(function (element) {

        element.classList.add('kn-scroll-reveal');

    });

    // Theo dõi khi người dùng cuộn trang
    const revealObserver = new IntersectionObserver(

        function (entries, observer) {

            entries.forEach(function (entry) {

                // Khi phần tử xuất hiện trong màn hình
                if (entry.isIntersecting) {

                    entry.target.classList.add(
                        'kn-scroll-visible'
                    );

                    // Chỉ chạy hiệu ứng một lần
                    observer.unobserve(entry.target);

                }

            });

        },

        {
            threshold: 0.1,

            rootMargin: '0px 0px -40px 0px'
        }

    );

    // Kích hoạt theo dõi cho từng phần tử
    revealElements.forEach(function (element) {

        revealObserver.observe(element);

    });

});
</script>

    <!-- =====================================================
     SECTION 5 - KN247 DATA INTELLIGENCE
     ===================================================== -->

<section class="kn-insights-section" id="insights">

    <div class="kn-insights-container">

        <!-- CỘT TRÁI: CÁC BẢNG PHÂN TÍCH -->
        <div class="kn-insights-visual kn-insights-reveal">

            <div class="kn-insights-glow"></div>

            <!-- BẢNG 1: SẢN LƯỢNG -->
            <article class="kn-insights-card kn-insights-card--volume">

                <div class="kn-insights-card-header">
                    <span>Sản lượng vận chuyển theo tuyến</span>
                    <small>KN247</small>
                </div>

                <div class="kn-insights-card-body">

                    <div class="kn-insights-toolbar">
                        <span>Hà Nội → TP. HCM</span>
                        <span class="kn-insights-tag">Theo tháng</span>
                    </div>

                    <div class="kn-insights-volume-bars">
                        <span style="--h:46%"></span>
                        <span style="--h:65%"></span>
                        <span style="--h:54%"></span>
                        <span style="--h:78%"></span>
                        <span style="--h:61%"></span>
                        <span style="--h:89%"></span>
                        <span style="--h:73%"></span>
                        <span style="--h:96%"></span>
                    </div>

                    <div class="kn-insights-chart-labels">
                        <span>T1</span>
                        <span>T2</span>
                        <span>T3</span>
                        <span>T4</span>
                        <span>T5</span>
                        <span>T6</span>
                        <span>T7</span>
                        <span>T8</span>
                    </div>

                </div>

            </article>

            <!-- BẢNG 2: CHI PHÍ -->
            <article class="kn-insights-card kn-insights-card--cost">

                <div class="kn-insights-card-header">
                    <span>Phân tích chi phí logistics</span>
                    <small>KN247</small>
                </div>

                <div class="kn-insights-card-body">

                    <div class="kn-insights-toolbar">
                        <span>Cơ cấu chi phí vận hành</span>
                        <span class="kn-insights-tag">Phân tích</span>
                    </div>

                    <div class="kn-insights-cost-list">

                        <div class="kn-insights-cost-row">
                            <span>Nhiên liệu</span>
                            <div class="kn-insights-meter">
                                <i style="width:76%"></i>
                            </div>
                            <b>76%</b>
                        </div>

                        <div class="kn-insights-cost-row">
                            <span>Nhân sự</span>
                            <div class="kn-insights-meter">
                                <i style="width:58%"></i>
                            </div>
                            <b>58%</b>
                        </div>

                        <div class="kn-insights-cost-row">
                            <span>Kho bãi</span>
                            <div class="kn-insights-meter">
                                <i style="width:43%"></i>
                            </div>
                            <b>43%</b>
                        </div>

                        <div class="kn-insights-cost-row">
                            <span>Bảo dưỡng</span>
                            <div class="kn-insights-meter">
                                <i style="width:32%"></i>
                            </div>
                            <b>32%</b>
                        </div>

                    </div>

                </div>

            </article>

            <!-- BẢNG 3: HIỆU SUẤT -->
            <article class="kn-insights-card kn-insights-card--performance">

                <div class="kn-insights-card-header">
                    <span>Hiệu suất vận chuyển và phát thải CO₂</span>
                    <small>KN247</small>
                </div>

                <div class="kn-insights-card-body">

                    <div class="kn-insights-performance-grid">

                        <div class="kn-insights-metric">
                            <small>Giao đúng hạn</small>
                            <strong>98%</strong>
                            <span class="kn-insights-positive">
                                ↗ Hiệu suất tốt
                            </span>
                        </div>

                        <div class="kn-insights-metric">
                            <small>Tối ưu quãng đường</small>
                            <strong>12%</strong>
                            <span class="kn-insights-positive">
                                ↗ Cải thiện
                            </span>
                        </div>

                        <div class="kn-insights-metric">
                            <small>Vận hành</small>
                            <strong>24/7</strong>
                            <span>Giám sát liên tục</span>
                        </div>

                    </div>

                    <svg class="kn-insights-sparkline"
                         viewBox="0 0 450 65"
                         preserveAspectRatio="none"
                         aria-label="Biểu đồ hiệu suất minh họa">

                        <path
                            d="M0 48 L35 39 L70 43 L105 24
                               L140 32 L175 18 L210 26
                               L245 13 L280 22 L315 10
                               L350 16 L385 7 L450 12"
                            fill="none"
                            stroke="#0d9488"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>

                    </svg>

                </div>

            </article>

            <!-- BẢNG 4: BIỂU ĐỒ XU HƯỚNG -->
            <article class="kn-insights-card kn-insights-card--trend">

                <div class="kn-insights-card-header">
                    <span>Xu hướng vận đơn theo tháng</span>
                    <small>DATA ANALYTICS</small>
                </div>

                <div class="kn-insights-card-body">

                    <div class="kn-insights-toolbar">
                        <span>Phân tích sản lượng vận đơn</span>
                        <span class="kn-insights-tag">Tổng quan</span>
                    </div>

                    <div class="kn-insights-chart-wrap">

                        <svg class="kn-insights-chart"
                             viewBox="0 0 500 190"
                             preserveAspectRatio="none"
                             role="img"
                             aria-label="Biểu đồ xu hướng vận đơn mẫu">

                            <!-- LƯỚI NỀN -->
                            <g stroke="#e7edf4"
                               stroke-width="1">

                                <path d="M15 35H485"/>
                                <path d="M15 75H485"/>
                                <path d="M15 115H485"/>
                                <path d="M15 155H485"/>

                            </g>

                            <!-- VÙNG MÀU NỀN -->
                            <path
                                d="M15 142
                                   C55 132 75 148 110 115
                                   S170 100 200 123
                                   S265 76 300 89
                                   S365 40 400 57
                                   S455 28 485 35
                                   L485 175 L15 175Z"
                                fill="rgba(13,148,136,0.07)"/>

                            <!-- ĐƯỜNG XANH NGỌC -->
                            <path
                                data-line
                                pathLength="100"
                                class="kn-insights-line kn-insights-line--teal"
                                d="M15 142
                                   C55 132 75 148 110 115
                                   S170 100 200 123
                                   S265 76 300 89
                                   S365 40 400 57
                                   S455 28 485 35"/>

                            <!-- ĐƯỜNG XANH DƯƠNG -->
                            <path
                                data-line
                                pathLength="100"
                                class="kn-insights-line kn-insights-line--blue"
                                d="M15 160
                                   C55 153 75 160 110 145
                                   S170 120 200 137
                                   S265 110 300 118
                                   S365 73 400 90
                                   S455 58 485 70"/>

                            <!-- ĐƯỜNG VÀNG -->
                            <path
                                data-line
                                pathLength="100"
                                class="kn-insights-line kn-insights-line--yellow"
                                d="M15 168
                                   C55 159 75 170 110 158
                                   S170 132 200 150
                                   S265 125 300 137
                                   S365 104 400 115
                                   S455 82 485 94"/>

                        </svg>

                    </div>

                    <div class="kn-insights-legend">

                        <span>
                            <i class="kn-insights-legend-teal"></i>
                            Chuyển phát nhanh
                        </span>

                        <span>
                            <i class="kn-insights-legend-blue"></i>
                            Vận tải đường bộ
                        </span>

                        <span>
                            <i class="kn-insights-legend-yellow"></i>
                            Hàng liên tỉnh
                        </span>

                    </div>

                </div>

            </article>

        </div>

        <!-- CỘT PHẢI: NỘI DUNG GIỚI THIỆU -->
        <div class="kn-insights-content kn-insights-reveal">

            <div class="kn-insights-eyebrow">
                <span class="kn-insights-eyebrow-line"></span>
                KN247 DATA INTELLIGENCE
            </div>

            <h2>
                Thông tin chuyên sâu về logistics
                <span>dựa trên dữ liệu.</span>
            </h2>

            <p>
                KN247 cung cấp các báo cáo phân tích trực quan,
                giúp doanh nghiệp theo dõi toàn diện tình hình
                vận chuyển, từ khối lượng đơn hàng hằng tháng,
                chi phí logistics đến hiệu suất giao nhận.
            </p>

            <p>
                Thông qua việc tổng hợp và phân tích dữ liệu,
                chúng tôi hướng đến tối ưu hành trình,
                kiểm soát chi phí và nâng cao chất lượng
                dịch vụ vận chuyển.
            </p>

            <div class="kn-insights-features">

                <span>
                    <i></i>
                    Phân tích sản lượng
                </span>

                <span>
                    <i></i>
                    Tối ưu chi phí
                </span>

                <span>
                    <i></i>
                    Theo dõi hiệu suất
                </span>

            </div>

            <div class="kn-insights-note">
                * Số liệu trong các bảng hiện là dữ liệu mô phỏng.
            </div>

        </div>

    </div>

</section>

<!-- HIỆU ỨNG SCROLL REVEAL CHO SECTION 5 -->
<script>
(function () {

    const section = document.getElementById('insights');

    if (!section) return;

    const items = section.querySelectorAll(
        '.kn-insights-reveal'
    );

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (!('IntersectionObserver' in window) || reduceMotion) {
        return;
    }

    section.classList.add('kn-insights-animate');

    const observer = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add(
                        'kn-insights-visible'
                    );

                    observer.unobserve(entry.target);

                }

            });

        },
        {
            threshold: 0.12
        }
    );

    items.forEach(function (item) {
        observer.observe(item);
    });

})();
</script>

<!-- ============================================
     SECTION 6 - TIN TỨC & BÀI VIẾT KN247
============================================= -->

<?php

// Danh sách 3 bài viết mới nhất
$knLatestNews = [];

// Chỉ truy vấn khi có kết nối PDO
if (isset($pdo) && $pdo instanceof PDO) {

    try {

        $newsStmt = $pdo->query(
            "SELECT
                id,
                category,
                title,
                excerpt,
                cover_image,
                published_at,
                created_at

             FROM kn247_posts

             WHERE status = 'published'

             ORDER BY
                COALESCE(published_at, created_at) DESC,
                id DESC

             LIMIT 3"
        );

        $knLatestNews = $newsStmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    } catch (Throwable $e) {

        error_log(
            'KN247 Home News: ' . $e->getMessage()
        );

    }
}

// Chống lỗi hiển thị HTML không an toàn
$knNewsEscape = static fn($value) =>
    htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
);

?>

<section class="kn-latest-news" id="latest-news">

    <div class="kn-latest-news-container">

        <!-- TIÊU ĐỀ -->
        <div class="kn-latest-news-heading">

            <div>

                <span class="kn-latest-news-tag">
                    KN247 UPDATES
                </span>

                <h2>Tin tức &amp; Bài viết</h2>

                <p>
                    Cập nhật thông tin, xu hướng
                    và kiến thức chuyên sâu về logistics.
                </p>

            </div>

            <a
                href="/kn247/public/index.php?page=kn247-news"
                class="kn-latest-news-more">

                Xem tất cả →

            </a>

        </div>


        <!-- DANH SÁCH BÀI VIẾT -->
        <?php if (!empty($knLatestNews)): ?>

            <div class="kn-latest-news-grid">

                <?php foreach ($knLatestNews as $news): ?>

                    <article class="kn-latest-news-card <?= empty($news['cover_image'])
                        ? 'kn-latest-news-card--no-cover'
                        : '' ?>">

                        <!-- ẢNH ĐẠI DIỆN -->
                        <?php if (!empty($news['cover_image'])): ?>

                            <img
                                class="kn-latest-news-cover"
                                src="/kn247/public/<?= $knNewsEscape($news['cover_image']) ?>"
                                alt="<?= $knNewsEscape($news['title']) ?>"
                                loading="lazy">

                        <?php endif; ?>


                        <!-- NỘI DUNG -->
                        <div class="kn-latest-news-card-content">

                            <span class="kn-latest-news-category">

                                <?= ($news['category'] ?? '') === 'news'
                                    ? 'Tin tức'
                                    : 'Bài viết' ?>

                            </span>

                            <h3>
                                <?= $knNewsEscape($news['title']) ?>
                            </h3>

                            <p>
                                <?= $knNewsEscape(
                                    $news['excerpt']
                                    ?: 'Cập nhật mới từ KN247 Logistics.'
                                ) ?>
                            </p>


                            <!-- NGÀY ĐĂNG -->
                            <div class="kn-latest-news-footer">

                                <span class="kn-latest-news-date">

                                    <?php
                                    $date = $news['published_at']
                                        ?: $news['created_at'];

                                    echo $knNewsEscape(
                                        date('d/m/Y', strtotime($date))
                                    );
                                    ?>

                                </span>

                                <a href="/kn247/public/index.php?page=kn247-news&amp;id=<?= (int)$news['id'] ?>">

                                    Xem thêm →

                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="kn-latest-news-empty">

                Chưa có bài viết được xuất bản.

            </div>

        <?php endif; ?>

    </div>

</section>

<!-- KẾT THÚC SECTION 6 -->

<!-- KN247 FOOTER DÙNG CHUNG -->
<?php require __DIR__ . '/partials/site-footer.php'; ?>

<!-- KN247 SMART TRACKING -->
<script src="/kn247/public/js/smart-tracking.js?v=5" defer></script>


</body>
</html>