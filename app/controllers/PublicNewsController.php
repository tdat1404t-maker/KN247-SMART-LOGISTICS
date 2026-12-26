
<?php

function showPublicKn247News(PDO $pdo): void
{
    $article = null;
    $posts = [];
    $category = 'all';
    $pageNumber = 1;
    $totalPages = 1;

    // =====================================
    // 1. XEM CHI TIẾT MỘT BÀI VIẾT
    // =====================================

    if (isset($_GET['id'])) {

        $rawId = $_GET['id'];

        if (
            !is_string($rawId) ||
            !ctype_digit($rawId) ||
            (int)$rawId < 1
        ) {
            http_response_code(404);
            exit('Bài viết không tồn tại.');
        }

        $stmt = $pdo->prepare(
            "SELECT
                id,
                category,
                title,
                excerpt,
                cover_image,
                body,
                created_at,
                published_at

             FROM kn247_posts

             WHERE id = ?
               AND status = 'published'

             LIMIT 1"
        );

        $stmt->execute([(int)$rawId]);

        $article = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$article) {
            http_response_code(404);
            exit('Bài viết không tồn tại hoặc chưa xuất bản.');
        }

    } else {

        // =====================================
        // 2. LỌC TIN TỨC / BÀI VIẾT
        // =====================================

        $rawCategory = $_GET['category'] ?? 'all';

        if (
            is_string($rawCategory) &&
            in_array(
                $rawCategory,
                ['all', 'news', 'article'],
                true
            )
        ) {
            $category = $rawCategory;
        }

        $where = "status = 'published'";
        $params = [];

        if ($category !== 'all') {
            $where .= " AND category = :category";
            $params[':category'] = $category;
        }

        // =====================================
        // 3. PHÂN TRANG
        // =====================================

        $rawPage = $_GET['p'] ?? '1';

        $pageNumber = (
            is_string($rawPage) &&
            ctype_digit($rawPage)
        )
            ? max(1, min(100000, (int)$rawPage))
            : 1;

        $pageSize = 9;

        $countStmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM kn247_posts
             WHERE $where"
        );

        $countStmt->execute($params);

        $total = (int)$countStmt->fetchColumn();

        $totalPages = max(
            1,
            (int)ceil($total / $pageSize)
        );

        $pageNumber = min(
            $pageNumber,
            $totalPages
        );

        $offset = ($pageNumber - 1) * $pageSize;

        // =====================================
        // 4. LẤY DANH SÁCH CÔNG KHAI
        // =====================================

        $sql = "SELECT
                    id,
                    category,
                    title,
                    excerpt,
                    created_at,
                    published_at

                FROM kn247_posts

                WHERE $where

                ORDER BY
                    COALESCE(
                        published_at,
                        created_at
                    ) DESC,
                    id DESC

                LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);

        if ($category !== 'all') {
            $stmt->bindValue(
                ':category',
                $category,
                PDO::PARAM_STR
            );
        }

        $stmt->bindValue(
            ':limit',
            $pageSize,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':offset',
            $offset,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================
    // 5. HIỂN THỊ GIAO DIỆN
    // =====================================

    require __DIR__ . '/../views/public-news.php';
}
