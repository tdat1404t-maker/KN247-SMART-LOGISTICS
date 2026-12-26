
<?php

$h = static fn($value) =>
    htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );

$adminPageTitle = 'Cập nhật ETA';

$trackingCode = $shipment['tracking_code'];

$statusNames = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'picked_up' => 'Đã lấy hàng',
    'in_transit' => 'Đang vận chuyển',
    'out_for_delivery' => 'Đang giao hàng',
    'delivered' => 'Giao hàng thành công',
    'cancelled' => 'Đã hủy'
];

$status = $shipment['status'] ?? '';

$estimatedAt = $shipment['estimated_delivery_at'] ?? null;

// Chuyển ngày giờ sang định dạng datetime-local
$etaValue = '';

if (!empty($estimatedAt)) {

    $timestamp = strtotime($estimatedAt);

    if ($timestamp !== false) {

        $etaValue = date(
            'Y-m-d\TH:i',
            $timestamp
        );
    }
}

// Giữ lại dữ liệu nếu nhập sai
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    is_string($_POST['estimated_delivery_at'] ?? null)
) {

    $etaValue = $_POST['estimated_delivery_at'];
}

// Nạp layout Admin
require __DIR__ . '/layouts/start.php';

?>

<!-- TIÊU ĐỀ TRANG -->
<div class="kn-page-heading">

    <div>

        <h1>Cập nhật thời gian giao dự kiến</h1>

        <p>
            Quản lý thời gian giao hàng dự kiến
            của vận đơn KN247.
        </p>

    </div>

    <a href="/kn247/public/index.php?page=shipments"
       class="kn-btn kn-btn-outline">

        ← Danh sách vận đơn

    </a>

</div>


<!-- THÔNG BÁO THÀNH CÔNG -->
<?php if (($_GET['saved'] ?? '') === '1'): ?>

    <div class="kn-admin-notice success"
         data-admin-flash
         role="status">

        ✓ Đã cập nhật thời gian giao dự kiến.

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
                <?= $h($trackingCode) ?>
            </strong>

        </div>

        <div class="kn-detail-item">

            <small>Trạng thái vận đơn</small>

            <strong>
                <?= $h(
                    $statusNames[$status] ?? $status
                ) ?>
            </strong>

        </div>

        <div class="kn-detail-item">

            <small>Ngày tạo vận đơn</small>

            <strong>

                <?php if (!empty($shipment['created_at'])): ?>

                    <?= $h(date(
                        'd/m/Y H:i',
                        strtotime($shipment['created_at'])
                    )) ?>

                <?php else: ?>

                    Chưa xác định

                <?php endif; ?>

            </strong>

        </div>

        <div class="kn-detail-item">

            <small>Thời gian giao dự kiến hiện tại</small>

            <strong>

                <?php if (!empty($estimatedAt)): ?>

                    <?= $h(date(
                        'd/m/Y H:i',
                        strtotime($estimatedAt)
                    )) ?>

                <?php else: ?>

                    Chưa xác nhận

                <?php endif; ?>

            </strong>

        </div>

    </div>

</section>


<!-- FORM CẬP NHẬT ETA -->
<section class="kn-admin-card kn-card-narrow">

    <h2>Thiết lập thời gian giao hàng</h2>

    <form method="POST"
          action="/kn247/public/index.php?page=admin-shipment-eta&amp;code=<?= rawurlencode($trackingCode) ?>"
          class="kn-form-grid">

        <!-- CSRF TOKEN -->
        <input type="hidden"
               name="csrf_token"
               value="<?= $h($_SESSION['csrf_token']) ?>">

        <!-- MÃ VẬN ĐƠN -->
        <input type="hidden"
               name="tracking_code"
               value="<?= $h($trackingCode) ?>">


        <!-- THỜI GIAN GIAO DỰ KIẾN -->
        <div class="kn-form-field kn-form-full">

            <label for="estimated_delivery_at">

                Thời gian giao hàng dự kiến

            </label>

            <input type="datetime-local"
                   id="estimated_delivery_at"
                   name="estimated_delivery_at"
                   value="<?= $h($etaValue) ?>">

            <p class="kn-field-hint">

                Thời gian này sẽ được hiển thị
                khi khách hàng tra cứu vận đơn.

                Để trống nếu chưa xác định được
                thời gian giao hàng.

            </p>

        </div>


        <!-- LƯU Ý -->
        <div class="kn-eta-note kn-form-full">

            <strong>Lưu ý</strong>

            <p>

                Đây là thời gian giao hàng dự kiến,
                có thể thay đổi tùy theo tình hình
                vận chuyển thực tế.

            </p>

        </div>


        <!-- CÁC NÚT THAO TÁC -->
        <div class="kn-form-actions">

            <button type="submit"
                    class="kn-btn kn-btn-primary">

                Lưu thay đổi

            </button>

            <button type="button"
                    id="knClearEta"
                    class="kn-btn kn-btn-outline">

                Xóa thời gian dự kiến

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

    const input = document.getElementById(
        'estimated_delivery_at'
    );

    const clearButton = document.getElementById(
        'knClearEta'
    );

    clearButton.addEventListener('click', function () {

        input.value = '';

        input.focus();

    });

    // Loại bỏ saved=1 khỏi URL để F5
    // không hiển thị lại thông báo cũ
    const url = new URL(window.location.href);

    if (url.searchParams.get('saved') === '1') {

        url.searchParams.delete('saved');

        history.replaceState(
            history.state,
            '',
            url.toString()
        );
    }

})();

</script>

<?php require __DIR__ . '/layouts/end.php'; ?>
