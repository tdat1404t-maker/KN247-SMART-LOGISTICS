
/* =========================================
   KN247 SMART TRACKING - VERSION 5
========================================= */

(() => {
    "use strict";

    const API = "/kn247/public/index.php";
    const SVG_NS = "http://www.w3.org/2000/svg";

   const statusLabels = {
    pending: "Chờ xác nhận",
    confirmed: "Đã xác nhận",
    picked_up: "Đã lấy hàng",
    in_transit: "Đang vận chuyển",
    out_for_delivery: "Đang giao hàng",
    delivered: "Giao hàng thành công",
    cancelled: "Đã hủy"
};

    const $ = id => document.getElementById(id);

    function setText(id, value) {
        const element = $(id);

        if (element) {
            element.textContent = value ?? "Chưa cập nhật";
        } else {
            console.warn("KN247 thiếu phần tử:", id);
        }
    }

    function showError(message) {
        setText("smart-track-error", message);
    }

    function formatDate(value) {
        if (!value) return "Chưa cập nhật";

        const match = String(value).match(
            /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}:\d{2})/
        );

        if (!match) return String(value);

        return `${match[3]}/${match[2]}/${match[1]} ${match[4]}`;
    }

    // =====================================
    // HIỂN THỊ LỊCH SỬ
    // =====================================

    function renderHistory(history) {
        const timeline = $("st-history");

        if (!timeline) return;

        timeline.replaceChildren();

        if (!Array.isArray(history) || !history.length) {
            const li = document.createElement("li");
            li.textContent = "Chưa có lịch sử vận chuyển.";
            timeline.appendChild(li);
            return;
        }

        history.forEach((event, index) => {
            const li = document.createElement("li");

            li.className = index === history.length - 1
                ? "current"
                : "completed";

            const strong = document.createElement("strong");
            strong.textContent =
                statusLabels[event.new_status] ||
                event.new_status ||
                "Cập nhật vận đơn";

            const span = document.createElement("span");
            span.textContent = formatDate(event.created_at);

            li.append(strong, span);
            timeline.appendChild(li);
        });
    }

    // =====================================
    // SƠ ĐỒ TUYẾN MINH HỌA
    // Không phải tọa độ GPS thật
    // =====================================

    const north = new Set([
        "Hà Nội", "Hải Phòng", "Quảng Ninh",
        "Bắc Ninh", "Hưng Yên", "Ninh Bình",
        "Phú Thọ", "Thái Nguyên", "Lạng Sơn",
        "Cao Bằng", "Tuyên Quang", "Lào Cai",
        "Điện Biên", "Lai Châu", "Sơn La",
        "Thanh Hóa", "Nghệ An", "Hà Tĩnh"
    ]);

    const central = new Set([
        "Quảng Trị", "Huế", "Đà Nẵng",
        "Quảng Ngãi", "Gia Lai",
        "Khánh Hòa", "Đắk Lắk"
    ]);

    const south = new Set([
        "Lâm Đồng", "Đồng Nai",
        "TP. Hồ Chí Minh", "Tây Ninh",
        "Đồng Tháp", "Vĩnh Long",
        "An Giang", "Cần Thơ", "Cà Mau"
    ]);

    function schematicPoint(name) {
        if (north.has(name)) {
            return { x: 170, y: 90 };
        }

        if (central.has(name)) {
            return { x: 290, y: 205 };
        }

        if (south.has(name)) {
            return { x: 415, y: 305 };
        }

        return null;
    }

    function makeSVG(tag, attrs, text) {
        const el = document.createElementNS(SVG_NS, tag);

        Object.entries(attrs).forEach(([key, value]) => {
            el.setAttribute(key, String(value));
        });

        if (text !== undefined) el.textContent = text;

        return el;
    }

    function updateMap(data) {
        const svg = document.querySelector(
            ".kn-track-map svg"
        );

        if (!svg) return;

        const origin = data.sender_province;
        const destination = data.recipient_province;

        // Bỏ các nhãn và điểm demo cố định.
        // Chỉ thực hiện khi có kết quả tra cứu.
        if (!svg.dataset.knDynamic) {
            svg.querySelectorAll("text").forEach(el => {
                const label = el.textContent.trim();

                if ([
                    "Hà Nội",
                    "Đà Nẵng",
                    "TP. HCM"
                ].includes(label)) {
                    el.style.display = "none";
                }
            });

            svg.querySelectorAll(
                'circle[cx="170"][cy="90"],' +
                'circle[cx="290"][cy="205"],' +
                'circle[cx="415"][cy="305"]'
            ).forEach(el => {
                el.style.display = "none";
            });

            svg.dataset.knDynamic = "1";
        }

        let start = schematicPoint(origin);
        let end = schematicPoint(destination);

        // Nếu thiếu địa điểm, dùng tuyến biểu tượng,
        // không tự nhận là vị trí thực tế.
        if (!start || !end) {
            start = { x: 170, y: 90 };
            end = { x: 415, y: 305 };
        }

        // Tránh hai điểm chồng lên nhau khi cùng vùng.
        if (start.x === end.x && start.y === end.y) {
            start = { x: start.x - 45, y: start.y - 30 };
            end = { x: end.x + 45, y: end.y + 30 };
        }

        const midX = (start.x + end.x) / 2;
        const midY = (start.y + end.y) / 2 - 35;

        const pathData =
            `M${start.x} ${start.y} ` +
            `Q${midX} ${midY} ${end.x} ${end.y}`;

        const route = $("knTrackRoute");

        if (route) {
            const background = route.previousElementSibling;

            route.setAttribute("d", pathData);

            if (background?.tagName.toLowerCase() === "path") {
                background.setAttribute("d", pathData);
            }
        }

        // Tạo lại các điểm và nhãn theo dữ liệu đơn.
        let points = $("knDynamicMapPoints");

        if (!points) {
            points = makeSVG("g", {
                id: "knDynamicMapPoints"
            });

            svg.appendChild(points);
        }

        points.replaceChildren();

        function addPoint(point, label, color) {
            const dot = makeSVG("circle", {
                cx: point.x,
                cy: point.y,
                r: 8,
                fill: color,
                stroke: "#ffffff",
                "stroke-width": 3
            });

            const text = makeSVG("text", {
                x: Math.min(point.x + 14, 510),
                y: point.y - 14,
                fill: "#0f172a",
                "font-size": 12,
                "font-weight": 700,
                "paint-order": "stroke",
                stroke: "#ffffff",
                "stroke-width": 3,
                "stroke-linejoin": "round"
            }, label);

            points.append(dot, text);
        }

        addPoint(start, origin || "Điểm gửi", "#0d9488");
        addPoint(end, destination || "Điểm nhận", "#f59e0b");

        // Điều chỉnh xe mô phỏng theo trạng thái.
        const truck = svg.querySelector(
            ".kn-track-moving-truck"
        );

        const motion = truck?.querySelector("animateMotion");

        if (truck) {
            // Không mô phỏng xe đang chạy khi chưa
            // lấy hàng, đã giao hoặc đã hủy.
            truck.style.display = [
                "picked_up",
                "in_transit",
                "out_for_delivery"
            ].includes(data.status) ? "" : "none";
        }

        if (motion) {
            motion.setAttribute(
                "dur",
                data.status === "out_for_delivery"
                    ? "6s"
                    : "10s"
            );

            if (typeof motion.beginElement === "function") {
                motion.beginElement();
            }
        }

        svg.setAttribute(
            "aria-label",
            `Sơ đồ mô phỏng từ ${origin} đến ${destination}`
        );

        const footer = document.querySelector(
            ".kn-track-map-footer"
        );

        if (footer) {
            footer.textContent = "● Tuyến minh họa · Không phải GPS thực";
        }
    }

    // =====================================
    // CẬP NHẬT KHUNG THÔNG TIN
    // =====================================

    function renderShipment(data) {
        setText("st-code", data.tracking_code);
        setText("st-origin", data.sender_province);
        setText("st-destination", data.recipient_province);

        setText(
            "st-status",
            statusLabels[data.status] || data.status
        );

        setText(
            "st-eta",
            data.estimated_delivery_at
                ? formatDate(data.estimated_delivery_at)
                : "Chưa xác nhận"
        );

        setText(
            "st-summary-note",
            "Trạng thái đã cập nhật từ hệ thống KN247"
        );

        renderHistory(data.history);
        updateMap(data);

        const detailLink = $("st-detail-link");

        if (detailLink) {
            detailLink.href =
                API + "?page=track-shipment&code=" +
                encodeURIComponent(data.tracking_code);

            detailLink.hidden = false;
        }

        const note = document.querySelector(
            ".kn-track-demo-note"
        );

        if (note) {
            note.textContent =
                "* Thông tin vận đơn lấy từ database. " +
                "Đường đi và xe tải chỉ là mô phỏng, " +
                "không phải vị trí GPS thực tế.";
        }
    }

    // =====================================
    // GỌI API TRA CỨU
    // =====================================

    async function lookupTracking(value) {
        const code = String(value || "").trim().toUpperCase();

        if (!/^KN-\d{8}-[A-F0-9]{8}([A-F0-9]{8})?$/.test(code)) {
            showError("Mã vận đơn không đúng định dạng.");
            return;
        }

        const form = $("smart-track-form");
        const button = form.querySelector(
            'button[type="submit"]'
        );

        showError("");

        if (button) {
            button.disabled = true;
            button.textContent = "Đang tìm...";
        }

        try {
            const url = API +
                "?page=tracking-data&code=" +
                encodeURIComponent(code);

            const response = await fetch(url, {
                headers: {
                    Accept: "application/json"
                }
            });

            const type = response.headers.get("content-type") || "";

            if (!type.includes("application/json")) {
                throw new Error(
                    "API không trả JSON. Kiểm tra route tracking-data."
                );
            }

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.error || "Không tìm thấy vận đơn."
                );
            }

            renderShipment(data);

            // Giữ kết quả tra cứu trên URL.
            const currentURL = new URL(window.location.href);

            currentURL.searchParams.set(
                "tracking",
                data.tracking_code
            );

            currentURL.hash = "tracking";

            window.history.replaceState(
                null, "",
                currentURL.toString()
            );

        } catch (error) {
            showError(error.message || "Tra cứu thất bại.");
            console.error("KN247 Tracking:", error);

        } finally {
            if (button) {
                button.disabled = false;
                button.textContent = "Tra cứu ➜";
            }
        }
    }

    // =====================================
    // KHỞI TẠO
    // =====================================

    function init() {
        const form = $("smart-track-form");
        const input = $("smart-track-input");

        if (!form || !input) {
            console.error("KN247: Thiếu form hoặc ô nhập mã.");
            return;
        }

        // Ngăn đăng ký sự kiện trùng.
        if (form.dataset.trackingBound === "1") return;
        form.dataset.trackingBound = "1";

        console.info("KN247 Smart Tracking đã khởi tạo.");

        form.addEventListener("submit", event => {
            event.preventDefault();
            lookupTracking(input.value);
        });

        // Tự hiển thị khi URL có ?tracking=...
        const params = new URLSearchParams(
            window.location.search
        );

        const initialCode = params.get("tracking");

        if (initialCode) {
            input.value = initialCode;
            lookupTracking(initialCode);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded",
            init,
            { once: true }
        );
    } else {
        init();
    }

})();
