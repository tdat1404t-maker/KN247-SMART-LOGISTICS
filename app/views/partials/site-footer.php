
<?php
$knFooterBase = '/kn247/public/index.php';
?>

<!-- =====================================
     KN247 - SHARED WEBSITE FOOTER
===================================== -->

<footer class="kn247-site-footer">

    <div class="kn247-footer-container">

        <div class="kn247-footer-grid">

            <!-- GIỚI THIỆU -->
            <div class="kn247-footer-brand">

                <a href="<?= $knFooterBase ?>"
                   class="kn247-footer-logo">

                    <span class="kn247-footer-logo-icon"></span>

                    KN<span>247</span>

                </a>

                <p>
                    KN247 Logistics cung cấp nền tảng
                    mô phỏng quản lý vận chuyển,
                    giao nhận và tra cứu vận đơn
                    trên một hệ thống thống nhất.
                </p>

                <span class="kn247-footer-tag">
                    SMART LOGISTICS
                </span>

            </div>


            <!-- KHÁM PHÁ -->
            <div class="kn247-footer-column">

                <h3>Khám phá</h3>

                <a href="<?= $knFooterBase ?>#about">
                    Về chúng tôi
                </a>

                <a href="<?= $knFooterBase ?>#services">
                    Dịch vụ vận chuyển
                </a>

                <a href="<?= $knFooterBase ?>#industries">
                    Ngành nghề
                </a>

                <a href="<?= $knFooterBase ?>?page=kn247-news">
                    Tin tức &amp; Bài viết
                </a>

            </div>


            <!-- TIỆN ÍCH -->
            <div class="kn247-footer-column">

                <h3>Tiện ích</h3>

                <a href="<?= $knFooterBase ?>#tracking">
                    Tra cứu vận đơn
                </a>

                <?php if (!empty($_SESSION['user_id'])): ?>

                    <a href="<?= $knFooterBase ?>?page=create-shipment">
                        Đặt gửi hàng
                    </a>

                    <a href="<?= $knFooterBase ?>?page=my-shipments">
                        Vận đơn của tôi
                    </a>

                <?php else: ?>

                    <a href="<?= $knFooterBase ?>?page=login">
                        Đăng nhập
                    </a>

                    <a href="<?= $knFooterBase ?>?page=register">
                        Đăng ký tài khoản
                    </a>

                <?php endif; ?>

            </div>


            <!-- THÔNG TIN -->
            <div class="kn247-footer-column">

                <h3>Về KN247</h3>

                <p>
                    Hệ thống được phát triển
                    nhằm mô phỏng quy trình
                    đặt hàng, điều phối shipper
                    và theo dõi giao nhận.
                </p>

                <a href="<?= $knFooterBase ?>#tracking"
                   class="kn247-footer-cta">

                    Tra cứu ngay →

                </a>

            </div>

        </div>


        <!-- DÒNG BẢN QUYỀN -->
        <div class="kn247-footer-bottom">

            <p>
                © <?= date('Y') ?> KN247 Logistics.
                All rights reserved.
            </p>

            <p>
                Dự án học tập và trình diễn.
            </p>

        </div>

    </div>

</footer>
