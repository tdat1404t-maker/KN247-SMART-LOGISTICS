
<?php

$h = static fn($value) =>
    htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');

$adminPageTitle = $tab === 'posts'
    ? 'Tin tức & Bài viết'
    : 'Hình ảnh & Video';

$mediaSlots = [
    'home_hero_video' => [
        'label' => 'Video trang chủ',
        'kind' => 'video'
    ],
    'home_hero_image' => [
        'label' => 'Hình nền trang chủ',
        'kind' => 'image'
    ],
    'login_bg_video' => [
        'label' => 'Video trang đăng nhập',
        'kind' => 'video'
    ],
    'login_bg_image' => [
        'label' => 'Hình nền đăng nhập',
        'kind' => 'image'
    ]
];

require __DIR__ . '/layouts/start.php';

?>

<div class="kn-page-heading">

    <div>
        <h1><?= $h($adminPageTitle) ?></h1>

        <p>
            Quản lý nội dung và tài nguyên
            hiển thị trên website KN247.
        </p>
    </div>

    <a href="/kn247/public/index.php?page=superadmin-settings"
       class="kn-btn kn-btn-outline">
        ← Cài đặt hệ thống
    </a>

</div>


<?php if ($flash !== ''): ?>

    <div class="kn-admin-notice success"
         data-admin-flash
         role="status">

        ✓ <?= $h($flash) ?>

    </div>

<?php endif; ?>


<?php if ($error !== ''): ?>

    <div class="kn-admin-notice error" role="alert">
        <?= $h($error) ?>
    </div>

<?php endif; ?>


<?php if ($tab === 'posts'): ?>

    <!-- =============================
         FORM BÀI VIẾT / TIN TỨC
    ============================== -->

    <section class="kn-admin-card">

        <h2>
            <?= !empty($postForm['id'])
                || !empty($postForm['post_id'])
                    ? 'Chỉnh sửa bài viết'
                    : 'Đăng nội dung mới' ?>
        </h2>

        <form method="POST"
              action="/kn247/public/index.php?page=admin-content&amp;tab=posts"
              class="kn-form-grid">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token']) ?>">

            <input type="hidden"
                   name="content_action"
                   value="save_post">

            <input type="hidden"
                   name="post_id"
                   value="<?= (int)(
                       $postForm['post_id']
                       ?? $postForm['id']
                       ?? 0
                   ) ?>">


            <div class="kn-form-field">

                <label for="category">Loại nội dung</label>

                <select name="category" id="category">

                    <option value="news"
                        <?= ($postForm['category'] ?? 'news')
                            === 'news' ? 'selected' : '' ?>>
                        Tin tức
                    </option>

                    <option value="article"
                        <?= ($postForm['category'] ?? '')
                            === 'article' ? 'selected' : '' ?>>
                        Bài viết
                    </option>

                </select>

            </div>


            <div class="kn-form-field">

                <label for="status">Trạng thái</label>

                <select name="status" id="status">

                    <option value="draft"
                        <?= ($postForm['status'] ?? 'draft')
                            === 'draft' ? 'selected' : '' ?>>
                        Lưu nháp
                    </option>

                    <option value="published"
                        <?= ($postForm['status'] ?? '')
                            === 'published' ? 'selected' : '' ?>>
                        Xuất bản
                    </option>

                </select>

            </div>


            <div class="kn-form-field kn-form-full">

                <label for="title">Tiêu đề *</label>

                <input type="text"
                       id="title"
                       name="title"
                       maxlength="180"
                       value="<?= $h($postForm['title'] ?? '') ?>"
                       placeholder="Nhập tiêu đề bài viết"
                       required>

            </div>


            <div class="kn-form-field kn-form-full">

                <label for="excerpt">Mô tả ngắn</label>

                <textarea id="excerpt"
                          name="excerpt"
                          rows="3"
                          maxlength="400"
                          placeholder="Mô tả tóm tắt nội dung"><?= $h($postForm['excerpt'] ?? '') ?></textarea>

            </div>


            <div class="kn-form-field kn-form-full">

                <label for="body">Nội dung *</label>

                <textarea id="body"
                          name="body"
                          rows="12"
                          placeholder="Nhập nội dung bài viết..."
                          required><?= $h($postForm['body'] ?? '') ?></textarea>

                <p class="kn-field-hint">
                    Phiên bản đầu sử dụng văn bản thuần.
                    Chúng ta sẽ bổ sung chèn ảnh và
                    trình soạn thảo định dạng sau.
                </p>

            </div>


            <div class="kn-form-actions">

                <button type="submit"
                        class="kn-btn kn-btn-primary">
                    Lưu nội dung
                </button>

                <a href="/kn247/public/index.php?page=admin-content&amp;tab=posts"
                   class="kn-btn kn-btn-outline">
                    Tạo bài mới
                </a>

            </div>

        </form>

    </section>


    <!-- DANH SÁCH BÀI VIẾT -->
     <?php if (!empty($editPost['id'])): ?>

    <section class="kn-admin-card">

        <h2>Ảnh đại diện bài viết</h2>

        <?php if (!empty($editPost['cover_image'])): ?>

            <img
                src="/kn247/public/<?= $h($editPost['cover_image']) ?>"
                alt="Ảnh đại diện bài viết"
                style="display:block;max-width:320px;width:100%;
                       max-height:220px;object-fit:cover;
                       border-radius:10px;margin-bottom:20px;">

        <?php endif; ?>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="/kn247/public/index.php?page=admin-content&amp;tab=posts&amp;edit=<?= (int)$editPost['id'] ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token']) ?>">

            <input type="hidden"
                   name="content_action"
                   value="upload_post_cover">

            <input type="hidden"
                   name="post_id"
                   value="<?= (int)$editPost['id'] ?>">

            <div class="kn-form-field"
                 style="margin-bottom:16px;">

                <label for="cover_image">
                    Chọn ảnh JPG, PNG hoặc WebP
                </label>

                <input type="file"
                       id="cover_image"
                       name="cover_image"
                       accept=".jpg,.jpeg,.png,.webp"
                       required>

            </div>

            <button type="submit"
                    class="kn-btn kn-btn-primary">

                Cập nhật ảnh đại diện

            </button>

        </form>

    </section>

<?php endif; ?>

    <section class="kn-admin-card">

        <h2>Danh sách nội dung (<?= count($posts) ?>)</h2>

        <div class="kn-table-wrap">

            <table class="kn-admin-table">

                <thead>
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Loại</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($posts as $post): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= $h($post['title']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= $post['category'] === 'news'
                                    ? 'Tin tức'
                                    : 'Bài viết' ?>
                            </td>

                            <td>
                                <span class="kn-pill <?= $post['status'] === 'published'
                                    ? 'available'
                                    : 'busy' ?>">

                                    <?= $post['status'] === 'published'
                                        ? 'Đã xuất bản'
                                        : 'Bản nháp' ?>

                                </span>
                            </td>

                            <td>
                                <?= $h(date(
                                    'd/m/Y H:i',
                                    strtotime($post['created_at'])
                                )) ?>
                            </td>

                            <td>
                                <a class="kn-btn kn-btn-outline"
                                   href="/kn247/public/index.php?page=admin-content&amp;tab=posts&amp;edit=<?= (int)$post['id'] ?>">

                                    Chỉnh sửa

                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($posts)): ?>

                        <tr>
                            <td colspan="5"
                                style="text-align:center;padding:25px">

                                Chưa có bài viết nào.

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


<?php else: ?>


    <!-- =============================
         QUẢN LÝ HÌNH ẢNH & VIDEO
    ============================== -->

    <div class="kn-media-grid">

        <?php foreach ($mediaSlots as $slot => $info): ?>

            <?php

            $current = $mediaMap[$slot] ?? null;

            $url = $current
                ? '/kn247/public/' . ltrim(
                    $current['file_path'],
                    '/'
                )
                : null;

            $isVideo = $info['kind'] === 'video';

            ?>

            <section class="kn-admin-card">

                <h2><?= $h($info['label']) ?></h2>

                <p class="kn-field-hint">
                    <?= $isVideo
                        ? 'Hỗ trợ MP4, WebM. Tối đa 80 MB.'
                        : 'Hỗ trợ JPG, PNG, WebP. Tối đa 10 MB.' ?>
                </p>


                <?php if ($url !== null): ?>

                    <div class="kn-media-preview">

                        <?php if ($isVideo): ?>

                            <video controls muted
                                   playsinline
                                   preload="metadata">

                                <source
                                    src="<?= $h($url) ?>"
                                    type="<?= $h($current['mime_type']) ?>">

                            </video>

                        <?php else: ?>

                            <img src="<?= $h($url) ?>"
                                 alt="<?= $h($info['label']) ?>">

                        <?php endif; ?>

                    </div>

                    <p class="kn-field-hint">
                        Đang sử dụng:
                        <?= $h($current['file_path']) ?>
                    </p>

                <?php else: ?>

                    <div class="kn-media-empty">
                        Chưa tải lên tài nguyên mới
                    </div>

                <?php endif; ?>


                <form method="POST"
                      enctype="multipart/form-data"
                      action="/kn247/public/index.php?page=admin-content&amp;tab=media"
                      class="kn-media-upload">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= $h($_SESSION['csrf_token']) ?>">

                    <input type="hidden"
                           name="content_action"
                           value="upload_media">

                    <input type="hidden"
                           name="slot"
                           value="<?= $h($slot) ?>">


                    <label for="media_<?= $h($slot) ?>">
                        Chọn <?= $isVideo ? 'video' : 'hình ảnh' ?> mới
                    </label>

                    <input type="file"
                           id="media_<?= $h($slot) ?>"
                           name="media_file"
                           accept="<?= $isVideo
                               ? '.mp4,.webm'
                               : '.jpg,.jpeg,.png,.webp' ?>"
                           required>

                    <button type="submit"
                            class="kn-btn kn-btn-primary">

                        Tải lên và cập nhật

                    </button>

                </form>

            </section>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<?php require __DIR__ . '/layouts/end.php'; ?>
