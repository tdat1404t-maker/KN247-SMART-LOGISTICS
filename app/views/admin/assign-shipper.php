
<?php

$h = static fn($value) =>
    htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );

$adminPageTitle = 'Phân công shipper';

$statusNames = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'picked_up' => 'Đã lấy hàng',
    'in_transit' => 'Đang vận chuyển',
    'out_for_delivery' => 'Đang giao hàng',
    'delivered' => 'Giao hàng thành công',
    'cancelled' => 'Đã hủy'
];

$shipperStatusNames = [
    'available' => 'Sẵn sàng',
    'busy' => 'Đang nhận đơn',
    'inactive' => 'Tạm ngừng'
];

$typeNames = [
    'internal' => 'Công ty',
    'external' => 'Thuê ngoài'
];

$vehicleNames = [
    'motorbike' => 'Xe máy',
    'van' => 'Xe tải van',
    'truck' => 'Xe tải'
];

$currentShipperId = (int)$currentShipperId;
$currentName = 'Chưa phân công';

foreach ($shippers as $item) {

    if ((int)$item['id'] === $currentShipperId) {

        $currentName = $item['full_name'];

        break;
    }
}

// Thông báo chỉ xuất hiện một lần
$successMessage = $_SESSION['assignment_flash'] ?? '';

unset($_SESSION['assignment_flash']);

require __DIR__ . '/layouts/start.php';

?>

<!-- TIÊU ĐỀ TRANG -->
<div class="kn-page-heading">

    <div>

        <h1>Phân công shipper</h1>

        <p>
            Điều phối nhân viên phụ trách vận đơn KN247.
        </p>

    </div>

    <a href="/kn247/public/index.php?page=shipments"
       class="kn-btn kn-btn-outline">

        ← Danh sách vận đơn

    </a>

</div>


<!-- THÔNG BÁO THÀNH CÔNG -->
<?php if ($successMessage !== ''): ?>

    <div class="kn-admin-notice success"
         id="knAssignmentFlash"
         role="status">

        ✓ <?= $h($successMessage) ?>

    </div>

<?php endif; ?>


<!-- THÔNG BÁO LỖI -->
<?php if (!empty($error)): ?>

    <div class="kn-admin-notice error"
         role="alert">

        <?= $h($error) ?>

    </div>

<?php endif; ?>


<!-- THÔNG TIN VẬN ĐƠN -->
<section class="kn-admin-card kn-card-narrow">

    <h2>Thông tin vận đơn</h2>

    <div class="kn-detail-grid">

        <div class="kn-detail-item">

            <small>Mã vận đơn</small>

            <strong>
                <?= $h($shipment['tracking_code']) ?>
            </strong>

        </div>

        <div class="kn-detail-item">

            <small>Trạng thái vận đơn</small>

            <strong>
                <?= $h(
                    $statusNames[$shipment['status']]
                    ?? $shipment['status']
                ) ?>
            </strong>

        </div>

        <div class="kn-detail-item">

            <small>Shipper hiện tại</small>

            <strong>
                <?= $h($currentName) ?>
            </strong>

        </div>

        <div class="kn-detail-item">

            <small>Thời gian phân công</small>

            <strong>

                <?php if (!empty($shipment['assigned_at'])): ?>

                    <?= $h(date(
                        'd/m/Y H:i',
                        strtotime($shipment['assigned_at'])
                    )) ?>

                <?php else: ?>

                    Chưa phân công

                <?php endif; ?>

            </strong>

        </div>

    </div>

</section>


<!-- FORM PHÂN CÔNG -->
<section class="kn-admin-card kn-card-narrow">

    <h2>Chọn nhân viên giao hàng</h2>

    <form method="POST"
          action="/kn247/public/index.php?page=admin-assign-shipper&amp;code=<?= rawurlencode($code) ?>"
          class="kn-form-grid">

        <input type="hidden"
               name="csrf_token"
               value="<?= $h($_SESSION['csrf_token']) ?>">


        <div class="kn-form-field kn-form-full">

            <label for="shipper_id">

                Nhân viên phụ trách

            </label>

            <select name="shipper_id"
                    id="shipper_id">

                <option value=""
                    <?= $currentShipperId === 0
                        ? 'selected' : '' ?>>

                    -- Chưa phân công / Hủy phân công --

                </option>

                <?php foreach ($shippers as $shipper): ?>

                    <?php

                    $shipperId = (int)$shipper['id'];

                    $typeName =
                        $typeNames[$shipper['shipper_type'] ?? '']
                        ?? 'Chưa xác định';

                    $vehicleName =
                        $vehicleNames[$shipper['vehicle_type']]
                        ?? $shipper['vehicle_type'];

                    $statusName =
                        $shipperStatusNames[$shipper['status']]
                        ?? $shipper['status'];

                    $activeCount =
                        (int)$shipper['active_count'];

                    $capacity =
                        (int)$shipper['capacity'];

                    ?>

                    <option
                        value="<?= $shipperId ?>"

                        data-name="<?= $h($shipper['full_name']) ?>"

                        data-phone="<?= $h($shipper['phone']) ?>"

                        data-type="<?= $h($typeName) ?>"

                        data-vehicle="<?= $h($vehicleName) ?>"

                        data-status="<?= $h($statusName) ?>"

                        data-active="<?= $activeCount ?>"

                        data-capacity="<?= $capacity ?>"

                        <?= $shipperId === $currentShipperId
                            ? 'selected' : '' ?>
                    >

                        <?= $h($shipper['full_name']) ?>

                        — <?= $h($typeName) ?>

                        — <?= $h($vehicleName) ?>

                        — <?= $activeCount ?>/<?= $capacity ?> đơn

                        (<?= $h($statusName) ?>)

                    </option>

                <?php endforeach; ?>

            </select>

            <p class="kn-field-hint">

                Shipper đang nhận đơn vẫn có thể
                được phân công nếu chưa vượt giới hạn
                theo phương tiện.

            </p>

        </div>


        <!-- THÔNG TIN SHIPPER ĐƯỢC CHỌN -->
        <div class="kn-shipper-preview kn-form-full"
             id="knShipperPreview"
             hidden>

            <h3>Thông tin shipper được chọn</h3>

            <div class="kn-detail-grid">

                <div class="kn-detail-item">
                    <small>Họ và tên</small>
                    <strong id="previewName"></strong>
                </div>

                <div class="kn-detail-item">
                    <small>Số điện thoại</small>
                    <strong id="previewPhone"></strong>
                </div>

                <div class="kn-detail-item">
                    <small>Loại shipper</small>
                    <strong id="previewType"></strong>
                </div>

                <div class="kn-detail-item">
                    <small>Phương tiện</small>
                    <strong id="previewVehicle"></strong>
                </div>

                <div class="kn-detail-item">
                    <small>Trạng thái</small>
                    <strong id="previewStatus"></strong>
                </div>

                <div class="kn-detail-item">
                    <small>Có thể nhận thêm</small>
                    <strong id="previewRemaining"></strong>
                </div>

            </div>

            <div class="kn-load-heading">

                <span>Số đơn đang nhận</span>

                <strong id="previewLoad"></strong>

            </div>

            <div class="kn-load-track">

                <div class="kn-load-fill"
                     id="previewLoadBar"></div>

            </div>

        </div>


        <!-- NÚT THAO TÁC -->
        <div class="kn-form-actions">

            <button type="submit"
                    class="kn-btn kn-btn-primary">

                Lưu phân công

            </button>

            <a href="/kn247/public/index.php?page=shipments"
               class="kn-btn kn-btn-outline">

                Quay lại

            </a>

        </div>

    </form>

</section>


<script>

(() => {

    const select = document.getElementById(
        'shipper_id'
    );

    const preview = document.getElementById(
        'knShipperPreview'
    );

    function setText(id, value) {

        document.getElementById(id).textContent = value;

    }

    function updatePreview() {

        const option =
            select.options[select.selectedIndex];

        if (!option || !option.value) {

            preview.hidden = true;

            return;
        }

        preview.hidden = false;

        const data = option.dataset;

        const active = Number(data.active) || 0;

        const capacity = Number(data.capacity) || 0;

        const remaining = data.status === 'Tạm ngừng'
            ? 0
            : Math.max(0, capacity - active);

        const percent = capacity > 0
            ? Math.min(100, active / capacity * 100)
            : 0;

        setText('previewName', data.name);
        setText('previewPhone', data.phone);
        setText('previewType', data.type);
        setText('previewVehicle', data.vehicle);
        setText('previewStatus', data.status);

        setText(
            'previewRemaining',
            remaining + ' đơn'
        );

        setText(
            'previewLoad',
            active + '/' + capacity + ' đơn'
        );

        const bar = document.getElementById(
            'previewLoadBar'
        );

        bar.style.width = percent + '%';

        bar.style.background = percent >= 100
            ? '#dc2626'
            : percent >= 75
                ? '#f59e0b'
                : '#0d9488';

    }

    select.addEventListener(
        'change',
        updatePreview
    );

    updatePreview();


    // Tự ẩn thông báo thành công
    const flash = document.getElementById(
        'knAssignmentFlash'
    );

    if (flash) {

        setTimeout(() => {

            flash.remove();

        }, 3500);

    }

})();

</script>

<?php require __DIR__ . '/layouts/end.php'; ?>
