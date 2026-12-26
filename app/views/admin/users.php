
<?php

$isAccountList = ($_GET['view'] ?? '') === 'list';

$adminPageTitle = $isAccountList
    ? 'Danh sách tài khoản'
    : 'Quản lý tài khoản';

$h = static fn($value) =>
    htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );

$accountListUrl =
    '/kn247/public/index.php?page=accounts&view=list';

$accountManageUrl =
    '/kn247/public/index.php?page=accounts';

require __DIR__ . '/layouts/start.php';

?>

<!-- TIÊU ĐỀ TRANG -->

<div class="kn-page-heading">

    <div>

        <h1><?= $h($adminPageTitle) ?></h1>

        <p>
            <?= $isAccountList
                ? 'Theo dõi thông tin tài khoản trong hệ thống KN247.'
                : 'Tạo tài khoản, quản lý trạng thái và phân quyền người dùng.' ?>
        </p>

    </div>

    <?php if ($isAccountList): ?>

        <a href="<?= $h($accountManageUrl) ?>"
           class="kn-btn kn-btn-primary">

            Quản lý tài khoản →

        </a>

    <?php else: ?>

        <a href="<?= $h($accountListUrl) ?>"
           class="kn-btn kn-btn-outline">

            ← Danh sách tài khoản

        </a>

    <?php endif; ?>

</div>

<!-- FORM TẠO TÀI KHOẢN -->

<?php if (!$isAccountList): ?>

    <?php if (!empty($error)): ?>

        <div class="kn-admin-notice error"
             role="alert">

            <?= $h($error) ?>

        </div>

    <?php endif; ?>


    <?php if (isset($_GET['created'])): ?>

        <div class="kn-admin-notice success"
             data-admin-flash
             role="status">

            Tạo tài khoản thành công!

        </div>

    <?php endif; ?>


    <?php if (isset($_GET['updated'])): ?>

        <div class="kn-admin-notice success"
             data-admin-flash
             role="status">

            Cập nhật tài khoản thành công!

        </div>

    <?php endif; ?>


  
<details class="kn-account-create"
         <?= !empty($error) ? 'open' : '' ?>>

    <!-- NÚT MỞ / ĐÓNG FORM -->

    <summary class="kn-account-create-toggle">

        <span class="kn-account-create-icon"></span>

        <span class="kn-account-label-open">
            Tạo tài khoản mới
        </span>

        <span class="kn-account-label-close">
            Đóng form tạo tài khoản
        </span>

        <span class="kn-account-arrow"></span>

    </summary>


    <!-- NỘI DUNG FORM -->

    <section class="kn-admin-card kn-card-narrow">

        <h2>Thông tin tài khoản mới</h2>


        <form action="/kn247/public/index.php?page=accounts"
              method="POST"
              class="kn-form-grid">

            <!-- CSRF TOKEN -->

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">


            <!-- HỌ VÀ TÊN -->

            <div class="kn-form-field">

                <label for="full_name">
                    Họ và tên *
                </label>

                <input type="text"
                       id="full_name"
                       name="full_name"
                       maxlength="100"
                       placeholder="Nhập họ và tên"
                       required>

            </div>


            <!-- EMAIL -->

            <div class="kn-form-field">

                <label for="email">
                    Email *
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       maxlength="150"
                       placeholder="Nhập địa chỉ email"
                       required>

            </div>


            <!-- MẬT KHẨU -->

            <div class="kn-form-field">

                <label for="password">
                    Mật khẩu *
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       minlength="12"
                       maxlength="72"
                       autocomplete="new-password"
                       placeholder="Nhập ít nhất 12 ký tự"
                       required>

                <p class="kn-field-hint">
                    Mật khẩu phải có ít nhất 12 ký tự.
                </p>

            </div>


            <!-- PHÂN QUYỀN -->

            <div class="kn-form-field">

                <label for="role">
                    Quyền tài khoản
                </label>

                <select name="role"
                        id="role"
                        required>

                    <option value="user">
                        User - Khách hàng
                    </option>

                    <?php if ($viewerRole === 'superadmin'): ?>

                        <option value="admin">
                            Admin - Quản trị viên
                        </option>

                    <?php endif; ?>

                </select>

            </div>


            <!-- CÁC NÚT THAO TÁC -->

            <div class="kn-form-actions">

                <button type="submit"
                        class="kn-btn kn-btn-primary">

                    + Tạo tài khoản

                </button>

                <button type="reset"
                        class="kn-btn kn-btn-outline">

                    Đặt lại

                </button>

            </div>

        </form>

    </section>

</details>

<?php endif; ?>

<!-- DANH SÁCH -->

<section class="kn-admin-card">

    <div class="kn-card-heading">

        <div>

            <h2>Danh sách tài khoản</h2>

            <p class="kn-field-hint">

                <?= count($accounts) ?> tài khoản.
                Sắp xếp theo thời gian tạo.

            </p>

        </div>

    </div>


    <!-- TÌM KIẾM TÀI KHOẢN -->

    <form action="/kn247/public/index.php"
          method="GET"
          class="kn-account-search">

        <input type="hidden"
               name="page"
               value="accounts">

        <?php if ($isAccountList): ?>

            <input type="hidden"
                   name="view"
                   value="list">

        <?php endif; ?>


        <input type="search"
               name="q"
               placeholder="Tìm theo tên hoặc email..."
               aria-label="Tìm kiếm tài khoản"
               value="<?= $h($keyword ?? '') ?>">


        <button type="submit"
                class="kn-btn kn-btn-primary">

            Tìm kiếm

        </button>


        <a href="<?= $h(
            $isAccountList
                ? $accountListUrl
                : $accountManageUrl
        ) ?>"
           class="kn-btn kn-btn-outline">

            Xóa lọc

        </a>

    </form>


    <div class="kn-table-wrap">

        <table class="kn-admin-table kn-account-table">


                <table>

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Quyền</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <?php if (!$isAccountList): ?>

    <th>Thao tác</th>

<?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($accounts as $index => $user): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $user['full_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $user['email'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <span class="kn-pill <?= $user['role'] === 'admin'
    ? 'kn-role-admin'
    : 'kn-role-user' ?>">
                                    <?= htmlspecialchars(
                                        $user['role'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>
                            </td>

                            <td>

    <span class="kn-pill <?= (int)$user['is_active'] === 1
        ? 'available'
        : 'inactive' ?>">

        <?= (int)$user['is_active'] === 1
            ? 'Hoạt động'
            : 'Đã khóa' ?>

    </span>

</td>

                            <td>
                                <?= htmlspecialchars(
                                    $user['created_at'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            <?php if (!$isAccountList): ?>

    <td class="account-actions kn-account-actions">
                            

    <!-- KHÓA / MỞ KHÓA -->
    <form action="index.php?page=accounts"
          method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                $_SESSION['csrf_token'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <input
            type="hidden"
            name="action"
            value="toggle_status"
        >

        <input
            type="hidden"
            name="user_id"
            value="<?= (int)$user['id'] ?>"
        >

        <button
            type="submit"
            class="account-action-btn <?= (int)$user['is_active'] === 1 ? 'btn-lock' : 'btn-unlock' ?>"
            onclick="return confirm('Xác nhận thay đổi trạng thái tài khoản?')"
        >
            <?= (int)$user['is_active'] === 1
                ? 'Khóa'
                : 'Mở khóa' ?>
        </button>

    </form>

    <!-- CHỈ SUPERADMIN ĐƯỢC ĐỔI QUYỀN -->
    <?php if ($viewerRole === 'superadmin'): ?>

        <form action="index.php?page=accounts"
              method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['csrf_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <input
                type="hidden"
                name="action"
                value="toggle_role"
            >

            <input
                type="hidden"
                name="user_id"
                value="<?= (int)$user['id'] ?>"
            >

            <button
                type="submit"
                class="account-action-btn btn-role"
                onclick="return confirm('Xác nhận thay đổi quyền tài khoản?')"
            >
                <?= $user['role'] === 'user'
                    ? 'Cấp Admin'
                    : 'Thu hồi Admin' ?>
            </button>

        </form>

       <?php endif; ?>

</td>

<?php endif; ?>

</tr>

<?php endforeach; ?>

                    <?php if (empty($accounts)): ?>

                        <tr>
                            <td colspan="<?= $isAccountList ? 6 : 7 ?>"
    style="text-align:center;padding:30px;color:#64748b">
                                Chưa có tài khoản nào.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

</section>

<?php require __DIR__ . '/layouts/end.php'; ?>