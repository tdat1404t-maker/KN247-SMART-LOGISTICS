
(() => {
    "use strict";

    const STORAGE_KEY = "kn247_admin_scroll";

    function currentPage() {
        return new URLSearchParams(
            window.location.search
        ).get("page") || "";
    }

    function getScrollContainer() {
        return document.querySelector("[data-admin-scroll]")
            || document.scrollingElement
            || document.documentElement;
    }

    // Lưu vị trí khi gửi form được đánh dấu
    document.addEventListener("submit", function (event) {

        const form = event.target;

        if (
            !(form instanceof HTMLFormElement) ||
            !form.matches("[data-stay-put]")
        ) {
            return;
        }

        const container = getScrollContainer();

        const data = {
            page: currentPage(),
            y: container.scrollTop,
            time: Date.now()
        };

        sessionStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(data)
        );

        // Không preventDefault:
        // Form vẫn gửi về PHP như bình thường.
    });

    window.addEventListener("DOMContentLoaded", function () {

        const flash = document.querySelector("[data-admin-flash]");

if (flash) {
    document.body.appendChild(flash);

    setTimeout(() => {
        flash.remove();
    }, 3500);
}

        const stored = sessionStorage.getItem(STORAGE_KEY);

        if (!stored) return;

        sessionStorage.removeItem(STORAGE_KEY);

        try {
            const data = JSON.parse(stored);

            if (
                data.page !== currentPage() ||
                Date.now() - data.time > 60000
            ) {
                return;
            }

            if ("scrollRestoration" in history) {
                history.scrollRestoration = "manual";
            }

            requestAnimationFrame(() => {
                const container = getScrollContainer();
                container.scrollTop = data.y;

                // Phục hồi sau khi layout ổn định.
                setTimeout(() => {
                    container.scrollTop = data.y;
                }, 120);
            });

        } catch (error) {
            console.warn(
                "Không thể khôi phục vị trí cuộn:",
                error
            );
        }
    });

})();
/* ======================================
   KIỂM TRA SHIPPER TRƯỚC KHI CẬP NHẬT
====================================== */

(() => {
    const requiredStatuses = new Set([
        "picked_up",
        "in_transit",
        "out_for_delivery",
        "delivered"
    ]);

    function initShipperValidation() {

        const forms = document.querySelectorAll(
            "form[data-has-shipper]"
        );

        forms.forEach(form => {

            const statusSelect = form.querySelector(
                'select[name="new_status"]'
            );

            if (!statusSelect) return;

            function validateShipper() {

                const hasShipper =
                    form.dataset.hasShipper === "1";

                const requiresShipper =
                    requiredStatuses.has(
                        statusSelect.value
                    );

                if (requiresShipper && !hasShipper) {

                    statusSelect.setCustomValidity(
                        "Vui lòng phân công shipper cho vận đơn này trước!"
                    );

                    return false;
                }

                statusSelect.setCustomValidity("");

                return true;
            }

            statusSelect.addEventListener(
                "change",
                function () {

                    if (!validateShipper()) {
                        statusSelect.reportValidity();
                    }
                }
            );

            form.addEventListener(
                "submit",
                function (event) {

                    if (!validateShipper()) {

                        event.preventDefault();

                        statusSelect.reportValidity();
                    }
                }
            );
        });
    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initShipperValidation
        );

    } else {
        initShipperValidation();
    }

})();
