
<?php

// =========================================
// 1. KHỞI TẠO DỮ LIỆU VÀ XÁC ĐỊNH TRANG
// =========================================

$isCreate = ($_GET['view'] ?? '') === 'create';

$adminPageTitle = $isCreate
    ? 'Tạo vận đơn'
    : 'Danh sách vận đơn';

$h = static fn($value) =>
    htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');

$shipments = $shipments ?? [];
$customers = $customers ?? [];

$successMessage = $successMessage ?? '';
$successCode = $successCode ?? '';
$error = $error ?? '';


// Tên trạng thái vận đơn
$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'picked_up' => 'Đã lấy hàng',
    'in_transit' => 'Đang vận chuyển',
    'out_for_delivery' => 'Đang giao hàng',
    'delivered' => 'Đã giao',
    'cancelled' => 'Đã hủy'
];


// Quy trình chuyển trạng thái
$nextTransitions = [
    'pending' => ['confirmed', 'cancelled'],
    'confirmed' => ['picked_up', 'cancelled'],
    'picked_up' => ['in_transit'],
    'in_transit' => ['out_for_delivery'],
    'out_for_delivery' => ['delivered'],
    'delivered' => [],
    'cancelled' => []
];


// =========================================
// 2. THỐNG KÊ VẬN ĐƠN
// =========================================

$totalShipments = count($shipments);

$totalPending = 0;
$totalShipping = 0;
$totalDelivered = 0;

foreach ($shipments as $item) {

    $status = $item['status'] ?? '';

    if ($status === 'pending') {
        $totalPending++;
    }

    if (in_array($status, [
        'confirmed',
        'picked_up',
        'in_transit',
        'out_for_delivery'
    ], true)) {
        $totalShipping++;
    }

    if ($status === 'delivered') {
        $totalDelivered++;
    }

}


// Giữ dữ liệu form nếu tạo vận đơn thất bại
$createOld = [];

if (
    $isCreate &&
    ($_POST['action'] ?? '') === 'create_shipment' &&
    !empty($error)
) {
    $createOld = $_POST;
}

$oldValue = static function ($key) use ($createOld, $h) {

    $value = $createOld[$key] ?? '';

    return $h(is_scalar($value) ? $value : '');

};


// =========================================
// 3. NẠP LAYOUT ADMIN DÙNG CHUNG
// =========================================

require __DIR__ . '/layouts/start.php';

?>


<!-- =====================================
     THÔNG BÁO DÙNG CHUNG
====================================== -->

<?php if (!empty($successCode)): ?>

    <div class="kn-admin-notice success"
         data-admin-flash
         role="status">

        ✓ Tạo vận đơn thành công!
        Mã: <?= $h($successCode) ?>

    </div>

<?php elseif (!empty($successMessage)): ?>

    <div class="kn-admin-notice success"
         data-admin-flash
         role="status">

        ✓ <?= $h($successMessage) ?>

    </div>

<?php endif; ?>


<?php if (!empty($error)): ?>

    <div class="kn-admin-notice error"
         role="alert">

        <?= $h($error) ?>

    </div>

<?php endif; ?>



<?php if ($isCreate): ?>


<!-- =====================================
     4. GIAO DIỆN TẠO VẬN ĐƠN
====================================== -->

<div class="kn-page-heading">

    <div>

        <h1>Tạo vận đơn mới</h1>

        <p>
            Nhập thông tin khách hàng,
            người gửi, người nhận và hàng hóa.
        </p>

    </div>

    <a href="/kn247/public/index.php?page=shipments"
       class="kn-btn kn-btn-outline">

        ← Danh sách vận đơn

    </a>

</div>


<form method="POST"
      action="/kn247/public/index.php?page=shipments&amp;view=create"
      class="kn-shipment-create-form">

    <!-- THÔNG TIN XỬ LÝ -->
    <input type="hidden"
           name="action"
           value="create_shipment">

    <input type="hidden"
           name="csrf_token"
           value="<?= $h($_SESSION['csrf_token']) ?>">


    <!-- =================================
         THÔNG TIN KHÁCH HÀNG
    ================================== -->

    <section class="kn-admin-card">

        <h2>01. Thông tin khách hàng</h2>

        <div class="kn-form-grid">

            <div class="kn-form-field kn-form-full">

                <label for="customer_id">
                    Khách hàng
                </label>

                <select name="customer_id"
                        id="customer_id">

                    <option value="">
                        Khách vãng lai
                    </option>

                    <?php foreach ($customers as $customer): ?>

                        <option
                            value="<?= (int)$customer['id'] ?>"
                            <?= (string)($createOld['customer_id'] ?? '')
                                === (string)$customer['id']
                                ? 'selected' : '' ?>
                        >

                            <?= $h($customer['full_name']) ?>

                            -

                            <?= $h($customer['email']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <p class="kn-field-hint">

                    Chọn khách hàng có tài khoản
                    hoặc giữ mặc định nếu là khách vãng lai.

                </p>

            </div>

        </div>

    </section>


    <!-- =================================
         THÔNG TIN NGƯỜI GỬI
    ================================== -->

    <section class="kn-admin-card">

        <h2>02. Thông tin người gửi</h2>

        <div class="kn-form-grid">

            <div class="kn-form-field">

                <label for="sender_name">
                    Họ tên người gửi *
                </label>

                <input type="text"
                       id="sender_name"
                       name="sender_name"
                       maxlength="100"
                       placeholder="Nhập họ tên người gửi"
                       value="<?= $oldValue('sender_name') ?>"
                       required>

            </div>


            <div class="kn-form-field">

                <label for="sender_phone">
                    Số điện thoại *
                </label>

                <input type="tel"
                       id="sender_phone"
                       name="sender_phone"
                       maxlength="20"
                       placeholder="Nhập số điện thoại"
                       value="<?= $oldValue('sender_phone') ?>"
                       required>

            </div>


            <div class="kn-form-field kn-form-full">

                <label for="sender_address">
                    Địa chỉ lấy hàng *
                </label>

                <input type="text"
                       id="sender_address"
                       name="sender_address"
                       maxlength="255"
                       placeholder="Nhập địa chỉ người gửi"
                       value="<?= $oldValue('sender_address') ?>"
                       required>

            </div>

        </div>

    </section>


    <!-- =================================
         THÔNG TIN NGƯỜI NHẬN
    ================================== -->

    <section class="kn-admin-card">

        <h2>03. Thông tin người nhận</h2>

        <div class="kn-form-grid">

            <div class="kn-form-field">

                <label for="recipient_name">
                    Họ tên người nhận *
                </label>

                <input type="text"
                       id="recipient_name"
                       name="recipient_name"
                       maxlength="100"
                       placeholder="Nhập họ tên người nhận"
                       value="<?= $oldValue('recipient_name') ?>"
                       required>

            </div>


            <div class="kn-form-field">

                <label for="recipient_phone">
                    Số điện thoại *
                </label>

                <input type="tel"
                       id="recipient_phone"
                       name="recipient_phone"
                       maxlength="20"
                       placeholder="Nhập số điện thoại"
                       value="<?= $oldValue('recipient_phone') ?>"
                       required>

            </div>


            <div class="kn-form-field kn-form-full">

                <label for="recipient_address">
                    Địa chỉ giao hàng *
                </label>

                <input type="text"
                       id="recipient_address"
                       name="recipient_address"
                       maxlength="255"
                       placeholder="Nhập địa chỉ người nhận"
                       value="<?= $oldValue('recipient_address') ?>"
                       required>

            </div>

        </div>

    </section>


    <!-- =================================
         THÔNG TIN HÀNG HÓA
    ================================== -->

    <section class="kn-admin-card">

        <h2>04. Thông tin hàng hóa</h2>

        <div class="kn-form-grid">

            <div class="kn-form-field kn-form-full">

                <label for="item_name">
                    Tên hàng hóa *
                </label>

                <input type="text"
                       id="item_name"
                       name="item_name"
                       maxlength="150"
                       placeholder="Nhập tên hàng hóa"
                       value="<?= $oldValue('item_name') ?>"
                       required>

            </div>


            <div class="kn-form-field">

                <label for="weight_kg">
                    Khối lượng (kg) *
                </label>

                <input type="number"
                       id="weight_kg"
                       name="weight_kg"
                       min="0.01"
                       step="0.01"
                       placeholder="0.00"
                       value="<?= $oldValue('weight_kg') ?>"
                       required>

            </div>


            <div class="kn-form-field">

                <label for="shipping_fee">
                    Phí vận chuyển (VNĐ) *
                </label>

                <input type="number"
                       id="shipping_fee"
                       name="shipping_fee"
                       min="0"
                       step="1"
                       placeholder="Nhập phí vận chuyển"
                       value="<?= $oldValue('shipping_fee') ?>"
                       required>

            </div>

        </div>

    </section>


    <!-- NÚT THAO TÁC -->
    <section class="kn-admin-card">

        <div class="kn-shipment-create-actions">

           <button type="submit"
        class="kn-btn kn-btn-secondary"
        title="Cập nhật trạng thái vận đơn">

    Lưu

</button>

            <button type="reset"
                    class="kn-btn kn-btn-outline">

                Đặt lại biểu mẫu

            </button>

            <a href="/kn247/public/index.php?page=shipments"
               class="kn-btn kn-btn-outline">

                Hủy

            </a>

        </div>

    </section>

</form>



<?php else: ?>



<!-- =====================================
     5. GIAO DIỆN DANH SÁCH VẬN ĐƠN
====================================== -->

<div class="kn-page-heading">

    <div>

        <h1>Danh sách vận đơn</h1>

        <p>
            Theo dõi, cập nhật và điều phối
            các vận đơn của KN247 Logistics.
        </p>

    </div>

    <a href="/kn247/public/index.php?page=shipments&amp;view=create"
       class="kn-btn kn-btn-primary">

        + Tạo vận đơn

    </a>

</div>


<!-- =====================================
     THỐNG KÊ
====================================== -->

<div class="kn-dashboard-stats">

    <div class="kn-stat-card">

        <div class="kn-stat-icon blue">▣</div>

        <small>Tổng vận đơn</small>

        <strong><?= $totalShipments ?></strong>

    </div>


    <div class="kn-stat-card">

        <div class="kn-stat-icon orange">◷</div>

        <small>Chờ xác nhận</small>

        <strong><?= $totalPending ?></strong>

    </div>


    <div class="kn-stat-card">

        <div class="kn-stat-icon teal">➜</div>

        <small>Đang xử lý</small>

        <strong><?= $totalShipping ?></strong>

    </div>


    <div class="kn-stat-card">

        <div class="kn-stat-icon green">✓</div>

        <small>Hoàn thành</small>

        <strong><?= $totalDelivered ?></strong>

    </div>

</div>


<!-- =====================================
     BẢNG DANH SÁCH
====================================== -->

<section class="kn-admin-card">

    <h2>Quản lý vận đơn</h2>

<!-- THANH TÌM KIẾM VÀ BỘ LỌC -->

<div class="kn-filter-bar">

    <input type="search"
           id="knOrderSearch"
           placeholder="Tìm mã, người gửi, shipper..."
           aria-label="Tìm kiếm vận đơn">

    <select id="knOrderStatus"
            aria-label="Lọc trạng thái">

        <option value="">Tất cả trạng thái</option>

        <?php foreach ($statusLabels as $key => $label): ?>

            <option value="<?= $h($key) ?>">
                <?= $h($label) ?>
            </option>

        <?php endforeach; ?>

    </select>


    <select id="knOrderShipper"
            aria-label="Lọc phân công shipper">

        <option value="">Tất cả shipper</option>

        <option value="assigned">
            Đã phân công
        </option>

        <option value="unassigned">
            Chưa phân công
        </option>

    </select>


    <button type="button"
            id="knOrderReset"
            class="kn-btn kn-btn-outline">

        Đặt lại

    </button>

</div>


<!-- SỐ LƯỢNG HIỂN THỊ -->

<div class="kn-order-toolbar">

    <p id="knOrderResult"
       class="kn-filter-result"
       role="status">

        Hiển thị <?= $totalShipments ?> vận đơn

    </p>

    <div class="kn-page-size">

        <label for="knOrderPageSize">
            Hiển thị:
        </label>

        <select id="knOrderPageSize">

            <option value="10">10 đơn</option>
            <option value="20">20 đơn</option>
            <option value="50">50 đơn</option>

        </select>

    </div>

</div>

    <div class="kn-table-wrap kn-shipment-table-wrap">

    <table class="kn-admin-table kn-shipment-table">

            <thead>

    <tr>
        <th>Thông tin vận đơn</th>
        <th>Gửi / Nhận</th>
        <th>Hàng hóa</th>
        <th>Điều phối</th>
        <th>Thao tác</th>
    </tr>

</thead>


            <tbody>

                <?php foreach ($shipments as $index => $shipment): ?>

                    <?php

                    $status = $shipment['status'];

                    $allowed = $nextTransitions[$status] ?? [];

                    $hasShipper =
                        !empty($shipment['shipper_id']);

                    $trackingCode =
                        $shipment['tracking_code'];

                    ?>

                    
<tr class="kn-order-row"
    data-status="<?= $h($status) ?>"
    data-shipper="<?= $hasShipper ? 'assigned' : 'unassigned' ?>"
    data-customer="<?= $h($shipment['customer_name'] ?? '') ?>">

    <!-- CỘT 1: THÔNG TIN VẬN ĐƠN -->
    <td data-label="Vận đơn">

        <div class="kn-order-stack">

            <small class="kn-order-muted">
                STT: <?= $index + 1 ?>
            </small>

            <strong class="kn-shipment-code">
                <?= $h($trackingCode) ?>
            </strong>

            <small class="kn-order-muted">

                <?= $h(date(
                    'd/m/Y H:i',
                    strtotime($shipment['created_at'])
                )) ?>

            </small>

        </div>

    </td>


    <!-- CỘT 2: NGƯỜI GỬI VÀ NGƯỜI NHẬN -->
    <td data-label="Gửi / Nhận">

        <div class="kn-order-stack">

            <small class="kn-order-muted">
                Người gửi
            </small>

            <strong>
                <?= $h($shipment['sender_name']) ?>
            </strong>

            <small class="kn-order-muted kn-order-spacing">
                Người nhận
            </small>

            <strong>
                <?= $h($shipment['recipient_name']) ?>
            </strong>

        </div>

    </td>


    <!-- CỘT 3: HÀNG HÓA VÀ CƯỚC PHÍ -->
    <td data-label="Hàng hóa">

        <div class="kn-order-stack">

            <small class="kn-order-muted">
                Khối lượng
            </small>

            <span>

                <?= number_format(
                    (float)$shipment['weight_kg'],
                    2
                ) ?> kg

            </span>

            <small class="kn-order-muted kn-order-spacing">
                Cước phí
            </small>

            <strong class="kn-order-fee">

                <?= number_format(
                    (float)$shipment['shipping_fee'],
                    0,
                    ',',
                    '.'
                ) ?> đ

            </strong>

        </div>

    </td>


    <!-- CỘT 4: SHIPPER VÀ TRẠNG THÁI -->
    <td data-label="Điều phối">

        <div class="kn-order-stack">

            <small class="kn-order-muted">
                Shipper phụ trách
            </small>

            <?php if ($hasShipper): ?>

                <strong>

                    <?= $h(
                        $shipment['shipper_name']
                        ?? 'Đã phân công'
                    ) ?>

                </strong>

            <?php else: ?>

                <span class="kn-unassigned">
                    Chưa phân công
                </span>

            <?php endif; ?>


            <div class="kn-order-spacing">

                <span class="kn-pill <?= $h($status) ?>">

                    <?= $h(
                        $statusLabels[$status]
                        ?? 'Không xác định'
                    ) ?>

                </span>

            </div>

        </div>

    </td>



                        <!-- =================================
                             THAO TÁC VẬN ĐƠN
                        ================================== -->

                       <td data-label="Thao tác">

                            <div class="kn-shipment-actions">

                                <?php if (!empty($allowed)): ?>


                                    <!-- FORM CẬP NHẬT -->
                                    <form
                                        method="POST"
                                        action="/kn247/public/index.php?page=shipments"
                                        class="shipment-update-form"
                                        data-stay-put
                                        data-has-shipper="<?= $hasShipper ? '1' : '0' ?>"
                                    >

                                        <input type="hidden"
                                               name="action"
                                               value="update_status">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= $h($_SESSION['csrf_token']) ?>">

                                        <input type="hidden"
                                               name="shipment_id"
                                               value="<?= (int)$shipment['id'] ?>">


                                        <!-- CHỌN TRẠNG THÁI -->
                                        <select name="new_status"
                                                aria-label="Trạng thái mới"
                                                required>

                                            <option value="<?= $h($status) ?>">

                                                <?= $h($statusLabels[$status] ?? $status) ?>

                                            </option>


                                            <?php foreach ($allowed as $nextStatus): ?>

                                                <option
                                                    value="<?= $h($nextStatus) ?>"
                                                >

                                                    <?= $h(
                                                        $statusLabels[$nextStatus]
                                                        ?? $nextStatus
                                                    ) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>


                                        <!-- GHI CHÚ -->
                                        <input type="text"
                                               name="note"
                                               placeholder="Ghi chú"
                                               aria-label="Ghi chú cập nhật"
                                               maxlength="255">


                                        <!-- CẬP NHẬT -->
                                        <button type="submit"
                                                class="kn-btn kn-btn-secondary">

                                            Cập nhật

                                        </button>

                                    </form>


                                    <!-- ETA VÀ PHÂN CÔNG -->
                                    <div class="kn-shipment-action-links">

                                        <a class="kn-btn kn-btn-outline"
                                           href="/kn247/public/index.php?page=admin-shipment-eta&amp;code=<?= rawurlencode($trackingCode) ?>">

                                            ETA

                                        </a>


                                        <a class="kn-btn kn-btn-outline"
                                           href="/kn247/public/index.php?page=admin-assign-shipper&amp;code=<?= rawurlencode($trackingCode) ?>">

                                            Shipper

                                        </a>

                                    </div>


                                <?php else: ?>

                                    <span class="kn-shipment-closed">

                                        <?= $status === 'cancelled'
                                            ? 'Đơn đã hủy'
                                            : 'Đã hoàn tất' ?>

                                    </span>

                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- DANH SÁCH TRỐNG -->
                <?php if (empty($shipments)): ?>

                    <tr>

                        <td colspan="5"
                            style="text-align:center;padding:30px;color:#64748b">

                            Chưa có vận đơn nào trong hệ thống.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- KHÔNG CÓ KẾT QUẢ TÌM KIẾM -->

    <div id="knOrderEmpty"
         class="kn-order-empty"
         hidden>

        <strong>Không tìm thấy vận đơn</strong>

        <p>
            Hãy thử thay đổi từ khóa
            hoặc đặt lại bộ lọc.
        </p>

    </div>


    <!-- THANH PHÂN TRANG -->

    <div class="kn-pagination">

        <div id="knOrderPageInfo"
             class="kn-pagination-info"
             role="status">
        </div>

        <div class="kn-pagination-buttons">

            <button type="button"
                    id="knOrderFirst"
                    class="kn-page-btn"
                    title="Trang đầu">

                «

            </button>

            <button type="button"
                    id="knOrderPrev"
                    class="kn-page-btn"
                    title="Trang trước">

                ‹

            </button>

            <span id="knOrderPageNumber"
                  class="kn-page-current">

                1 / 1

            </span>

            <button type="button"
                    id="knOrderNext"
                    class="kn-page-btn"
                    title="Trang tiếp theo">

                ›

            </button>

            <button type="button"
                    id="knOrderLast"
                    class="kn-page-btn"
                    title="Trang cuối">

                »

            </button>

        </div>

    </div>

</section>


<script>

(() => {

    "use strict";

    // ======================================
    // 1. LẤY CÁC THÀNH PHẦN GIAO DIỆN
    // ======================================

    const search =
        document.getElementById("knOrderSearch");

    const statusFilter =
        document.getElementById("knOrderStatus");

    const shipperFilter =
        document.getElementById("knOrderShipper");

    const pageSizeSelect =
        document.getElementById("knOrderPageSize");

    const resetButton =
        document.getElementById("knOrderReset");

    const result =
        document.getElementById("knOrderResult");

    const emptyBox =
        document.getElementById("knOrderEmpty");

    const pageInfo =
        document.getElementById("knOrderPageInfo");

    const pageNumber =
        document.getElementById("knOrderPageNumber");

    const firstButton =
        document.getElementById("knOrderFirst");

    const prevButton =
        document.getElementById("knOrderPrev");

    const nextButton =
        document.getElementById("knOrderNext");

    const lastButton =
        document.getElementById("knOrderLast");


    // Không chạy nếu không phải trang danh sách

    if (!search || !pageSizeSelect) {

        return;

    }


    const rows = Array.from(
        document.querySelectorAll(".kn-order-row")
    );

    const STORAGE_KEY = "kn247_shipment_list_state_v1";

    let currentPage = 1;
    let totalPages = 1;

    let pageSize = 10;


    // ======================================
    // 2. TÌM KIẾM TIẾNG VIỆT KHÔNG DẤU
    // ======================================

    function normalizeText(value) {

        return String(value ?? "")

            .normalize("NFD")

            .replace(/[\u0300-\u036f]/g, "")

            .replace(/đ/g, "d")

            .replace(/Đ/g, "D")

            .toLowerCase()

            .replace(/\s+/g, " ")

            .trim();

    }


    // Lấy nội dung bốn cột thông tin.
    // Không tìm trong các nút hoặc ô chọn trạng thái.

    rows.forEach(row => {

        const cells = Array.from(row.cells);

        const content = cells

            .slice(0, 4)

            .map(cell => cell.textContent)

            .join(" ");

        row.dataset.searchText = normalizeText(

            content + " " + (row.dataset.customer || "")

        );

    });


    // ======================================
    // 3. LƯU TRẠNG THÁI TRANG
    // ======================================

    function saveState() {

        try {

            sessionStorage.setItem(

                STORAGE_KEY,

                JSON.stringify({

                    search: search.value,

                    status: statusFilter.value,

                    shipper: shipperFilter.value,

                    pageSize: pageSize,

                    page: currentPage

                })

            );

        } catch (error) {

            console.warn("Không thể lưu bộ lọc.");

        }

    }


    // ======================================
    // 4. KHÔI PHỤC BỘ LỌC VÀ TRANG ĐANG XEM
    // ======================================

    function restoreState() {

        try {

            const stored =
                sessionStorage.getItem(STORAGE_KEY);

            if (!stored) {

                return;

            }

            const state = JSON.parse(stored);

            search.value = state.search || "";

            statusFilter.value = state.status || "";

            shipperFilter.value = state.shipper || "";


            const size = Number(state.pageSize);

            pageSize = [10, 20, 50].includes(size)
                ? size
                : 10;

            pageSizeSelect.value = String(pageSize);


            currentPage = Math.max(

                1,

                Math.floor(Number(state.page) || 1)

            );

        } catch (error) {

            console.warn("Không thể khôi phục bộ lọc.");

        }

    }


    // ======================================
    // 5. LỌC VẬN ĐƠN
    // ======================================

    function getFilteredRows() {

        const keyword =
            normalizeText(search.value);

        const selectedStatus =
            statusFilter.value;

        const selectedShipper =
            shipperFilter.value;


        return rows.filter(row => {

            const matchSearch =

                !keyword ||

                row.dataset.searchText.includes(keyword);


            const matchStatus =

                !selectedStatus ||

                row.dataset.status === selectedStatus;


            const matchShipper =

                !selectedShipper ||

                row.dataset.shipper === selectedShipper;


            return (

                matchSearch &&

                matchStatus &&

                matchShipper

            );

        });

    }


    // ======================================
    // 6. HIỂN THỊ DANH SÁCH THEO TRANG
    // ======================================

    function renderOrders() {

        const filtered = getFilteredRows();

        const total = filtered.length;


        totalPages = Math.max(

            1,

            Math.ceil(total / pageSize)

        );


        // Điều chỉnh nếu trang cũ không còn tồn tại

        currentPage = Math.min(

            currentPage,

            totalPages

        );


        const start =

            (currentPage - 1) * pageSize;


        const end = start + pageSize;


        // Ẩn toàn bộ vận đơn trước

        rows.forEach(row => {

            row.hidden = true;

        });


        // Chỉ hiện các vận đơn thuộc trang hiện tại

        filtered

            .slice(start, end)

            .forEach(row => {

                row.hidden = false;

            });


        // Thông tin kết quả

        result.textContent =

            `Tìm thấy ${total}/${rows.length} vận đơn`;


        pageInfo.textContent = total > 0

            ? `Hiển thị ${start + 1} - ${Math.min(end, total)} / ${total} vận đơn`

            : "Không có vận đơn phù hợp";


        pageNumber.textContent =

            `${currentPage} / ${totalPages}`;


        // Chỉ hiện thông báo tìm kiếm trống
        // nếu ban đầu có dữ liệu

        emptyBox.hidden = !(

            total === 0 && rows.length > 0

        );


        // Điều khiển nút chuyển trang

        firstButton.disabled = currentPage <= 1;

        prevButton.disabled = currentPage <= 1;

        nextButton.disabled = currentPage >= totalPages;

        lastButton.disabled = currentPage >= totalPages;


        saveState();

    }


    // ======================================
    // 7. SỰ KIỆN TÌM KIẾM VÀ LỌC
    // ======================================

    function changeFilter() {

        currentPage = 1;

        renderOrders();

    }


    search.addEventListener(

        "input",

        changeFilter

    );


    statusFilter.addEventListener(

        "change",

        changeFilter

    );


    shipperFilter.addEventListener(

        "change",

        changeFilter

    );


    pageSizeSelect.addEventListener("change", () => {

        pageSize = Number(pageSizeSelect.value);

        currentPage = 1;

        renderOrders();

    });


    // ======================================
    // 8. ĐIỀU KHIỂN PHÂN TRANG
    // ======================================

    firstButton.addEventListener("click", () => {

        currentPage = 1;

        renderOrders();

    });


    prevButton.addEventListener("click", () => {

        if (currentPage > 1) {

            currentPage--;

            renderOrders();

        }

    });


    nextButton.addEventListener("click", () => {

        if (currentPage < totalPages) {

            currentPage++;

            renderOrders();

        }

    });


    lastButton.addEventListener("click", () => {

        currentPage = totalPages;

        renderOrders();

    });


    // ======================================
    // 9. ĐẶT LẠI BỘ LỌC
    // ======================================

    resetButton.addEventListener("click", () => {

        search.value = "";

        statusFilter.value = "";

        shipperFilter.value = "";

        pageSizeSelect.value = "10";

        pageSize = 10;

        currentPage = 1;

        renderOrders();

        search.focus();

    });


    // ======================================
    // 10. KHỞI TẠO
    // ======================================

    restoreState();

    renderOrders();

})();

</script>
                        

<!-- GIỮ LẠI KIỂM TRA SHIPPER VÀ VỊ TRÍ CUỘN -->
<script src="/kn247/public/js/admin-shipments-ux.js?v=3"></script>


<?php endif; ?>


<!-- =====================================
     6. ĐÓNG LAYOUT ADMIN
====================================== -->

<?php require __DIR__ . '/layouts/end.php'; ?>
