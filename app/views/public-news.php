<?php

$h = static fn($value) =>
    htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );

$newsBase = '/kn247/public/index.php?page=kn247-news';

$typeLabels = [
    'news' => 'Tin tức',
    'article' => 'Bài viết'
];

$formatDate = static function ($value): string {
    $time = strtotime((string)$value);

    return $time !== false
        ? date('d/m/Y H:i', $time)
        : 'Chưa xác định';
};

$pageTitle = $article
    ? $article['title']
    : 'Tin tức & Bài viết';

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        <?= $h($pageTitle) ?> | KN247 Logistics
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet">

      <!-- CSS CHUNG CỦA WEBSITE KN247 -->
<link rel="stylesheet"
      href="/kn247/public/css/hero.css?v=11">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f7fb;
            color: #0f172a;
            font-family: Arial, sans-serif;
            line-height: 1.7;
        }

        .kn-news-header {
            background: #101d3f;
            color: #fff;
        }

        .kn-news-nav {
            max-width: 1180px;
            margin: auto;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .kn-news-logo {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
        }

        .kn-news-logo span {
            color: #34d399;
        }

        .kn-news-nav-links {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .kn-news-nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
        }

        .kn-news-nav-links a:hover {
            color: #34d399;
        }

        .kn-news-hero {
            padding: 58px 20px 70px;
            text-align: center;
            background: #101d3f;
            color: #fff;
        }

        .kn-news-hero h1 {
            margin: 0 0 14px;
            font-size: clamp(28px, 4vw, 44px);
        }

        .kn-news-hero p {
            margin: 0;
            color: #a9bddb;
        }

        .kn-news-container {
            width: min(1180px, calc(100% - 32px));
            margin: 38px auto 70px;
        }

        .kn-news-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 28px;
        }

        .kn-news-filter a {
            padding: 10px 17px;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .kn-news-filter a.active {
            background: #0d9488;
            color: #fff;
            border-color: #0d9488;
        }

        .kn-news-grid {
            display: grid;
            grid-template-columns:
                repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .kn-news-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 25px;
            border-radius: 13px;
            background: #fff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 5px 20px
                rgba(15, 23, 42, .035);
        }

        .kn-news-type {
            display: inline-block;
            align-self: flex-start;
            padding: 5px 10px;
            border-radius: 6px;
            background: #ccfbf1;
            color: #0f766e;
            font-size: 11px;
            font-weight: 700;
        }

        .kn-news-card h2 {
            margin: 16px 0 10px;
            font-size: 19px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .kn-news-card p {
            color: #64748b;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .kn-news-card a {
            margin-top: auto;
            color: #0f766e;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .kn-news-date {
            margin-top: 14px;
            margin-bottom: 18px;
            font-size: 12px;
            color: #94a3b8;
        }

        .kn-news-detail {
            max-width: 870px;
            padding: 36px;
            margin: auto;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: #fff;
        }

        .kn-news-detail h1 {
            font-size: clamp(26px, 4vw, 36px);
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .kn-news-summary {
            color: #475569;
            font-size: 17px;
            font-weight: 500;
        }

        .kn-news-body {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
            font-size: 16px;
            line-height: 1.95;
            overflow-wrap: anywhere;
        }

        .kn-news-back {
            display: inline-block;
            margin-bottom: 22px;
            color: #0f766e;
            text-decoration: none;
            font-weight: 700;
        }

        .kn-news-pages {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-top: 32px;
        }

        .kn-news-pages a {
            padding: 9px 15px;
            background: #101d3f;
            color: #fff;
            border-radius: 7px;
            text-decoration: none;
        }

        .kn-news-empty {
            padding: 50px;
            text-align: center;
            background: white;
            border-radius: 12px;
            color: #64748b;
        }

        .kn-news-footer {
            padding: 25px;
            text-align: center;
            background: #101d3f;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 950px) {
            .kn-news-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .kn-news-grid {
                grid-template-columns: 1fr;
            }

            .kn-news-nav {
                flex-direction: column;
            }

            .kn-news-detail {
                padding: 22px;
            }
        }
        .kn-news-cover {
    display: block;
    width: 100%;
    height: 190px;
    margin-bottom: 15px;
    border-radius: 9px;
    object-fit: cover;
}

.kn-news-detail-cover {
    display: block;
    width: 100%;
    max-height: 440px;
    margin: 20px 0;
    border-radius: 12px;
    object-fit: cover;
}

/* =========================================
   KN247 - PUBLIC NEWS UNIFIED STYLE
========================================= */

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #ffffff;
    color: #0f172a;
}

/* HEADER GIỐNG PHONG CÁCH TRANG CHỦ */

.kn-news-header {
    position: sticky;
    top: 0;
    z-index: 100;

    background: rgba(255, 255, 255, .92);
    backdrop-filter: blur(15px);

    border-bottom: 1px solid #e2e8f0;
    color: #0f172a;
}

.kn-news-nav {
    max-width: 1600px;
    min-height: 86px;
    padding: 16px 40px;
    margin: 0 auto;
}

.kn-news-logo {
    color: #101d3f;
    font-size: 29px;
    font-weight: 800;
    letter-spacing: -1px;
}

.kn-news-logo span {
    color: #0d9488;
}

.kn-news-nav-links {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;

    padding: 7px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 40px;
}

.kn-news-nav-links a {
    padding: 10px 13px;

    color: #475569;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;

    border-radius: 30px;
    transition: .2s ease;
}

.kn-news-nav-links a:hover,
.kn-news-nav-links a.active {
    color: #0f766e;
    background: #ccfbf1;
}

/* PHẦN GIỚI THIỆU TIN TỨC */

.kn-news-hero {
    padding: 85px 24px 60px;

    background: #ffffff;
    color: #101d3f;
    text-align: center;
}

.kn-news-hero h1 {
    font-size: clamp(32px, 4vw, 48px);
    font-weight: 800;
    letter-spacing: -1.5px;
    line-height: 1.25;
}

.kn-news-hero p {
    max-width: 760px;
    margin: 18px auto 0;
    color: #64748b;
    font-size: 15px;
}

/* KHUNG DANH SÁCH */

.kn-news-container {
    width: min(1180px, calc(100% - 40px));
    margin: 0 auto 90px;
}

.kn-news-filter {
    margin: 0 0 32px;
}

/* THẺ BÀI VIẾT CÓ ẢNH LỚN PHÍA TRÊN */

.kn-news-card {
    padding: 0;
    overflow: hidden;

    border: 1px solid #e2e8f0;
    border-radius: 12px;

    background: #ffffff;
    box-shadow: 0 8px 25px rgba(15, 23, 42, .045);

    transition: transform .2s ease,
                box-shadow .2s ease;
}

.kn-news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 35px rgba(15, 23, 42, .09);
}

.kn-news-cover {
    display: block;
    width: 100%;
    height: 230px;
    margin: 0;

    object-fit: cover;
    border-radius: 0;
}

/* ẢNH MINH HỌA NẾU BÀI CHƯA CÓ ẢNH ĐẠI DIỆN */

.kn-news-card--no-cover::before {
    content: "KN247 LOGISTICS";

    display: flex;
    align-items: center;
    justify-content: center;

    height: 230px;

    background: linear-gradient(
        135deg,
        #101d3f,
        #0f766e
    );

    color: #ffffff;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: 2px;
}

.kn-news-card .kn-news-type {
    margin: 22px 23px 0;
}

.kn-news-card h2 {
    margin: 16px 23px 12px;

    font-size: 19px;
    font-weight: 700;
    line-height: 1.5;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    line-clamp: 2;

    overflow: hidden;
}

.kn-news-card p {
    margin: 0 23px 20px;

    color: #64748b;
    font-size: 13px;
    line-height: 1.8;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    line-clamp: 3;

    overflow: hidden;
}

.kn-news-card .kn-news-date {
    margin: auto 23px 16px;
    padding-top: 28px;
}

.kn-news-card > a {
    margin: 0 23px 24px;
    color: #0d9488;
    font-weight: 700;
}

/* CHI TIẾT BÀI VIẾT */

.kn-news-detail {
    max-width: 950px;
    border-radius: 14px;
}

.kn-news-detail h1 {
    color: #101d3f;
}

.kn-news-detail-cover {
    width: 100%;
    max-height: 460px;
    object-fit: cover;
    border-radius: 10px;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .kn-news-nav {
        padding: 16px 24px;
    }

    .kn-news-nav-links {
        gap: 2px;
    }

    .kn-news-nav-links a {
        padding: 8px;
        font-size: 11px;
    }
}

@media (max-width: 600px) {
    .kn-news-nav {
        padding: 16px;
    }

    .kn-news-hero {
        padding: 55px 20px 40px;
    }

    .kn-news-container {
        width: calc(100% - 32px);
    }

    .kn-news-cover,
    .kn-news-card--no-cover::before {
        height: 200px;
    }
}
/* Chừa chỗ cho header cố định */
body {
    padding-top: 100px;
}

/* Không áp dụng kiểu menu chính cho phân trang tin tức */
.kn-news-pages {
    position: static;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    width: auto;
    padding: 0;
    background: transparent;
    border: none;
    border-radius: 0;
    box-shadow: none;
}

.kn-news-pages a {
    text-transform: none;
    letter-spacing: normal;
}

/* Thu gọn khoảng trống phía trên danh sách */
.kn-news-hero {
    padding: 55px 24px 45px;
}
/* Header chiếm hai hàng trên màn hình nhỏ */

@media (max-width: 1200px) {
    body {
        padding-top: 155px;
    }
}

@media (max-width: 600px) {
    body {
        padding-top: 150px;
    }
}
</style>
</head>
<body>
<!-- HEADER KN247 DÙNG CHUNG -->

<?php require __DIR__ . '/partials/site-header.php'; ?>


<?php if ($article): ?>

    <!-- ===============================
         TRANG CHI TIẾT BÀI VIẾT
    ================================ -->

    <main class="kn-news-container">

        <article class="kn-news-detail">

            <a class="kn-news-back"
               href="<?= $newsBase ?>">
                ← Quay lại Tin tức
            </a>

            <div>
                <span class="kn-news-type">
                    <?= $h(
                        $typeLabels[$article['category']]
                        ?? 'Nội dung'
                    ) ?>
                </span>
            </div>

            <h1><?= $h($article['title']) ?></h1>
            <?php if (!empty($article['cover_image'])): ?>

                <img
                    class="kn-news-detail-cover"
                    src="/kn247/public/<?= $h($article['cover_image']) ?>"
                    alt="<?= $h($article['title']) ?>">

            <?php endif; ?>

            <p class="kn-news-date">
                Đăng ngày
                <?= $h($formatDate(
                    $article['published_at']
                    ?: $article['created_at']
                )) ?>
            </p>

            <?php if (!empty($article['excerpt'])): ?>

                <p class="kn-news-summary">
                    <?= $h($article['excerpt']) ?>
                </p>

            <?php endif; ?>

            <div class="kn-news-body">

                <?= nl2br(
                    $h($article['body']),
                    false
                ) ?>

            </div>

        </article>

    </main>


<?php else: ?>

    <!-- ===============================
         TRANG DANH SÁCH TIN TỨC
    ================================ -->

    <section class="kn-news-hero">

        <h1>Tin tức &amp; Bài viết</h1>

        <p>
            Cập nhật thông tin, hoạt động
            và kiến thức logistics từ KN247.
        </p>

    </section>


    <main class="kn-news-container">

        <!-- BỘ LỌC -->

        <div class="kn-news-filter">

            <a href="<?= $newsBase ?>"
               class="<?= $category === 'all'
                   ? 'active' : '' ?>">
                Tất cả
            </a>

            <a href="<?= $newsBase ?>&amp;category=news"
               class="<?= $category === 'news'
                   ? 'active' : '' ?>">
                Tin tức
            </a>

            <a href="<?= $newsBase ?>&amp;category=article"
               class="<?= $category === 'article'
                   ? 'active' : '' ?>">
                Bài viết
            </a>

        </div>


        <?php if (!empty($posts)): ?>

            <div class="kn-news-grid">

                <?php foreach ($posts as $post): ?>

                    <article class="kn-news-card <?= empty($post['cover_image'])
    ? 'kn-news-card--no-cover'
    : '' ?>">
                        <?php if (!empty($post['cover_image'])): ?>

                    <img
                        class="kn-news-cover"
                        src="/kn247/public/<?= $h($post['cover_image']) ?>"
                        alt="<?= $h($post['title']) ?>"
                        loading="lazy">

                <?php endif; ?>

                        <span class="kn-news-type">

                            <?= $h(
                                $typeLabels[$post['category']]
                                ?? 'Nội dung'
                            ) ?>

                        </span>

                        <h2>
                            <?= $h($post['title']) ?>
                        </h2>

                        <p>

                            <?= $h(
                                $post['excerpt']
                                ?: (
                                    function_exists('mb_substr')
                                        ? mb_substr(
                                            $post['title'],
                                            0,
                                            140,
                                            'UTF-8'
                                        )
                                        : $post['title']
                                )
                            ) ?>

                        </p>

                        <div class="kn-news-date">

                            <?= $h($formatDate(
                                $post['published_at']
                                ?: $post['created_at']
                            )) ?>

                        </div>

                        <a href="<?= $newsBase ?>&amp;id=<?= (int)$post['id'] ?>">

                            Đọc bài viết →

                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="kn-news-empty">
                Chưa có bài viết đã xuất bản.
            </div>

        <?php endif; ?>


        <!-- PHÂN TRANG -->

        <?php if ($totalPages > 1): ?>

            <div class="kn-news-pages"
     role="navigation"
     aria-label="Phân trang tin tức">

                <?php if ($pageNumber > 1): ?>

                    <a href="<?= $newsBase ?>&amp;category=<?= $h($category) ?>&amp;p=<?= $pageNumber - 1 ?>">
                        ← Trước
                    </a>

                <?php endif; ?>

                <span>
                    Trang <?= $pageNumber ?>/<?= $totalPages ?>
                </span>

                <?php if ($pageNumber < $totalPages): ?>

                    <a href="<?= $newsBase ?>&amp;category=<?= $h($category) ?>&amp;p=<?= $pageNumber + 1 ?>">
                        Tiếp →
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </main>

<?php endif; ?>

<!-- KN247 FOOTER DÙNG CHUNG -->
<?php require __DIR__ . '/partials/site-footer.php'; ?>

</body>
</html>
