
<?php

$h = static fn($v) =>
    htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

// Xác định giao diện đang mở
$isCreate = ($_GET['view'] ?? '') === 'create';

$adminPageTitle = $isCreate
    ? 'Thêm shipper'
    : 'Danh sách shipper';

$vehicleNames = [
    'motorbike' => 'Xe máy',
    'van' => 'Xe tải van',
    'truck' => 'Xe tải'
];

$statusNames = [
    'available' => 'Sẵn sàng',
    'busy' => 'Đang nhận đơn',
    'inactive' => 'Tạm ngừng'
];

$typeNames = [
    'internal' => 'Công ty',
    'external' => 'Thuê ngoài'
];

$shippers = $shippers ?? [];
$old = $old ?? [];
$error = $error ?? '';

// Thống kê shipper
$totalShippers = count($shippers);

$totalInternal = 0;
$totalExternal = 0;

foreach ($shippers as $item) {

    if (($item['shipper_type'] ?? '') === 'internal') {
        $totalInternal++;
    }

    if (($item['shipper_type'] ?? '') === 'external') {
        $totalExternal++;
    }
}

// Đọc thông báo một lần
$successMessage = $_SESSION['shipper_flash'] ?? '';

unset($_SESSION['shipper_flash']);

// Nạp giao diện dùng chung
require __DIR__ . '/layouts/start.php';

?>

<?php if ($successMessage !== ''): ?>

    <div class="kn-admin-notice success"
         id="knShipperFlash"
         role="status">

        ✓ <?= $h($successMessage) ?>

    </div>

<?php endif; ?>

<?php if ($error !== ''): ?>

    <div class="kn-admin-notice error"
         role="alert">

        <?= $h($error) ?>

    </div>

<?php endif; ?>


<?php if ($isCreate): ?>

    <!-- =================================
         TRANG THÊM SHIPPER
    ================================== -->

    <div class="kn-page-heading">

        <div>

            <h1>Thêm shipper mới</h1>

            <p>
                Bổ sung nhân viên giao nhận
                hoặc đối tác vận chuyển bên ngoài.
            </p>

        </div>

        <a href="/kn247/public/index.php?page=admin-shippers"
           class="kn-btn kn-btn-outline">

            ← Danh sách shipper

        </a>

    </div>


    <section class="kn-admin-card kn-card-narrow">

        <h2>Thông tin nhân viên giao nhận</h2>

        <form method="POST"
              action="/kn247/public/index.php?page=admin-shippers&amp;view=create"
              class="kn-form-grid">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token']) ?>">


            <!-- HỌ TÊN -->
            <div class="kn-form-field">

                <label for="full_name">
                    Họ và tên *
                </label>

                <input type="text"
                       id="full_name"
                       name="full_name"
                       maxlength="120"
                       placeholder="Nhập họ tên shipper"
                       value="<?= $h($old['full_name'] ?? '') ?>"
                       required>

            </div>


            <!-- SỐ ĐIỆN THOẠI -->
            <div class="kn-form-field">

                <label for="phone">
                    Số điện thoại *
                </label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       maxlength="10"
                       pattern="0[0-9]{9}"
                       placeholder="Nhập số điện thoại"
                       value="<?= $h($old['phone'] ?? '') ?>"
                       required>

            </div>


            <!-- LOẠI SHIPPER -->
            <div class="kn-form-field">

                <label for="shipper_type">
                    Loại shipper *
                </label>

                <select name="shipper_type"
                        id="shipper_type"
                        required>

                    <option value="internal"
                        <?= ($old['shipper_type'] ?? 'internal')
                            === 'internal' ? 'selected' : '' ?>>

                        Shipper công ty

                    </option>

                    <option value="external"
                        <?= ($old['shipper_type'] ?? '')
                            === 'external' ? 'selected' : '' ?>>

                        Shipper thuê ngoài / Hỏa tốc

                    </option>

                </select>

            </div>


            <!-- PHƯƠNG TIỆN -->
            <div class="kn-form-field">

                <label for="vehicle_type">
                    Phương tiện *
                </label>

                <select name="vehicle_type"
                        id="vehicle_type"
                        required>

                    <?php foreach ($vehicleNames as $key => $label): ?>

                        <option value="<?= $h($key) ?>"
                            <?= ($old['vehicle_type'] ?? 'motorbike')
                                === $key ? 'selected' : '' ?>>

                            <?= $h($label) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- BIỂN SỐ XE -->
            <div class="kn-form-field kn-form-full">

                <label for="license_plate">
                    Biển số xe
                </label>

                <input type="text"
                       id="license_plate"
                       name="license_plate"
                       maxlength="20"
                       placeholder="VD: 59-A1 12345"
                       value="<?= $h($old['license_plate'] ?? '') ?>">

            </div>


            <!-- THAO TÁC -->
            <div class="kn-form-actions">

                <button type="submit"
                        class="kn-btn kn-btn-primary">

                    + Thêm shipper

                </button>

                <a href="/kn247/public/index.php?page=admin-shippers"
                   class="kn-btn kn-btn-outline">

                    Hủy

                </a>

            </div>

        </form>

    </section>


<?php else: ?>


    <!-- =================================
         TRANG DANH SÁCH SHIPPER
    ================================== -->

    <div class="kn-page-heading">

        <div>

            <h1>Danh sách shipper</h1>

            <p>
                Quản lý đội ngũ giao nhận
                và đối tác vận chuyển KN247.
            </p>

        </div>

        <a href="/kn247/public/index.php?page=admin-shippers&amp;view=create"
           class="kn-btn kn-btn-primary">

            + Thêm shipper mới

        </a>

    </div>


    <!-- THỐNG KÊ -->
    <div class="kn-stat-grid">

        <div class="kn-stat-card">

            <small>Tổng số shipper</small>

            <strong><?= $totalShippers ?></strong>

        </div>

        <div class="kn-stat-card">

            <small>Shipper công ty</small>

            <strong style="color:#2563eb">

                <?= $totalInternal ?>

            </strong>

        </div>

        <div class="kn-stat-card">

            <small>Shipper thuê ngoài</small>

            <strong style="color:#ea580c">

                <?= $totalExternal ?>

            </strong>

        </div>

    </div>


    <!-- BẢNG DANH SÁCH -->
    <section class="kn-admin-card">

        <h2>
            Danh sách nhân viên (<?= $totalShippers ?>)
        </h2>

        <div class="kn-table-wrap">

            <table class="kn-admin-table">

                <thead>

                    <tr>
                        <th>STT</th>
                        <th>Họ và tên</th>
                        <th>Số điện thoại</th>
                        <th>Loại shipper</th>
                        <th>Phương tiện</th>
                        <th>Biển số xe</th>
                        <th>Trạng thái</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($shippers as $index => $shipper): ?>

                        <?php

                        $type = $shipper['shipper_type'] ?? '';
                        $status = $shipper['status'] ?? '';
                        $vehicle = $shipper['vehicle_type'] ?? '';

                        ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong>
                                    <?= $h($shipper['full_name']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= $h($shipper['phone']) ?>
                            </td>

                            <td>

                                <span class="kn-pill <?= $h($type) ?>">

                                    <?= $h(
                                        $typeNames[$type]
                                        ?? 'Chưa xác định'
                                    ) ?>

                                </span>

                            </td>

                            <td>

                                <?= $h(
                                    $vehicleNames[$vehicle]
                                    ?? $vehicle
                                ) ?>

                            </td>

                            <td>

                                <?= $h(
                                    $shipper['license_plate'] ?: '—'
                                ) ?>

                            </td>

                            <td>

                                <span class="kn-pill <?= $h($status) ?>">

                                    <?= $h(
                                        $statusNames[$status]
                                        ?? $status
                                    ) ?>

                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (empty($shippers)): ?>

                        <tr>

                            <td colspan="7"
                                style="text-align:center;color:#64748b;padding:30px">

                                Chưa có nhân viên giao hàng.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

<?php endif; ?>


<script>

const shipperFlash = document.getElementById(
    'knShipperFlash'
);

if (shipperFlash) {

    setTimeout(function () {

        shipperFlash.remove();

    }, 3500);

}

</script>

<?php require __DIR__ . '/layouts/end.php'; ?>
