
<?php

function showAdminContent(PDO $pdo): void
{
    // 1. Kiểm tra SuperAdmin từ database
    if (empty($_SESSION['user_id'])) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập.');
    }

    $auth = $pdo->prepare(
        "SELECT role, is_active
         FROM users
         WHERE id = ?
         LIMIT 1"
    );

    $auth->execute([(int)$_SESSION['user_id']]);
    $account = $auth->fetch(PDO::FETCH_ASSOC);

    if (
        !$account ||
        $account['role'] !== 'superadmin' ||
        (int)$account['is_active'] !== 1
    ) {
        http_response_code(403);
        exit('Chức năng chỉ dành cho SuperAdmin.');
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $tab = $_GET['tab'] ?? 'posts';
    $tab = in_array($tab, ['posts', 'media'], true)
        ? $tab
        : 'posts';

    $error = '';

    // Kiểm tra POST bị PHP từ chối vì vượt giới hạn
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    empty($_POST) &&
    empty($_FILES) &&
    (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0
) {
    http_response_code(413);

    exit(
        'Dữ liệu tải lên không được PHP tiếp nhận. '
        . 'File có thể vượt giới hạn post_max_size '
        . 'hoặc upload_max_filesize. '
        . 'Vui lòng kiểm tra dung lượng file.'
    );
}
    // 2. Xử lý POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('CSRF token không hợp lệ.');
        }

        $action = $_POST['content_action'] ?? '';

        try {

            // =================================
            // TẠO HOẶC CHỈNH SỬA BÀI VIẾT
            // =================================

            if ($action === 'save_post' && $tab === 'posts') {

                $get = static function (string $key): string {
                    $value = $_POST[$key] ?? '';
                    return is_string($value)
                        ? trim($value)
                        : '';
                };

                $id = (int)$get('post_id');
                $category = $get('category');
                $title = $get('title');
                $excerpt = $get('excerpt');
                $body = $get('body');
                $status = $get('status');

                if (
                    !in_array(
                        $category,
                        ['news', 'article'],
                        true
                    ) ||
                    !in_array(
                        $status,
                        ['draft', 'published'],
                        true
                    )
                ) {
                    throw new RuntimeException(
                        'Loại bài viết hoặc trạng thái không hợp lệ.'
                    );
                }

                if ($title === '' || $body === '') {
                    throw new RuntimeException(
                        'Vui lòng nhập tiêu đề và nội dung bài viết.'
                    );
                }

                $length = static function (string $value): int {
                    return function_exists('mb_strlen')
                        ? mb_strlen($value, 'UTF-8')
                        : strlen($value);
                };

                if (
                    $length($title) > 180 ||
                    $length($excerpt) > 400
                ) {
                    throw new RuntimeException(
                        'Tiêu đề hoặc mô tả quá dài.'
                    );
                }

                if ($id > 0) {

                    $check = $pdo->prepare(
                        "SELECT *
                         FROM kn247_posts
                         WHERE id = ?
                         LIMIT 1"
                    );

                    $check->execute([$id]);
                    $current = $check->fetch(PDO::FETCH_ASSOC);

                    if (!$current) {
                        throw new RuntimeException(
                            'Không tìm thấy bài viết.'
                        );
                    }

                    // Không có thay đổi thì không hiện thông báo
                    $changed =
                        $current['category'] !== $category ||
                        $current['title'] !== $title ||
                        (string)$current['excerpt'] !== $excerpt ||
                        $current['body'] !== $body ||
                        $current['status'] !== $status;

                    if (!$changed) {
                        header(
                            'Location: /kn247/public/index.php'
                            . '?page=admin-content&tab=posts'
                            . '&edit=' . $id
                        );
                        exit;
                    }

                    $stmt = $pdo->prepare(
                        "UPDATE kn247_posts
                         SET category = ?,
                             title = ?,
                             excerpt = ?,
                             body = ?,
                             status = ?,
                             published_at =
                                CASE WHEN ? = 'published'
                                    THEN COALESCE(
                                        published_at,
                                        NOW()
                                    )
                                    ELSE NULL
                                END
                         WHERE id = ?"
                    );

                    $stmt->execute([
                        $category,
                        $title,
                        $excerpt,
                        $body,
                        $status,
                        $status,
                        $id
                    ]);

                    $_SESSION['content_flash'] =
                        'Đã cập nhật bài viết.';

                } else {

                    $stmt = $pdo->prepare(
                        "INSERT INTO kn247_posts
                         (
                             category,
                             title,
                             excerpt,
                             body,
                             status,
                             author_id,
                             published_at
                         )
                         VALUES (
                             ?, ?, ?, ?, ?, ?,
                             CASE WHEN ? = 'published'
                                 THEN NOW()
                                 ELSE NULL
                             END
                         )"
                    );

                    $stmt->execute([
                        $category,
                        $title,
                        $excerpt,
                        $body,
                        $status,
                        (int)$_SESSION['user_id'],
                        $status
                    ]);

                    $_SESSION['content_flash'] =
                        'Đã tạo bài viết thành công.';
                }

                header(
                    'Location: /kn247/public/index.php'
                    . '?page=admin-content&tab=posts'
                );
                exit;
            }

            // =================================
            // TẢI ẢNH HOẶC VIDEO MỚI
            // =================================

elseif (
    $action === 'upload_post_cover' &&
    $tab === 'posts'
) {

    $rawId = $_POST['post_id'] ?? '';

    if (
        !is_string($rawId) ||
        !ctype_digit($rawId) ||
        (int)$rawId <= 0
    ) {
        throw new RuntimeException(
            'Mã bài viết không hợp lệ.'
        );
    }

    $postId = (int)$rawId;

    // Kiểm tra bài viết tồn tại
    $check = $pdo->prepare(
        "SELECT id
         FROM kn247_posts
         WHERE id = ?
         LIMIT 1"
    );

    $check->execute([$postId]);

    if (!$check->fetchColumn()) {
        throw new RuntimeException(
            'Không tìm thấy bài viết.'
        );
    }

    // Kiểm tra file
    $file = $_FILES['cover_image'] ?? null;

    if (
        !is_array($file) ||
        ($file['error'] ?? UPLOAD_ERR_NO_FILE)
            !== UPLOAD_ERR_OK
    ) {
        throw new RuntimeException(
            'Vui lòng chọn ảnh đại diện hợp lệ.'
        );
    }

    if (
        !is_int($file['size']) ||
        $file['size'] <= 0 ||
        $file['size'] > 10 * 1024 * 1024 ||
        !is_uploaded_file($file['tmp_name'])
    ) {
        throw new RuntimeException(
            'Ảnh phải có kích thước tối đa 10 MB.'
        );
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file(
        $file['tmp_name']
    );

    if (
        !is_string($mime) ||
        !isset($allowed[$mime]) ||
        getimagesize($file['tmp_name']) === false
    ) {
        throw new RuntimeException(
            'Chỉ hỗ trợ ảnh JPG, PNG và WebP.'
        );
    }

    // Thư mục lưu ảnh
    $directory = dirname(__DIR__, 3)
        . '/public/uploads/posts';

    if (
        !is_dir($directory) &&
        !mkdir($directory, 0755, true) &&
        !is_dir($directory)
    ) {
        throw new RuntimeException(
            'Không thể tạo thư mục ảnh bài viết.'
        );
    }

    // Tên ảnh ngẫu nhiên
    $filename = bin2hex(random_bytes(16))
        . '.' . $allowed[$mime];

    $absolute = $directory . '/' . $filename;

    if (!move_uploaded_file(
        $file['tmp_name'],
        $absolute
    )) {
        throw new RuntimeException(
            'Không thể lưu ảnh đại diện.'
        );
    }

    $relative = 'uploads/posts/' . $filename;

    try {

        $stmt = $pdo->prepare(
            "UPDATE kn247_posts
             SET cover_image = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $relative,
            $postId
        ]);

    } catch (Throwable $e) {

        // Không để lại ảnh thừa nếu SQL thất bại
        @unlink($absolute);

        throw $e;
    }

    $_SESSION['content_flash'] =
        'Đã cập nhật ảnh đại diện bài viết.';

    header(
        'Location: /kn247/public/index.php'
        . '?page=admin-content&tab=posts'
        . '&edit=' . $postId
    );

    exit;
}

            elseif (
                $action === 'upload_media' &&
                $tab === 'media'
            ) {

                $slot = $_POST['slot'] ?? '';

                $slots = [
                    'home_hero_video' => 'video',
                    'home_hero_image' => 'image',
                    'login_bg_video' => 'video',
                    'login_bg_image' => 'image'
                ];

                if (
                    !is_string($slot) ||
                    !isset($slots[$slot])
                ) {
                    throw new RuntimeException(
                        'Vị trí ảnh/video không hợp lệ.'
                    );
                }

                $file = $_FILES['media_file'] ?? null;

                if (
                    !is_array($file) ||
                    ($file['error'] ?? UPLOAD_ERR_NO_FILE)
                        !== UPLOAD_ERR_OK
                ) {
                    throw new RuntimeException(
                        'Tải file thất bại. '
                        . 'Hãy kiểm tra kích thước file '
                        . 'và cấu hình PHP.'
                    );
                }

                $kind = $slots[$slot];

                $limit = $kind === 'video'
                 ? 80 * 1024 * 1024
                 : 10 * 1024 * 1024;

                if (
                    !is_int($file['size']) ||
                    $file['size'] <= 0 ||
                    $file['size'] > $limit ||
                    !is_uploaded_file($file['tmp_name'])
                ) {
                    throw new RuntimeException(
                        'File không hợp lệ hoặc vượt giới hạn.'
                    );
                }

                $allowed = $kind === 'video'
                    ? [
                        'video/mp4' => 'mp4',
                        'video/webm' => 'webm'
                    ]
                    : [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                if (
                    !is_string($mime) ||
                    !isset($allowed[$mime])
                ) {
                    throw new RuntimeException(
                        'Định dạng file không được hỗ trợ.'
                    );
                }

                if (
                    $kind === 'image' &&
                    getimagesize($file['tmp_name']) === false
                ) {
                    throw new RuntimeException(
                        'File ảnh không hợp lệ.'
                    );
                }

                // Thư mục lưu ảnh/video
                $uploadDir = dirname(__DIR__, 3)
                    . '/public/uploads/site';

                if (
                    !is_dir($uploadDir) &&
                    !mkdir($uploadDir, 0755, true) &&
                    !is_dir($uploadDir)
                ) {
                    throw new RuntimeException(
                        'Không thể tạo thư mục upload.'
                    );
                }

                // Tên file ngẫu nhiên, không dùng tên gốc
                $filename = bin2hex(random_bytes(16))
                    . '.'
                    . $allowed[$mime];

                $absolutePath = $uploadDir . '/' . $filename;

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $absolutePath
                )) {
                    throw new RuntimeException(
                        'Không thể lưu file đã tải lên.'
                    );
                }

                $relativePath =
                    'uploads/site/' . $filename;

                $stmt = $pdo->prepare(
                    "INSERT INTO kn247_site_media
                     (
                         slot,
                         file_path,
                         mime_type,
                         updated_by
                     )
                     VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE
                         file_path = VALUES(file_path),
                         mime_type = VALUES(mime_type),
                         updated_by = VALUES(updated_by),
                         updated_at = CURRENT_TIMESTAMP"
                );

                $stmt->execute([
                    $slot,
                    $relativePath,
                    $mime,
                    (int)$_SESSION['user_id']
                ]);

/* =========================================
   KN247 - CHỈ GIỮ MỘT LOẠI NỀN
========================================= */

// Từng vị trí và lựa chọn đối lập
$oppositeSlots = [
    'home_hero_video' => 'home_hero_image',
    'home_hero_image' => 'home_hero_video',

    'login_bg_video'  => 'login_bg_image',
    'login_bg_image'  => 'login_bg_video',
];

// $slot là vị trí vừa được upload thành công
if (isset($oppositeSlots[$slot])) {

    $deleteStmt = $pdo->prepare(
        "DELETE FROM kn247_site_media
         WHERE slot = ?"
    );

    $deleteStmt->execute([
        $oppositeSlots[$slot]
    ]);

}


                $_SESSION['content_flash'] =
                    'Đã cập nhật ảnh/video thành công.';

                header(
                    'Location: /kn247/public/index.php'
                    . '?page=admin-content&tab=media'
                );
                exit;

            } else {

                throw new RuntimeException(
                    'Thao tác không hợp lệ.'
                );
            }

        } catch (Throwable $e) {

            if ($e instanceof RuntimeException) {
                $error = $e->getMessage();
            } else {
                error_log(
                    'KN247 Content: ' . $e->getMessage()
                );
                $error = 'Không thể lưu dữ liệu.';
            }
        }
    }

    // 3. Đọc thông báo một lần
    $flash = $_SESSION['content_flash'] ?? '';
    unset($_SESSION['content_flash']);

    // 4. Lấy danh sách bài viết
    $posts = $pdo->query(
        "SELECT id, category, title, status, cover_image,
                created_at, published_at
         FROM kn247_posts
         ORDER BY created_at DESC, id DESC"
    )->fetchAll(PDO::FETCH_ASSOC);

    // 5. Lấy ảnh/video đang sử dụng
    $mediaRows = $pdo->query(
        "SELECT slot, file_path, mime_type
         FROM kn247_site_media"
    )->fetchAll(PDO::FETCH_ASSOC);

    $mediaMap = [];

    foreach ($mediaRows as $row) {
        $mediaMap[$row['slot']] = $row;
    }

    // 6. Bài đang được chỉnh sửa
    $editPost = null;
    $editId = filter_var(
        $_GET['edit'] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($tab === 'posts' && $editId) {
        $stmt = $pdo->prepare(
            "SELECT *
             FROM kn247_posts
             WHERE id = ?
             LIMIT 1"
        );

        $stmt->execute([$editId]);
        $editPost = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Giữ dữ liệu khi lưu bài viết thất bại
    $postForm = (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        ($_POST['content_action'] ?? '') === 'save_post'
    )
        ? $_POST
        : ($editPost ?: []);

    require __DIR__ . '/../../views/admin/content.php';
}
