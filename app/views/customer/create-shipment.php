<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đặt gửi hàng | KN247</title>

    <link
        rel="stylesheet"
        href="/kn247/public/css/tracking.css"
    >
</head>

<body>

<main class="tracking-page">

    <div class="tracking-container">

        <a href="/kn247/public/" class="tracking-back">
            ← Trang chủ KN247
        </a>

        <h1>🚚 Đặt gửi hàng</h1>

        <p>
            Nhập thông tin để KN247 tiếp nhận yêu cầu lấy hàng.
        </p>

        <section class="tracking-result">

            <?php if (!empty($error)): ?>

                <p class="tracking-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>

            <?php endif; ?>
            <?php if (!empty($fieldErrors)): ?>

    <div class="tracking-error">

        <strong>Các thông tin cần kiểm tra:</strong>

        <ul>
            <?php foreach ($fieldErrors as $field => $message): ?>

                <li>
                    <?= htmlspecialchars($field, ENT_QUOTES, 'UTF-8') ?>:
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </li>

            <?php endforeach; ?>
        </ul>

    </div>

<?php endif; ?>

            <form
                action="index.php?page=create-shipment"
                method="POST"
                class="pickup-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <h2 class="pickup-wide">Thông tin lấy hàng</h2>
                <label>
                    Họ tên người gửi

                    <input
                        type="text"
                        name="sender_name"
                        maxlength="100"
                        value="<?= htmlspecialchars($old['sender_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="<?= isset($fieldErrors['sender_name']) ? 'input-invalid' : '' ?>"
                        required
                    >

                    <?php if (isset($fieldErrors['sender_name'])): ?>

                        <small class="field-error">
                            <?= htmlspecialchars($fieldErrors['sender_name'], ENT_QUOTES, 'UTF-8') ?>
                        </small>

                    <?php endif; ?>

                </label>

            <label>
                Số điện thoại người gửi

                <input
                    type="tel"
                    name="sender_phone"
                    maxlength="20"
                    value="<?= htmlspecialchars($old['sender_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= isset($fieldErrors['sender_phone']) ? 'input-invalid' : '' ?>"
                    required
                >

                <?php if (isset($fieldErrors['sender_phone'])): ?>

                    <small class="field-error">
                        <?= htmlspecialchars($fieldErrors['sender_phone'], ENT_QUOTES, 'UTF-8') ?>
                    </small>

                <?php endif; ?>

                </label>

               <label class="pickup-wide">
                Địa chỉ đến lấy hàng

                <input
                    type="text"
                    name="sender_address"
                    maxlength="20"
                    value="<?= htmlspecialchars($old['sender_address'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= isset($fieldErrors['sender_address']) ? 'input-invalid' : '' ?>"
                    required
                >

                <?php if (isset($fieldErrors['sender_address'])): ?>

                    <small class="field-error">
                        <?= htmlspecialchars($fieldErrors['sender_address'], ENT_QUOTES, 'UTF-8') ?>
                    </small>

                <?php endif; ?>

            </label>
            
           <label class="pickup-wide">
    Tỉnh/Thành phố nơi gửi

    <input
        type="text"
        name="sender_province_name"
        list="province-list"
        value="<?= htmlspecialchars($old['sender_province_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        class="<?= isset($fieldErrors['sender_province_name']) ? 'input-invalid' : '' ?>"
        required
    >

    <?php if (isset($fieldErrors['sender_province_name'])): ?>
        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['sender_province_name'], ENT_QUOTES, 'UTF-8') ?>
        </small>
    <?php endif; ?>
</label>
<label class="pickup-wide">
    Ghi chú lấy hàng

    <textarea
        name="pickup_note"
        rows="3"
        maxlength="500"
        placeholder="Ví dụ: Nhà trong hẻm 25, gọi trước 10 phút..."
    ><?= htmlspecialchars($old['pickup_note'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

    <?php if (isset($fieldErrors['pickup_note'])): ?>
        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['pickup_note'], ENT_QUOTES, 'UTF-8') ?>
        </small>
    <?php endif; ?>

</label>

<datalist id="province-list">

    <?php foreach ($provinces as $province): ?>

        <option
            value="<?= htmlspecialchars($province['name'], ENT_QUOTES, 'UTF-8') ?>"
        ></option>

    <?php endforeach; ?>

</datalist>

                <h2 class="pickup-wide">Thông tin người nhận</h2>

               <label>
    Họ tên người nhận

    <input
        type="text"
        name="recipient_name"
        maxlength="20"
        value="<?= htmlspecialchars($old['recipient_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        class="<?= isset($fieldErrors['recipient_name']) ? 'input-invalid' : '' ?>"
        required
    >

    <?php if (isset($fieldErrors['recipient_name'])): ?>

        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['recipient_name'], ENT_QUOTES, 'UTF-8') ?>
        </small>

    <?php endif; ?>

</label>

               <label>
    Số điện thoại người nhận

    <input
        type="tel"
        name="recipient_phone"
        maxlength="20"
        value="<?= htmlspecialchars($old['recipient_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        class="<?= isset($fieldErrors['recipient_phone']) ? 'input-invalid' : '' ?>"
        required
    >

    <?php if (isset($fieldErrors['recipient_phone'])): ?>

        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['recipient_phone'], ENT_QUOTES, 'UTF-8') ?>
        </small>

    <?php endif; ?>

</label>

                <label class="pickup-wide">
    Địa chỉ giao hàng

    <input
        type="text"
        name="recipient_address"
        maxlength="20"
        value="<?= htmlspecialchars($old['recipient_address'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        class="<?= isset($fieldErrors['recipient_address']) ? 'input-invalid' : '' ?>"
        required
    >

    <?php if (isset($fieldErrors['recipient_address'])): ?>

        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['recipient_address'], ENT_QUOTES, 'UTF-8') ?>
        </small>

    <?php endif; ?>

</label>
<label class="pickup-wide">
    Tỉnh/Thành phố nơi nhận

    <input
        type="text"
        name="recipient_province_name"
        list="province-list"
        value="<?= htmlspecialchars($old['recipient_province_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        class="<?= isset($fieldErrors['recipient_province_name']) ? 'input-invalid' : '' ?>"
        required
    >

    <?php if (isset($fieldErrors['recipient_province_name'])): ?>
        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['recipient_province_name'], ENT_QUOTES, 'UTF-8') ?>
        </small>
    <?php endif; ?>
</label>
<label class="pickup-wide">
    Ghi chú giao hàng

    <textarea
        name="pickup_note"
        rows="3"
        maxlength="500"
        placeholder="Ví dụ: Nhà trong hẻm 25, gọi trước 10 phút..."
    ><?= htmlspecialchars($old['pickup_note'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

    <?php if (isset($fieldErrors['pickup_note'])): ?>
        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['pickup_note'], ENT_QUOTES, 'UTF-8') ?>
        </small>
    <?php endif; ?>

</label>

<datalist id="province-list">

    <?php foreach ($provinces as $province): ?>

        <option
            value="<?= htmlspecialchars($province['name'], ENT_QUOTES, 'UTF-8') ?>"
        ></option>

    <?php endforeach; ?>

</datalist>

                <h2 class="pickup-wide">Thông tin hàng hóa</h2>

                <label>
    Tên hàng hóa

    <input
        type="text"
        name="item_name"
        maxlength="20"
        value="<?= htmlspecialchars($old['item_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        class="<?= isset($fieldErrors['item_name']) ? 'input-invalid' : '' ?>"
        required
    >

    <?php if (isset($fieldErrors['item_name'])): ?>

        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['item_name'], ENT_QUOTES, 'UTF-8') ?>
        </small>

    <?php endif; ?>

</label>

                <label>
    Cân nặng (kg)

    <input
        type="number"
        name="weight_kg"
        maxlength="20"
        value="<?= htmlspecialchars($old['weight_kg'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        class="<?= isset($fieldErrors['weight_kg']) ? 'input-invalid' : '' ?>"
        required
    >

    <?php if (isset($fieldErrors['weight_kg'])): ?>

        <small class="field-error">
            <?= htmlspecialchars($fieldErrors['weight_kg'], ENT_QUOTES, 'UTF-8') ?>
        </small>

    <?php endif; ?>

</label>

                <p class="pickup-wide">
                    Phí vận chuyển sẽ được KN247 thông báo sau khi
                    kiểm tra yêu cầu.
                </p>

                <button type="submit" class="pickup-submit pickup-wide">
                    Gửi yêu cầu lấy hàng
                </button>

            </form>

        </section>

    </div>

</main>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const firstError = document.querySelector(
        ".pickup-form .input-invalid"
    );

    if (firstError) {
        firstError.focus();
    }

});
</script>
</body>
</html>